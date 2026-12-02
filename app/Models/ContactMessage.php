<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function getTopicLabelAttribute(): string
{
    return match ($this->topic) {
        'vendeur'   => 'Vendeur',
        'acheteur'  => 'Acheteur',
        'locataire' => 'Locataire',
        'visite'    => 'Visite',
        'gestion'   => 'Gestion locative',
        'autre'     => 'Autre',
    };
}
}