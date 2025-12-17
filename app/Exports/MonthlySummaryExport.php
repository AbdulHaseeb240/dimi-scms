<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class MonthlySummaryExport implements FromView, WithEvents
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): \Illuminate\Contracts\View\View
    {
        return view('admin.report.result-monthlyJadwalSummary', $this->data);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Auto-size all columns A-J
                foreach (range('A', 'J') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Wrap text in all cells
                $sheet->getStyle($sheet->calculateWorksheetDimension())
                    ->getAlignment()->setWrapText(true);

                // Optionally increase row height for header image
                $sheet->getRowDimension(1)->setRowHeight(160);
                $sheet->setShowGridlines(false);
                if (session('app_locale') === 'URD') {
                    $event->sheet->getDelegate()->setRightToLeft(true);
                }
    
            },
        ];
    }
    
}
