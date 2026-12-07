<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Weaknesses extends Model
{
    public function bosses()
    {
        return $this->hasMany(Bosses::class, 'weakness_id');
    }
}
