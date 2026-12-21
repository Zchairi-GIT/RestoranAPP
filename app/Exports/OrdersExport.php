<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function collection()
    {
        return $this->orders;
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Order Code',
            'Items',
            'Total',
            'Status',
            'Metode Pembayaran',
            'Tanggal',
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->order_code,
            $order->items,
            'Rp ' . number_format($order->total, 0, ',', '.'),
            ucfirst($order->status),
            ucfirst($order->payment_method),
            \Carbon\Carbon::parse($order->order_date)->format('d-m-Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
