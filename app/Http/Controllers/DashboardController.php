<?php

namespace App\Http\Controllers;

use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $labels = ['January', 'February', 'March', 'April'];
        $data = [1200, 1800, 1500, 2200];

        return view('dashboard', compact('labels', 'data'));
    }
}