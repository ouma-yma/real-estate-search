<footer class="site-footer">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <a class="brand" href="{{ route('home') }}" aria-label="La Perle Immobilière, accueil">
                    <img class="brand-mark" src="{{ asset('img/logo.png') }}" alt=""
                        style="width:120px;height:99px;object-fit:contain;object-position:center;">

                    <span>
                        <span class="brand-name">La Perle</span>
                        <span class="brand-sub">Immobilière</span>
                    </span>
                </a>
                <p class="footer-about">
                    Transaction immobilière et gestion locative à Hammamet. Vente, achat, location annuelle et
                    saisonnière sur la côte du Cap Bon.
                </p>
                <div class="footer-badges">
                    <span>350+ biens vendus</span>
                    <span>Agence agréée</span>
                    <span>Hammamet · Tunisie</span>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h2>Vendeurs</h2>
                <ul>
                    <li><a href="{{ route('sell') }}#services">Nos services</a></li>
                    <li><a href="{{ route('sell') }}#compare">Nos honoraires</a></li>
                    <li><a href="{{ route('sell') }}#valuation">Estimation gratuite</a></li>
                    <li><a href="{{ route('contact') }}?topic=vendeur">Nous contacter</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h2>Acheteurs & Locataires</h2>
                <ul>
                    <li><a href="{{ route('properties.index') }}">Rechercher un bien</a></li>
                    <li><a href="{{ route('properties.index', ['purpose' => 'rent', 'rental_type' => 'annual']) }}">Location
                            annuelle</a></li>
                    <li><a href="{{ route('properties.index', ['purpose' => 'rent', 'rental_type' => 'seasonal']) }}">Location
                            saisonnière</a></li>
                    <li><a href="{{ route('contact') }}">Poser une question</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-lg-4">
                <h2>Notre Agence</h2>
                <ul class="footer-contact">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z" />
                            <circle cx="12" cy="9.5" r="2.5" />
                        </svg>
                        <span>Avenue des États-Unis<br>8050 Hammamet, Tunisie</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z" />
                        </svg>
                        <a href="tel:+21672282120">(+216) 72 282 120</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                        <a href="mailto:contact@laperle-immobiliere.com">contact@laperle-immobiliere.com</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        <span>Lun&ndash;Ven 9h&ndash;18h &middot; Sam 9h&ndash;13h</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ now()->year }} La Perle Immobilière. Tous droits réservés.</span>
            <span>
                <a href="https://www.google.com/maps/place/La+Perle+Immobili%C3%A8re+Hammamet/@36.405691,10.591678,13z"
                    target="_blank" rel="noopener" style="color:inherit;text-decoration:none;opacity:0.8;">Nous trouver
                    sur Google Maps</a>
                &middot;
                <a href="#" style="color:inherit;text-decoration:none;opacity:0.8;">Mentions légales</a>
            </span>
        </div>
    </div>
</footer>
