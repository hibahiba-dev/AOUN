
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nos campagnes | AOUN</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F8F5EF;
            color: #403832;
        }

        nav {
            background: #fff;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #B18B51;
            letter-spacing: 2px;
        }

        .nav-links a {
            text-decoration: none;
            color: #403832;
            margin-left: 25px;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #B18B51;
        }

        .hero {
            text-align: center;
            padding: 65px 20px 45px;
            background: linear-gradient(135deg, #F8F5EF, #F1E5E2);
        }

        .hero h1 {
            font-size: 36px;
            color: #403832;
            margin-bottom: 15px;
        }

        .hero p {
            color: #82766B;
            font-size: 16px;
            line-height: 1.7;
        }

        .hero-line {
            width: 65px;
            height: 3px;
            background: #C5A46D;
            margin: 22px auto 0;
            border-radius: 5px;
        }

        .container {
            width: 85%;
            max-width: 1200px;
            margin: 55px auto;
        }

        .campaigns {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
        }

        .campaign-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(0,0,0,0.06);
            transition: 0.3s;
            border: 1px solid #eee8df;
        }

        .campaign-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(0,0,0,0.10);
        }

        .card-content {
            padding: 25px;
        }

        .campaign-card h2 {
            font-size: 21px;
            color: #403832;
            margin-bottom: 12px;
        }

        .association {
            color: #B18B51;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .description {
            color: #82766B;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .target {
            background: #F8F5EF;
            padding: 13px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .target strong {
            color: #B18B51;
        }

        .progress-section {
            margin-top: 18px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .collected {
            color: #9C7950;
            font-weight: bold;
        }

        .percentage {
            color: #80643d;
            font-weight: bold;
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background: #eee8df;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #C5A46D, #B18B51);
            border-radius: 20px;
            transition: width 0.4s ease;
        }

        .status-completed {
            display: inline-block;
            background: #e6f3e9;
            color: #347347;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .results-box {
            background: #F8F5EF;
            border-left: 3px solid #C5A46D;
            padding: 17px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .results-box h3 {
            color: #9C7950;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .results-box p {
            color: #82766B;
            font-size: 14px;
            line-height: 1.8;
        }

        .results-amount {
            margin-top: 12px;
            font-size: 14px;
            color: #403832;
        }

        .results-amount strong {
            color: #B18B51;
        }

        .evidence-link {
            display: inline-block;
            margin-top: 14px;
            color: #967442;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .evidence-link:hover {
            text-decoration: underline;
        }

        /* PHOTOS DES REALISATIONS */

        .gallery-title {
            color: #9C7950;
            font-size: 15px;
            margin-top: 22px;
            margin-bottom: 12px;
        }

        .results-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .results-gallery a {
            display: block;
            overflow: hidden;
            border-radius: 9px;
        }

        .results-gallery img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            display: block;
            border-radius: 9px;
            transition: transform 0.3s;
        }

        .results-gallery img:hover {
            transform: scale(1.06);
        }

        .donate-btn {
            display: block;
            margin-top: 18px;
            padding: 13px;
            text-align: center;
            background: #B18B51;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .donate-btn:hover {
            background: #967442;
        }

        .empty {
            background: white;
            padding: 50px 25px;
            border-radius: 15px;
            text-align: center;
            color: #82766B;
            box-shadow: 0 5px 22px rgba(0,0,0,0.04);
        }

        .empty h2 {
            color: #403832;
            margin-bottom: 12px;
        }

        footer {
            background: #403832;
            color: #eee5d8;
            text-align: center;
            padding: 25px 15px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            nav {
                padding: 18px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links a {
                margin: 0 8px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .container {
                width: 90%;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">AOUN</div>

        <div class="nav-links">
            <a href="{{ url('/') }}">Accueil</a>
            <a href="{{ route('campaigns.public') }}">Campagnes</a>

            @auth
                <a href="{{ url('/') }}">Mon espace</a>
            @else
                <a href="{{ route('login') }}">Connexion</a>
                <a href="{{ route('register') }}">Inscription</a>
            @endauth
        </div>
    </nav>

    <section class="hero">
        <h1>Nos campagnes solidaires</h1>

        <p>
            Découvrez les initiatives de nos associations partenaires
            et participez à construire un avenir meilleur.
        </p>

        <div class="hero-line"></div>
    </section>

    <div class="container">

        @if($campaigns->count() > 0)

            <div class="campaigns">

                @foreach($campaigns as $campaign)

                    @php
                        $collected = (float) ($campaign->collected_amount ?? 0);
                        $target = (float) $campaign->target_amount;

                        $percentage = $target > 0
                            ? min(100, ($collected / $target) * 100)
                            : 0;

                        $isCompleted = $campaign->status === 'completed';
                    @endphp

                    <div class="campaign-card">

                        <div class="card-content">

                            <h2>{{ $campaign->title }}</h2>

                            <div class="association">
                                {{ $campaign->association->name ?? 'Association partenaire' }}
                            </div>

                            @if($isCompleted)
                                <span class="status-completed">
                                    Campagne terminée
                                </span>
                            @endif

                            <p class="description">
                                {{ $campaign->description }}
                            </p>

                            <div class="target">
                                Objectif de collecte :
                                <strong>
                                    {{ number_format($target, 2, ',', ' ') }} DH
                                </strong>
                            </div>

                            <div class="progress-section">

                                <div class="progress-info">
                                    <span class="collected">
                                        Collecté :
                                        {{ number_format($collected, 2, ',', ' ') }} DH
                                    </span>

                                    <span class="percentage">
                                        {{ number_format($percentage, 0) }}%
                                    </span>
                                </div>

                                <div class="progress-bar">
                                    <div class="progress-fill"
                                         style="width: {{ $percentage }}%;">
                                    </div>
                                </div>

                            </div>

                            {{-- RESULTATS ET PHOTOS DE LA CAMPAGNE --}}

                            @if($isCompleted && $campaign->result)

                                <div class="results-box">

                                    <h3>Résultats de la campagne</h3>

                                    <p>
                                        {{ $campaign->result->result_description }}
                                    </p>

                                    <div class="results-amount">
                                        Montant final collecté :
                                        <strong>
                                            {{ number_format((float) $campaign->result->collected_amount, 2, ',', ' ') }}
                                            DH
                                        </strong>
                                    </div>

                                    @if($campaign->result->evidence_file)

                                        <a href="{{ asset('storage/' . $campaign->result->evidence_file) }}"
                                           target="_blank"
                                           class="evidence-link">
                                            Consulter le justificatif
                                        </a>

                                    @endif

                                    {{-- AFFICHAGE DE TOUTES LES PHOTOS --}}

                                    @if($campaign->result->images && $campaign->result->images->count() > 0)

                                        <h4 class="gallery-title">
                                            Photos des réalisations
                                        </h4>

                                        <div class="results-gallery">

                                            @foreach($campaign->result->images as $image)

                                                <a href="{{ asset('storage/' . $image->image_path) }}"
                                                   target="_blank">

                                                    <img
                                                        src="{{ asset('storage/' . $image->image_path) }}"
                                                        alt="Photo de réalisation"
                                                    >

                                                </a>

                                            @endforeach

                                        </div>

                                    @endif

                                </div>

                            @endif

                            {{-- BOUTON DE DON --}}

                            @if(!$isCompleted && Auth::check() && Auth::user()->role === 'donor')

                                <a href="{{ route('donations.create', $campaign->id) }}"
                                   class="donate-btn">
                                    Faire un don
                                </a>

                            @elseif(!$isCompleted && !Auth::check())

                                <a href="{{ route('login') }}"
                                   class="donate-btn">
                                    Connectez-vous pour faire un don
                                </a>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                <h2>Aucune campagne disponible</h2>

                <p>
                    Nos associations préparent actuellement de nouvelles campagnes.
                    Revenez bientôt pour découvrir leurs initiatives.
                </p>
            </div>

        @endif

    </div>

    <footer>
        © {{ date('Y') }} AOUN — Ensemble, faisons la différence.
    </footer>

</body>
</html>



