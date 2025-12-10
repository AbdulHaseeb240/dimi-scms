<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\Session;

class ShuraJadwalReportExport implements FromView, WithEvents
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('admin.shura-report.shura-jadwal-report', $this->data);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $isUrdu = Session::get('app_locale', 'ENG') === 'URD';
                if ($isUrdu) {
                    $sheet->setRightToLeft(false);
                } else {
                    $sheet->setRightToLeft(true);
                }

                if ($isUrdu) {
                    $sheet->getParent()->getDefaultStyle()->getFont()->setName('Alvi Nastaleeq');
                } else {
                    $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial');
                }
                $sheet->getParent()->getDefaultStyle()->getFont()->setSize(10);

                // Center align + wrap text (both horizontally and vertically)
                $sheet->getParent()->getDefaultStyle()->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                // Get the highest column and row
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                // Apply text wrapping and alignment to all cells specifically
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);

                // Set fixed row height to prevent excessive height
                for ($row = 1; $row <= $highestRow; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(30);
                }

                // Set fixed column widths to prevent excessive width
                foreach (range('A', $highestColumn) as $column) {
                    $sheet->getColumnDimension($column)->setWidth(15);
                }

                // Borders on every cell
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }
}