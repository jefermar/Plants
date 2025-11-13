<?php

namespace App\Models;

use App\Models\Environment;
use App\Models\Operation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grow extends Model
{
    use HasFactory;

    protected $table = 'grows';

    protected $fillable = [
        'grow_start_time',
        'grow_end_time',
        'spray_count',
        'post_grow_weight',
        'grow_pic',
        'environment_id'
    ];

    /**
     * Relación belongsTo con Environment
     * Foreign key: environment_id
     */
    public function environment()
    {
        return $this->belongsTo(Environment::class, 'environment_id');
    }


    /**
     * Relación hasMany con Operation
     * Foreign key: grow_id
     */
    public function operations()
    {
        return $this->hasMany(Operation::class, 'grow_id');
    }
}
