<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttendance extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employeeShift()
    {
        return $this->belongsTo(EmployeeShift::class, 'employee_shift_id', 'id')->where('active', '1');
    }

    public function employee()
    {
        return $this->belongsTo(EmployeeInfo::class, 'employee_card_no', 'employee_card_no');
    }

    public function scopeFilter($query, $filters)
    {

        // Filter by date, if provided
        if (!empty($filters['attendance_date'])) {
            $query->whereDate('attendance_date', $filters['attendance_date']);
        }

        return $query;
    }
}
