<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeLeave extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function leaveType(): HasOne
    {
        return $this->hasOne(LeaveType::class, 'id', 'leave_type_id');
    }
    public function employeeInfo(): HasOne
    {
        return $this->hasOne(EmployeeInfo::class, 'id', 'employee_id');
    }

    public function leaveAttachment(): HasMany
    {
        return $this->hasMany(EmployeeLeaveAttachment::class, 'employee_leave_id','id' );
    }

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
            
            // Assuming  is a date column
            $query->whereDate('leave_date', '>=', $startDate)
                  ->whereDate('leave_date', '<=', $endDate);
        }

        return $query;
    }



}
