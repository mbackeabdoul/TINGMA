<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compte extends Model
{
    protected $fillable = ['user_id', 'solde'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactionsEnvoyees(): HasMany
    {
        return $this->hasMany(Transaction::class, 'compte_source_id');
    }

    public function transactionsRecues(): HasMany
    {
        return $this->hasMany(Transaction::class, 'compte_destination_id');
    }

}