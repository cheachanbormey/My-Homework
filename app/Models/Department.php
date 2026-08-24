<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'department_id';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'department_name',
        'manager_id',
        'location_id',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id', 'department_id');
    }
}
