<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(){

    $total_users = User::withTrashed()->count();
    $active_users = User::withoutTrashed()->count();
    $user_registration = User::withTrashed()->where('from_registration', 1)->count();
    $inactive_users = $total_users - $active_users;

        return view('dashboard', compact(
            'total_users', 
            'active_users', 
            'inactive_users', 
            'user_registration'
        ));
    }
}
