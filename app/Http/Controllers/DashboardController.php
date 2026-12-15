<?php

namespace App\Http\Controllers;

use App\Models\Fashion;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFashion = Fashion::count();
        $totalBrand = Fashion::distinct('brand')->count('brand');
        $latestFashions = Fashion::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalFashion',
            'totalBrand',
            'latestFashions'
        ));
    }
}