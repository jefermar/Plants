<?php

namespace App\Models;

use App\Models\Environment;
use App\Models\Operation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Storage extends Model
{
    use HasFactory;

    protected $table = 'storages';

    protected $fillable = [
        'seed_pic',
        'unload_time',
        'seed_weight',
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
     * Foreign key: storage_id
     */
    public function operations()
    {
        return $this->hasMany(Operation::class, 'storage_id');
    }
}
