<?php

namespace App\Models;

use App\Models\Environment;
use App\Models\Operation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mist extends Model
{
    use HasFactory;

    protected $table = 'mists';

    protected $fillable = [
        'post_mist_pic',
        'zerotol_time',
        'ro_time',
        'mist_weight',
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
     * Foreign key: mist_id
     */
    public function operations()
    {
        return $this->hasMany(Operation::class, 'mist_id');
    }
}
