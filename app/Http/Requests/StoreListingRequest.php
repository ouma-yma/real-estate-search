<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isLand     = $this->input('type') === 'land';
        $isRent     = $this->input('purpose') === 'rent';
        $isSeasonal = $isRent && $this->input('rental_type') === 'seasonal';


        return [
            'title'           => 'required|string|max:255',
            'address'         => 'nullable|string|max:255',
            'neighborhood'    => 'required|string|max:100',
            'delegation'      => 'nullable|string|max:100',
            'gouvernorat'     => 'nullable|string|max:100',
            'purpose'         => 'required|in:sale,rent',
            'type'            => 'required|in:apartment,villa,house,duplex,land,commercial,building',
            'status'          => 'required|in:active,new,open_house,reduced,pending,sold,rented',

            // Money — sale
            'price'           => $isRent ? 'nullable|integer|min:0' : 'required|integer|min:1',

            // Money — rental
            'rental_type'     => $isRent ? 'required|in:annual,seasonal' : 'nullable|in:annual,seasonal',
            'rent_monthly'    => ($isRent && ! $isSeasonal) ? 'required|integer|min:1' : 'nullable|integer|min:0',
            'price_per_night' => $isSeasonal ? 'required|integer|min:1' : 'nullable|integer|min:0',
            'seasonal_period' => $isSeasonal ? 'nullable|string|max:100' : 'nullable|string|max:100',
            'deposit'         => 'nullable|integer|min:0',
            'charges_monthly' => 'nullable|integer|min:0',
            'amenities'       => 'nullable|array',
            'amenities.*'     => 'string|max:50',
            'custom_amenities' => 'nullable|string|max:500', 

            'lease_term'      => 'nullable|string|max:50',

            // Residential
            'beds'            => $isLand ? 'nullable|integer' : 'required|integer|min:1|max:20',
            'baths'           => $isLand ? 'nullable|integer' : 'required|integer|min:1|max:20',
            'area_m2'         => $isLand ? 'nullable|integer' : 'required|integer|min:1',
            'etage'           => 'nullable|string|max:50',

            // Land
            'lot_m2'          => 'nullable|integer|min:0',
            'zoning'          => 'nullable|string|max:100',
            'buildable'       => 'nullable|boolean',
            'titre_foncier'   => 'nullable|string|max:100',

            // Extras
            'feature'         => 'nullable|string|max:100',
            'description'     => 'nullable|string|max:1000',
            'pets_allowed'    => 'nullable|boolean',
            'furnished'       => 'nullable|boolean',

            // Images
            'image'           => 'required_without:image_file|string|max:255|nullable',
            'image_file'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'image_alt'       => 'required|string|max:255',
            'gallery_images'   => 'nullable|array|max:15',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

            'listed_at'       => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'price.required'           => 'Le prix de vente est requis.',
            'rent_monthly.required'    => 'Le loyer mensuel est requis pour une location annuelle.',
            'price_per_night.required' => 'Le prix par nuit est requis pour une location saisonnière.',
            'rental_type.required'     => 'Choisissez Annuelle ou Saisonnière pour une location.',
            'rental_type.in'           => 'Type de location invalide.',
            'image.required_without'   => 'Fournissez un chemin d\'image ou téléversez une image.',
            'image_file.image'         => 'Le fichier doit être une image.',
            'image_file.max'           => 'L\'image ne doit pas dépasser 5 Mo.',
            'gallery_images.max'       => 'Maximum 15 images dans la galerie.',
            'gallery_images.*.image'   => 'Chaque fichier de la galerie doit être une image.',
        ];
    }
}
