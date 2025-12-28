<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkTime extends Model
{
    public $timestamps = false;
    
    protected $fillable = ['date','hours','emp_id','project_id','modul_id'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function modul()
    {
        return $this->belongsTo(Modul::class);
    }
}
