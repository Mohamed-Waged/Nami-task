<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public $timestamps = false;
    
    protected $fillable = ['name'];

    public function workTimes()
    {
        return $this->hasMany(WorkTime::class);
    }
}
