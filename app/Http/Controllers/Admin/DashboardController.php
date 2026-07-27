<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class DashboardController
{
    public function dashboard(){
        return view('admin.index');
    }
    public function reset_password(){
        return view('admin.index');
    }
}
