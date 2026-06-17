<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\User;


class ExportUser implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Collect data from the users table

        return User::select([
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
        ->withTrashed()->get();
    }

    // Define the column headings for the Excel file
    public function headings(): array
    {
        return [
            'ID',
            'Full Name',
            'Firstname',
            'Middlename',
            'Lastname',
            'Email',
            'Role',
            'Status',
            'Category', // Organic or Inorganic
            'Created By',
            'Created At',
        ];
    }

    // Map each row of data
    public function map($user): array
    {
        // Determine the category based on the from_registration field
        $category = $user->from_registration ? 'Inorganic' : 'Organic';

        // Full name, use trim to remove leading and trailing spaces
        // $fullName = trim($user->firstname . ' ' . $user->middlename . ' ' . $user->lastname); // either use this one
        $fullName = trim("{$user->firstname} {$user->middlename} {$user->lastname}");

        // Status text
        $status = $user->status == 1 ? 'Active' : 'Inactive';

        // Created by
        $createdBy = '';
        if ($user->created_by){
            $createdBy = $user->createdBy->email;
        } else {
            $createdBy = 'Registered via Registration Form';
        }

        return [
            $user->id,
            $fullName,
            $user->firstname,
            $user->middlename,
            $user->lastname,
            $user->email,
            $user->role,
            $status,
            $category,
            $createdBy,
            $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : '',
        ];
    }
}
