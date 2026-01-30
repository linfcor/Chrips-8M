<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bulo extends Model
{
        protected $fillable = [
        'texto_bulo',
        'texto_desmentido',
        'user_id'
    ];

    

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
