<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeAbsence extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function scopeFilter($query, $filters)
    {

        
        if (isset($filters['employee_name']) && $filters['employee_name'] != '') {
            if ($filters['employee_name'] !== 'all') {
                $query->where('employee_id', $filters['employee_name']);
            }
        }

        if (isset($filters['date_range']) && $filters['date_range']) {
            $dates = explode('-', $filters['date_range']);
            $startDate = trim($dates[0]);
            $endDate = trim($dates[1]);

            $startDate = DateTime::createFromFormat('m/d/Y', $startDate)->format('Y-m-d');
            $endDate = DateTime::createFromFormat('m/d/Y', $endDate)->format('Y-m-d');
            
            // Assuming absence_date is a date column
            $query->whereDate('absence_date', '>=', $startDate)
                  ->whereDate('absence_date', '<=', $endDate);
        }

        return $query;
    }

    public function employee()
    {
        return $this->belongsTo(EmployeeInfo::class, 'employee_id', 'id');
    }

    public function shiftReplacement()
    {
        return $this->hasOne(ShiftReplacement::class, 'employee_id', 'employee_id')->where('original_shift_date', $this->absence_date);
    }
}
