<?php

namespace App\Models;

use App\Models\Environment;
use App\Models\Operation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Press extends Model
{
    use HasFactory;

    protected $table = 'presses';

    protected $fillable = [
        'post_press_pic',
        'press_start_time',
        'press_en_time',
        'post_press_weight',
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
     * Foreign key: press_id
     */
    public function operations()
    {
        return $this->hasMany(Operation::class, 'press_id');
    }
}
