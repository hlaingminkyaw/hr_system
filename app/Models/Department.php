<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;
    protected $guarded=[];

    public function departmentPositions(): HasMany
    {
        return $this->hasMany(DepartmentPosition::class, 'department_id', 'id');
    }

    public function office(): HasOne
    {
        return $this->hasOne(Office::class, 'id', 'office_id');
    }

    


}
