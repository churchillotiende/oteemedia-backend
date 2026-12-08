<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    // @property string $name
    use HasFactory;

    protected $fillable = [
        'name',
        'department_id',
    ];

    public function designations(): HasMany
    {
        return $this->hasMany(Designation::class, 'department_id');
    }

    public function employee(): HasMany
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}
