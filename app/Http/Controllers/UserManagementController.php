<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Exports\ExportUser;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class UserManagementController extends Controller
{
    public function index()
    {
        $current_user = Auth::user();

        $query = User::withTrashed();

        if ($current_user->role == 'admin') {

            $query->where(function ($q) use ($current_user) {
                $q->where('created_by', $current_user->id)
                ->orWhere('id', $current_user->id);
            })
            ->whereIn('role', ['admin', 'user']);
        }

        $users = $query->get();

        return view('administrator.user-management.index', compact('users'));
    }

    public function store(Request $request)
    {
        // Validate the user input from the form
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'qualifier' => 'nullable|string|max:50',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|string|in:superadmin,admin,user',
        ], [
            'firstname.required' => 'First name is required',
            'lastname.required' => 'Last name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'role.required' => 'Role is required',
            'role.in' => 'Invalid role selected',
        ]);

        // Create the new user
        try {
            DB::transaction(function () use ($validated) {
                $user =User::create([
                    'firstname' => $validated['firstname'],
                    'middlename' => $validated['middlename'] ?? null,
                    'lastname' => $validated['lastname'],
                    'qualifier' => $validated['qualifier'] ?? null,
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                    'password' => Hash::make(config('app.default_user_password')),
                    'created_by' => Auth::user()->id
                ]);

                // Log the Activity
                ActivityLogService::log(
                    'user.created',
                    $user,
                    [
                        'fullname' => "{$user->firstname} {$user->middlename} {$user->lastname}", 
                        'email' => $user->email,
                        'role' => $user->role
                    ]
                );
            });

            // Redirect to login page after successful registration
            return redirect()->back()
                ->with('success', 'User created successfully.');

        } catch (\Exception $e) {
            // Handle the exception provide error $e in logs
            \Log::error('Add User failed: ' . $e->getMessage());

            // Redirect back with error message
            return back()
                ->with('error', 'Unable to create user. Please contact support.')
                ->withInput();
        }
    }

    public function update(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'id' => 'required|integer|exists:users,id',
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'qualifier' => 'nullable|string|max:50',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->ignore($request->input('id')),
            ],
            'role' => 'required|string|in:superadmin,admin,user',
        ], [
            'id.required' => 'User ID is required',
            'id.integer' => 'User ID must be an integer',
            'id.exists' => 'User ID does not exist',
            'firstname.required' => 'First name is required',
            'lastname.required' => 'Last name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'role.required' => 'Role is required',
            'role.in' => 'Role must be one of: superadmin, admin, user',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Find the user
                $user = User::findOrFail($validated['id']);

                // Capture old values BEFORE update
                $oldValues = $user->only([
                    'firstname',
                    'middlename',
                    'lastname',
                    'qualifier',
                    'email',
                    'role',
                ]);

                // Update the user
                $user->update([
                    'firstname' => $validated['firstname'],
                    'middlename' => $validated['middlename'] ?? null,
                    'lastname' => $validated['lastname'],
                    'qualifier' => $validated['qualifier'] ?? null,
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                    'updated_by' => Auth::user()->id
                ]);

                // Get the new values AFTER update
                $newValues = $user->only([
                    'firstname',
                    'middlename',
                    'lastname',
                    'qualifier',
                    'email',
                    'role',
                ]);

                // Log the Activity
                ActivityLogService::log(
                    'user.updated',
                    $user,
                    [
                        'before' => $oldValues,
                        'after' => $newValues
                    ]
                );
            });
            return redirect()
                ->route('user-management.index')
                ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            // Handle the exception provide error $e in logs
            \Log::error('User update failed: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'An error occured while updating the user. Please try again.');
        }
    }

    public function delete(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:users,id',
        ], [
            'id.required' => 'User ID is required',
            'id.integer' => 'User ID must be an integer',
            'id.exists' => 'User ID does not exist',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Find the user
                $user = User::findOrFail($validated['id']);

                // Capture old values BEFORE update
                $oldValues = $user->only([
                    'status',
                    'deleted_at',
                ]);

                // Update status to inactive or 0
                $user->update([
                    'status' => 0
                ]);

                // Delete the user (soft delete)
                $user->delete();

                // Log the Activity
                ActivityLogService::log(
                    'user.deleted',
                    $user,
                    [
                        'before' => $oldValues,
                        'after' => [
                            'status' => 0,
                            'deleted_at' => $user->fresh()->deleted_at
                        ]
                    ]
                );
            }); 

            // Return to user management page with success message
            return redirect()
                ->back()
                ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            // Handle the exception provide error $e in logs
            \Log::error('Delete user failed: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'An error occured while deleting the user. Please try again.');
        }   
    }

    public function restore(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:users,id',
        ], [
            'id.required' => 'User ID is required',
            'id.integer' => 'User ID must be an integer',
            'id.exists' => 'User ID does not exist',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Find the user
                $user = User::withTrashed()->findOrFail($validated['id']);

                // Capture old values BEFORE update
                $oldValues = $user->only([
                    'status',
                    'deleted_at',
                ]);

                // Restore the user
                $user->restore();

                // Update status to active or 1
                $user->update([
                    'status' => 1
                ]);

                // Log the Activity
                ActivityLogService::log(
                    'user.restored',
                    $user,
                    [
                        'before' => $oldValues,
                        'after' => [
                            'status' => true, // 1
                            'deleted_at' => null
                        ]
                    ]
                );
            }); 

            // Return to user management page with success message
            return redirect()
                ->back()
                ->with('success', 'User restored successfully.');
        } catch (\Exception $e) {
            // Handle the exception provide error $e in logs
            \Log::error('User restoration failed: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'An error occured while restoring the user. Please try again.');
        }
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:users,id',
        ], [
            'id.required' => 'User ID is required',
            'id.integer' => 'User ID must be an integer',
            'id.exists' => 'User ID does not exist',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Find the user
                $user = User::withTrashed()->findOrFail($validated['id']);

                // Update the user's password using the default password and hash the default password
                $user->update([
                    'password' => Hash::make(config('app.default_user_password'))
                ]);

                // Log the Activity
                ActivityLogService::log(
                    'user.password_reset',
                    $user,
                    [
                        'email' => $user->email,
                        'role' => $user->role,
                        'reset_by' => Auth::user()->email
                    ]
                );
            }); 

            // Return to user management page with success message
            return redirect()
                ->back()
                ->with('success', 'User password reset successfully.');
        } catch (\Exception $e) {
            // Handle the exception provide error $e in logs
            \Log::error('User reset password failed: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'An error occured while resetting the user password. Please try again.');
        }
    }

    // Export user to excel
    public function exportExcel()
    {
        return Excel::download(new ExportUser, 'users_report_generated_at_' . date('Y-m-d') . '.xlsx');
    }

    // Export user to PDF
    public function exportPdf()
    {
        // Get users
        $users = User::select([
            'id',
            'firstname',
            'middlename',
            'lastname',
            'email',
            'role',
            'status',
            'from_registration',
            'created_by',
            'created_at',

        ])
        ->with('createdBy')
        ->withTrashed()
        ->get();

        $summary =[
            'total_users' => $users->count(),
            'active_users' => $users->where('status', 1)->count(),
            'inactive_users' => $users->where('status', 0)->count(),
            'organic_users' => $users->where('from_registration', 0)->count(),
            'inorganic_users' => $users->where('from_registration', 1)->count(),
        ];

        // Transform each user to include formatted fields
        $users = $users->map(function ($user) {
            // Category
            $user->category = $user->from_registration ? 'Inorganic' : 'Organic';

            // Full name, use trim to remove leading and trailing spaces
            $user->full_name = trim("{$user->firstname} {$user->middlename} {$user->lastname}");

            // Status text
            $user->status_text = $user->status == 1 ? 'Active' : 'Inactive';

            // Created by
            $user->created_by_email = $user->created_by ? $user->createdBy->email : 'Registered via Registration Form';

            return $user;
        });

        // Load PDF view with transformed users and summary
        $pdf = Pdf::loadView('administrator.user-management.exports.export-pdf', compact('users', 'summary'));

        return $pdf->download('users_report_generated_at_' . date('Y-m-d') . '.pdf');
    }
}
