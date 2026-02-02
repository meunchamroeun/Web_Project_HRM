<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $primaryKey = 'department_id';

    protected $fillable = [
        'department_code',
        'department_name',
        'description',
        'department_status',
    ];

    public function getDepartmentDescriptionAttribute(): ?string
    {
        return $this->description;
    }

    public function positions()
    {
        return $this->hasMany(Position::class, 'department_id', 'department_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id', 'department_id');
    }


}
