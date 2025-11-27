<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeInfo extends Model
{
    use HasFactory;

    protected $guarded= [];

    protected $appends = ['employee_salary','employee_default_salary'];

    public function employeeHistory()
    {
        return $this->hasOne(EmployeeHistory::class, 'employee_id', 'id')->where('status', 'active');
    }

    public function employeeShift()
    {
        return $this->hasOne(EmployeeShift::class, 'employee_id', 'id')->where('active', '1');
    }

    public function employeeDeposit(){
        return $this->hasOne(EmployeeDeposit::class,'employee_id', 'id');
    }

    public function positionHistory()
    {
        return $this->hasOneThrough(
            PositionHistory::class,
            EmployeeHistory::class,
            'employee_id',      // Foreign key on EmployeeHistory table
            'id',               // Foreign key on PositionHistory table
            'id',               // Local key on EmployeeInfo table
            'position_history_id' // Local key on EmployeeHistory table
        );
    }


    // Accessing office via PositionHistory through EmployeeHistory
    public function office()
    {
        return $this->hasOneThrough(
            Office::class,
            PositionHistory::class,
            'id', // Foreign key on PositionHistory table (id)
            'id', // Foreign key on Office table (id)
            'position_history_id', // Local key on EmployeeHistory table
            'office_id', // Local key on PositionHistory table,
        );
    }


    public function education(): HasOne
    {
        return $this->hasOne(Education::class, 'id', 'education_id');
    }

    

    public function getEmployeeSalaryAttribute()
    {

        $employee_history = EmployeeHistory::where('employee_id',operator: $this->id)->where('status','active')->first();
       
       
        $position_history = PositionHistory::where('id',$employee_history->position_history_id)->first();
        
       
        $amount = $employee_history->additional_salary + $position_history->default_salary ?? null;

        return $amount;
    }

    public function getEmployeeDefaultSalaryAttribute()
    {
        $employee_history = EmployeeHistory::where('employee_id',$this->id)->where('status','active')->first();
       
        $position_history = PositionHistory::where('id',$employee_history->position_history_id)->first();

        return $position_history->default_salary ?? null;
    }

    public function shifts()
    {
        return $this->hasMany(EmployeeShift::class, 'employee_id');
    }


    public function scopeFilter($query, $filters)
    {

        if (isset($filters['employee_name']) && $filters['employee_name']) {
            $query->where('id', $filters['employee_name']);
        }

        // Check if the shift filter is set
        if (isset($filters['shift']) && $filters['shift']) {

            if($filters['shift'] != "all"){
                $query->whereHas('shifts', function($q) use ($filters) {
                    $q->where('shift_id', $filters['shift'])
                    ->where('active', true); // Ensure that the shift is active
                });
            }
            
        }

        return $query;
    }

    public function blacklist()
{
    return $this->hasOne(EmployeeBlacklist::class, 'employee_id', 'id');}


    
}
