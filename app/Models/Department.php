<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['department_id', 'college', 'description'];

    public function studentEmployees()
    {
        return $this->hasMany(StudentEmployee::class, 'department_id', 'id');
    }
}
