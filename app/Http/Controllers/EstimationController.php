<?php

namespace App\Http\Controllers;

use App\Models\EstimationRequest;
use Illuminate\Http\Request;

class EstimationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:120',
            'phone'           => 'required|string|max:30',
            'email'           => 'nullable|email|max:150',
            'address'         => 'required|string|max:255',
            'neighborhood'    => 'nullable|string|max:100',
            'property_type'   => 'required|in:apartment,villa,house,duplex,land,commercial',
            'area_m2'         => 'required|integer|min:10',
            'beds'            => 'nullable|integer|min:0',
            'condition'       => 'required|in:recent,good,to_renovate',
            'timeline'        => 'required|in:urgent,3_6_months,not_pressed',
            'message'         => 'nullable|string|max:1000',
        ], [
            'name.required'          => 'Merci d\'indiquer votre nom.',
            'phone.required'         => 'Merci d\'indiquer votre numéro de téléphone.',
            'address.required'       => 'Merci d\'indiquer l\'adresse du bien.',
            'property_type.required' => 'Merci de choisir le type de bien.',
            'area_m2.required'       => 'Merci d\'indiquer la surface.',
            'timeline.required'      => 'Merci d\'indiquer votre délai de vente.',
        ]);

        $estimation = EstimationRequest::create($data);

        // Build the WhatsApp message
        $waPhone = config('services.whatsapp.agency_phone', '21623402852');
        
        $lines = [
            "Bonjour La Perle Immobilière,",
            "",
            "Je souhaite faire estimer mon bien :",
            "" . $estimation->address . ($estimation->neighborhood ? ", " . $estimation->neighborhood : ""),
            "" . $estimation->type_label . " - " . $estimation->area_m2 . " m²",
            " Délai : " . $estimation->timeline_label,
            "",
            "Nom : " . $estimation->name,
            "Tél : " . $estimation->phone,
        ];

        if ($estimation->email) $lines[] = "Email : " . $estimation->email;
        if ($request->filled('message')) {
            $lines[] = "";
            $lines[] = "Message :";
            $lines[] = $request->message;
        }

        $waUrl = 'https://wa.me/' . $waPhone . '?text=' . rawurlencode(implode("\n", $lines));

        return back()
            ->with('status', 'Merci ! Votre demande d\'estimation a bien été enregistrée.')
            ->with('wa_url', $waUrl);
    }
}