<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TableManagementController extends Controller
{
    public function tableOneIndex(){
        return view('administrator.table-management.table-one.index');
    }

    public function tableTwoIndex(){
        return view('administrator.table-management.table-two.index');
    }
}