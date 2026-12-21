<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->whereIn('status', ['completed', 'diterima', 'selesai']);
        
        $filterDate = $request->filter_date ?: date('Y-m-d');
        $query->whereDate('order_date', $filterDate);

        if ($search = $request->search) {
            $query->where('order_code', 'like', "%{$search}%");
        }
        
        // Hitung Ringkasan
        $summaryQuery = clone $query;
        $totalPendapatan = $summaryQuery->sum('total');
        $totalTransaksi = $summaryQuery->count();
        $rataRata = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;

        $orders = $query->latest()->paginate(15)->withQueryString();
        
        return view('admin.report.index', compact('orders', 'totalPendapatan', 'totalTransaksi', 'rataRata'));
    }

    public function exportExcel(Request $request)
    {
        $query = Order::query()->whereIn('status', ['completed', 'diterima', 'selesai']);
        
        $filterDate = $request->filter_date ?: date('Y-m-d');
        $query->whereDate('order_date', $filterDate);

        if ($search = $request->search) {
            $query->where('order_code', 'like', "%{$search}%");
        }
        
        $orders = $query->get();
        return Excel::download(new OrdersExport($orders), 'laporan_pesanan.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Order::query()->whereIn('status', ['completed', 'diterima', 'selesai']);
        
        $filterDate = $request->filter_date ?: date('Y-m-d');
        $query->whereDate('order_date', $filterDate);

        if ($search = $request->search) {
            $query->where('order_code', 'like', "%{$search}%");
        }
        
        $orders = $query->get();
        $pdf = Pdf::loadView('admin.report.pdf', compact('orders'));
        return $pdf->download('laporan_pesanan.pdf');
    }
}
