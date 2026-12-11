<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'reference',
        'type',
        'montant',
        'compte_source_id',
        'compte_destination_id',
    ];

    public function compteSource(): BelongsTo
    {
        return $this->belongsTo(Compte::class, 'compte_source_id');
    }

    public function compteDestination(): BelongsTo
    {
       return $this->belongsTo(Compte::class, 'compte_destination_id');
    }
}