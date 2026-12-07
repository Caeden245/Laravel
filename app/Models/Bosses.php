<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Bosses extends Model
{
    public function weaknesses()
    {
        return $this->belongsTo(Weaknesses::class, 'weakness_id');
    }
}
