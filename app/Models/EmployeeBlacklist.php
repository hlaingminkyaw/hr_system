<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeBlacklist extends Model
{
    protected $fillable = [
        'employee_id',
        'reason',
    ];

    public function employee()
{
    return $this->belongsTo(EmployeeInfo::class, 'employee_id');
}

}

