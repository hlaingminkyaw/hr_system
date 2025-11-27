<?php

namespace App\Exports;

use App\Models\EmployeeInfo;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BlacklistedEmployeesExport implements FromView
{
    protected $employeeId;

    public function __construct($employeeId = null)
    {
        $this->employeeId = $employeeId;
    }

    public function view(): View
    {
        $query = EmployeeInfo::with([
            'employeeHistory.positionHistory.office',
            'employeeHistory.positionHistory.department'
        ])
        ->where('blacklist', 'active')
        ->latest();

        if ($this->employeeId) {
            $query->where('id', $this->employeeId);
        }

        $blacklists = $query->get();

        return view('exports.blacklisted_employees', compact('blacklists'));
    }
}
