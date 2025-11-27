<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualOvertime extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employee()
    {
        return $this->belongsTo(EmployeeInfo::class, 'employee_id', 'id');
    }

    public function scopeFilter($query, $filters)
    {

        // Filter by date, if provided
        if (!empty($filters['overtime_date'])) {
            $query->whereDate('overtime_date', $filters['overtime_date']);
        }

        return $query;
    }
}
