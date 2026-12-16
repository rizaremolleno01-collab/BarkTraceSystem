<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentEmployee extends Model
{
    protected $fillable = ['userid', 'student_id', 'name', 'last_name', 'middlename', 'department_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }
}
