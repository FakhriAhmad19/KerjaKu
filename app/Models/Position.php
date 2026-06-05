<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = ['name', 'basic_salary', 'allowance'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
