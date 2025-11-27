<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeShift extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employee(): HasOne
    {
        return $this->hasOne(EmployeeInfo::class, 'id', 'employee_id');
    }
    
    public function shift(): HasOne
    {
        return $this->hasOne(Shift::class, 'id', 'shift_id');    
    }


    public function scopeFilter($query, $filters)
    {
        // Extract year_month from attendance_date
        if (isset($filters['year_month']) && $filters['year_month']) {

            $year_month = $filters['year_month'] ? str_replace("-", "", $filters['year_month']) 
            : now()->format('Ym'); // Use current year and month if not provided

            $query->where('year_month', $year_month);
        }

    }

}
