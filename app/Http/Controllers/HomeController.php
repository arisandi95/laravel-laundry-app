<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function orders()
    {
        return view('orders.index');
    }

    public function customers()
    {
        return view('customers.index');
    }

    public function services()
    {
        return view('services.index');
    }

    public function users()
    {
        return view('users.index');
    }
}
