<?php

namespace App\Models;

use App\Models\Finish;
use App\Models\Grow;
use App\Models\Mist;
use App\Models\Press;
use App\Models\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Environment extends Model
{
    use HasFactory;

    protected $table = 'environments';

    protected $fillable = [
        'temp',
        'humid',
        'temp_humid_time',
        'bug_trap_pic'
    ];

    /**
     * Relación hasMany con Storage
     * Foreign key: environment_id
     */
    public function storages()
    {
        return $this->hasMany(Storage::class, 'environment_id');
    }


    /**
     * Relación hasMany con Mist
     * Foreign key: environment_id
     */
    public function mists()
    {
        return $this->hasMany(Mist::class, 'environment_id');
    }


    /**
     * Relación hasMany con Press
     * Foreign key: environment_id
     */
    public function presses()
    {
        return $this->hasMany(Press::class, 'environment_id');
    }


    /**
     * Relación hasMany con Grow
     * Foreign key: environment_id
     */
    public function grows()
    {
        return $this->hasMany(Grow::class, 'environment_id');
    }


    /**
     * Relación hasMany con Finish
     * Foreign key: environment_id
     */
    public function finishes()
    {
        return $this->hasMany(Finish::class, 'environment_id');
    }
}
