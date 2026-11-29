<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Route;

class ReportController extends Controller
{
    public function index()
    {
        $totalPemesanan = 1250;
        $totalPengguna = 850;
        $totalPendapatan = 250000000;
        $okupansi = '89.4%';
        $armadaBeroperasi = 18;

        $bookings = Booking::latest()->take(10)->get();

        return view('admin.reports.index', compact(
            'totalPemesanan',
            'totalPengguna',
            'totalPendapatan',
            'okupansi',
            'armadaBeroperasi',
            'bookings'
        ));
    }

    public function exportExcel()
    {
        $bookings = Booking::all();
        $fileName = 'ShuttleGO_Laporan_Manifest_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['KODE BOOKING', 'NAMA PENUMPANG', 'RUTE', 'TANGGAL', 'WAKTU', 'KURSI', 'TOTAL HARGA', 'STATUS', 'METODE']);

            foreach ($bookings as $b) {
                fputcsv($file, [
                    $b->booking_code,
                    $b->user_name,
                    $b->route_name,
                    $b->date,
                    $b->time,
                    implode(', ', (array) $b->seats),
                    $b->total_price,
                    $b->status,
                    $b->payment_method
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
