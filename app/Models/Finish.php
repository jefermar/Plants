<?php

namespace App\Models;

use App\Models\Environment;
use App\Models\Operation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finish extends Model
{
    use HasFactory;

    protected $table = 'finishes';

    protected $fillable = [
        'dry_start_time',
        'dry_end_time',
        'post_dry_weight',
        'dry_pic',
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
     * Foreign key: finish_id
     */
    public function operations()
    {
        return $this->hasMany(Operation::class, 'finish_id');
    }
}
