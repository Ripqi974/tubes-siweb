<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SalesReportExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function array(): array
    {
        $query = Order::query();

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                $this->startDate . ' 00:00:00',
                $this->endDate . ' 23:59:59'
            ]);
        }

        $orders = $query->latest()->get();

        $data = [];

        $data[] = ['LAPORAN PENJUALAN CAFEMEET'];
        $data[] = [''];

        if ($this->startDate && $this->endDate) {

            $data[] = [
                'Periode : '
                . date('d-m-Y', strtotime($this->startDate))
                . ' s/d '
                . date('d-m-Y', strtotime($this->endDate))
            ];

        } else {

            $data[] = ['Periode : Semua Data'];

        }

        $data[] = [''];

        $data[] = [
            'No',
            'Invoice',
            'Customer',
            'Table',
            'Payment',
            'Status',
            'Tanggal',
            'Total'
        ];

        $totalRevenue = 0;
        $no = 1;

        foreach ($orders as $order) {

            $data[] = [
                $no++,
                $order->invoice_number,
                $order->customer_name,
                $order->table_number,
                $order->payment_method,
                ucfirst($order->status),
                $order->created_at->format('d-m-Y'),
                $order->total_price
            ];

            $totalRevenue += $order->total_price;
        }

        $data[] = [''];

        $data[] = [
            '',
            '',
            '',
            '',
            '',
            '',
            'TOTAL PENDAPATAN',
            $totalRevenue
        ];

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // Judul
        $sheet->mergeCells('A1:H1');

        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 18,
                'color' => [
                    'rgb' => '166534'
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // Header Table
        $sheet->getStyle('A5:H5')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF'
                ]
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '16A34A'
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // Border
        $sheet->getStyle('A5:H' . ($highestRow - 2))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Format Rupiah
        $sheet->getStyle('H6:H' . $highestRow)
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        // Center Kolom
        $sheet->getStyle('A:H')
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->getStyle('A:G')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Total Pendapatan
        $sheet->getStyle('G' . $highestRow . ':H' . $highestRow)
            ->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => 'DCFCE7'
                    ]
                ]
            ]);

        return [];
    }
}
