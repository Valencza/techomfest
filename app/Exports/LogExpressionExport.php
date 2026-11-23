<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LogExpressionExport implements WithMultipleSheets
{
    protected $raw;
    protected $filled;
    protected $type;

    public function __construct($raw, $filled, $type)
    {
        $this->raw = $raw;
        $this->filled = $filled;
        $this->type = $type;
    }

    public function sheets(): array
    {
        return [
            new RawSheet($this->raw, $this->type),
            new RekapSheet($this->raw, $this->type, 'Rekap Raw'),
            new FilledSheet($this->filled, $this->type),
            new RekapSheet($this->filled, $this->type, 'Rekap Filled'),
        ];
    }
}
