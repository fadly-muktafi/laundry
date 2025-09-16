<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function adminDashboard()
    {
        return view('dashboard.admin');
    }

    public function kasirDashboard()
    {
        return view('dashboard.kasir');
    }

    public function ownerDashboard()
    {
        return view('dashboard.owner');
    }
}
