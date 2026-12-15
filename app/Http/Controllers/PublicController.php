<?php

namespace App\Http\Controllers;

use App\Models\Fashion;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $fashions = Fashion::latest()->take(8)->get();

        return view('public.home', compact('fashions'));
    }

    public function catalog(Request $request)
    {
        $query = Fashion::latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_item', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $fashions = $query->paginate(12)->withQueryString();

        return view('public.catalog', compact('fashions'));
    }

    public function detail(Fashion $fashion)
    {
        return view('public.detail', compact('fashion'));
    }
}