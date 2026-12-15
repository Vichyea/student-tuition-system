<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = ['name', 'sequence', 'is_current'];

    protected $casts = ['is_current' => 'boolean'];

    public static function current(): ?self
    {
        return static::where('is_current', true)->first();
    }

    public function next(): ?self
    {
        return static::where('sequence', $this->sequence + 1)->first();
    }
}
