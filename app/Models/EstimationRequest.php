<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstimationRequest extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'area_m2' => 'integer',
        'beds'    => 'integer',
    ];

    public function getTypeLabelAttribute(): string
    {
        return match ($this->property_type) {
            'apartment'  => 'Appartement',
            'villa'      => 'Villa',
            'house'      => 'Maison',
            'duplex'     => 'Duplex',
            'land'       => 'Terrain',
            'commercial' => 'Local commercial',
        };
    }

    public function getTimelineLabelAttribute(): string
    {
        return match ($this->timeline) {
            'urgent'      => 'Urgent (dès que possible)',
            '3_6_months'  => 'Dans les 3 à 6 mois',
            'not_pressed' => 'Pas pressé',
        };
    }
}