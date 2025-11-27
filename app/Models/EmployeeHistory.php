<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function positionHistory()
    {
        return $this->belongsTo(PositionHistory::class, 'position_history_id', 'id');
    }
    
}
