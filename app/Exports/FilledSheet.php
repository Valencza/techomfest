<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilledSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $datas;
    protected $type;

    public function __construct($datas, $type)
    {
        $this->datas = collect($datas);
        $this->type = $type;
    }

    public function array(): array
    {
        return $this->datas->map(function ($item) {
            return [
                'name' => $item->nama ?? '-',
                'class' => $item->kelas ?? '-',
                'exam' => $item->ujian ?? '-',
                'session' => $item->session ?? '-',
                'activity' => $this->getActivity($item),
                'argument' => $item->argument ?? '-',
                'expression' => $item->expression ?? '-',
                'confidence' => $item->confidence ?? '-',
                'time' => gmdate('H:i:s', $item->time),
                'date' => $item->timestamp->format('Y-m-d H:i:s'),
            ];
        })->values()->all();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Class',
            'Exam',
            'Session',
            'Activity',
            $this->type === 'reading' ? 'Attempt' : 'Argument',
            'Expression',
            'Confidence',
            'Time',
            'Date',
        ];
    }

    public function title(): string
    {
        return 'Filled';
    }

    private function getActivity($item)
    {
        return $this->type === 'reading' ? 'Reading' : 'Test';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '4F81BD'],
                ],
            ],
        ];
    }
}
