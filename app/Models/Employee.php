<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public $timestamps = false;
    
    protected $fillable = ['name', 'salary'];

    public function workTimes()
    {
        return $this->hasMany(WorkTime::class, 'emp_id');
    }
}
