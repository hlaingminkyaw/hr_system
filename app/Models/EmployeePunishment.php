<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeePunishment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employee(): HasOne
    {
        return $this->hasOne(EmployeeInfo::class, 'id', 'employee_id');
    }
    public function punishment(): HasOne
    {
        return $this->hasOne(Punishment::class, 'id', 'punishment_id');
    }

    

    
}
