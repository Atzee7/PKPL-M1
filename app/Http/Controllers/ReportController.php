<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cow;
use Carbon\Carbon;
use Pdf;

class ReportController extends Controller
{
    public function index()
    {
        // hitung data sapi minggu ini
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $total = Cow::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $sehat = Cow::where('status_pmk', 'sehat')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $suspect = Cow::where('status_pmk', 'suspect')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $belumDiperiksa = Cow::where('status_pmk', 'belum_diperiksa')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();

        return view('reports.index', compact('total', 'sehat', 'suspect', 'belumDiperiksa', 'startOfWeek', 'endOfWeek'));
    }

    public function downloadPdf()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $total = Cow::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $sehat = Cow::where('status_pmk', 'sehat')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $suspect = Cow::where('status_pmk', 'suspect')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();

        $pdf = Pdf::loadView('reports.pdf', compact('total', 'sehat', 'suspect'));
        return $pdf->download('laporan-sapi-minggu-ini.pdf');
    }
}
