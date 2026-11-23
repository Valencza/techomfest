<?php

namespace App\Exports;

use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RawSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $datas;
    protected $type;

    public function __construct($datas, $type)
    {
        $this->datas = $this->normalizeRows($datas);
        $this->type = $type;
    }

    public function array(): array
    {
        return $this->datas->map(function ($item) {
            return [
                'name' => $item->nama ?? '-',
                'class' => $item->kelas ?? ($item->level ?? '-'),
                'exam' => $item->ujian ?? ($item->nama_ujian ?? '-'),
                'session' => $item->session ?? '-',
                'activity' => $this->getActivity($item),
                'argument' => $item->argument ?? '-',
                'expression' => $item->expression ?? '-',
                'confidence' => $item->confidence ?? '-',
                'time' => $item->time ?? '-',
                'date' => $item->date ?? '-',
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
        return 'Raw';
    }

    private function getActivity($item)
    {
        return $this->type === 'reading' ? 'Reading' : 'Test';
    }

    private function normalizeRows($datas): Collection
    {
        if ($datas instanceof Collection) return $datas;
        if ($datas instanceof Paginator) return collect($datas->items());
        if (is_array($datas)) return collect($datas);
        if (is_object($datas) && method_exists($datas, 'items')) return collect($datas->items());

        return collect($datas ?? []);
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
