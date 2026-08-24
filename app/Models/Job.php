<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    public $timestamps = false;
    protected $table = 'job';
    protected $primaryKey = 'job_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'job_title',
        'min_salary',
        'max_salary',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'job_id', 'job_id');
    }
}
