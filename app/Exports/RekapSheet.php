<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $datas;
    protected $title;
    protected $type;
    private $emotions = [
        'angry',
        'disgust',
        'fear',
        'happy',
        'neutral',
        'sad',
        'surprise',
    ];

    public function __construct($datas, $type = 'test', $title = 'Rekap Emosi')
    {
        $this->datas = collect($datas);
        $this->type = $type;
        $this->title = $title;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function collection()
    {
        return $this->datas
            ->groupBy(function ($item) {
                $nama = $item->nama ?? '-';
                $kelas = $item->kelas ?? ($item->level ?? '-');
                $ujian = $item->ujian ?? ($item->nama_ujian ?? '-');
                $aktivitas = $this->getActivity($item);
                $session = $item->session ?? '-';
                $argument = $item->argument ?? '-';

                return $nama . '|' . $kelas . '|' . $ujian . '|' . $aktivitas . '|' . $session . '|' . $argument;
            })
            ->map(function ($items, $key) {

                [$nama, $kelas, $ujian, $aktivitas, $session, $argument] = explode('|', $key);

                $data = [
                    'nama' => $nama,
                    'kelas' => $kelas,
                    'ujian' => $ujian,
                    'session' => $session,
                    'aktivitas' => $aktivitas,
                    'argument' => $argument,
                ];

                foreach ($this->emotions as $emotion) {
                    $data[$emotion] = $this->countEmotion($items, $emotion);
                }

                return $data;
            })
            ->values();
    }

    private function countEmotion($items, $emotion)
    {
        return (int) $items->filter(function ($i) use ($emotion) {
            return strtolower(trim($i->expression ?? '')) === $emotion;
        })->count();
    }

    private function getActivity($item)
    {
        return $this->type === 'reading' ? 'Reading' : 'Test';
    }

    public function headings(): array
    {
        return array_merge(
            [
                'Name',
                'Class',
                'Exam',
                'Session',
                'Activity',
                $this->type === 'reading' ? 'Attempt' : 'Argument'
            ],
            array_map('ucfirst', $this->emotions)
        );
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
                'alignment' => [
                    'horizontal' => 'center',
                ],
            ],
        ];
    }
}
