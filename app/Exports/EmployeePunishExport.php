<?php

namespace App\Exports;

use App\Models\EmployeePunishment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class EmployeePunishExport implements FromView
{
    protected $punishments;

    public function __construct($punishments)
    {
        $this->punishments = $punishments;
    }

    public function view(): View
    {
        return view('punishment.export', [
            'punishments' => $this->punishments
        ]);
    }
}

