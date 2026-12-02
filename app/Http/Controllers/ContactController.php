<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Listing;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $latest = Listing::onMarket()
            ->orderByDesc('listed_at')
            ->limit(4)
            ->get();

        if ($latest->isEmpty()) {
            $latest = Listing::orderByDesc('listed_at')->limit(4)->get();
        }

        $totalAvailable = Listing::onMarket()->count();

        $prefilledListing = $request->query('listing')
            ? Listing::where('slug', $request->query('listing'))->first()
            : null;

        $prefillTopic = $request->query('topic');

        return view('contact', compact('latest', 'totalAvailable', 'prefilledListing', 'prefillTopic'));
    }

    public function store(Request $request)
    {
        $isVisit = $request->input('topic') === 'visite';

        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'nullable|email|max:150',
            'phone'   => $isVisit ? 'required|string|max:30' : 'nullable|string|max:30',
            'topic'   => 'required|in:vendeur,acheteur,locataire,visite,gestion,autre',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required'    => 'Merci d\'indiquer votre nom.',
            'email.email'      => 'Cet email n\'est pas valide.',
            'phone.required'   => 'Merci d\'indiquer votre numéro de téléphone.',
            'topic.required'   => 'Merci de choisir un sujet.',
            'message.required' => 'Merci d\'écrire un message.',
            'message.min'      => 'Votre message est trop court (minimum 10 caractères).',
        ]);

        $data['listing_slug'] = $request->input('listing_slug');

        $contact = ContactMessage::create($data);

        // Build the pre-filled WhatsApp message the USER will send to the AGENCY
        $waUrl = $this->buildWhatsAppUrl($contact);

        return back()
            ->with('status', 'Merci ! Votre demande a bien été enregistrée.')
            ->with('wa_url', $waUrl);
    }

    /**
     * Build a wa.me link the user clicks to continue on WhatsApp.
     * Opens WhatsApp Web on desktop, WhatsApp app on mobile.
     */
    private function buildWhatsAppUrl(ContactMessage $contact): string
    {
        // Agency WhatsApp number — the first mobile line
        $waPhone = config('services.whatsapp.agency_phone', '21622023210');

        $lines = ["Bonjour La Perle Immobilière,", ""];

        $lines[] = match ($contact->topic) {
            'visite'    => "Je viens de faire une demande de visite sur votre site.",
            'vendeur'   => "Je souhaite faire estimer mon bien.",
            'acheteur'  => "Je cherche un bien à acheter à Hammamet.",
            'locataire' => "Je cherche un bien à louer à Hammamet.",
            'gestion'   => "Je souhaite des informations sur la gestion locative.",
            default     => "Je vous contacte via votre site web.",
        };

        if ($contact->listing_slug) {
            $lines[] = "Bien concerné : " . $contact->listing_slug;
        }

        $lines[] = "";
        $lines[] = "Nom : " . $contact->name;
        if ($contact->phone) $lines[] = "Téléphone : " . $contact->phone;
        if ($contact->email) $lines[] = "Email : " . $contact->email;

        $lines[] = "";
        $lines[] = "Mon message :";
        $lines[] = $contact->message;

        return 'https://wa.me/' . $waPhone . '?text=' . rawurlencode(implode("\n", $lines));
    }
}