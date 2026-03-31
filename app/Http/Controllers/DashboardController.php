<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // dashbaord view
    public function dashboard(){
        return view('admin.dashboard');
    }

    // user Dashboard
    public function user_dashboard(){
        return view('user.account');
    }
}
