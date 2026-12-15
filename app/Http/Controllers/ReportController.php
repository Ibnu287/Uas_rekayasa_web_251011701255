<?php

namespace App\Http\Controllers;

use App\Models\Fashion;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $fashions = Fashion::latest()->get();

        return view('admin.reports.index', compact('fashions'));
    }

    public function pdf()
    {
        $fashions = Fashion::orderBy('id')->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('fashions'));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan-Koleksi-Fashion.pdf');
    }
}