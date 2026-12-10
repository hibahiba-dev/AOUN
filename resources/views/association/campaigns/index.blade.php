```php
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes campagnes | AOUN</title>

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
            min-height: 100vh;
        }

        .header {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #B18B51;
            letter-spacing: 2px;
        }

        .container {
            max-width: 1150px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .top h1 {
            font-size: 29px;
            margin-bottom: 9px;
        }

        .top p {
            color: #887e73;
        }

        .top-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            background: #B18B51;
            color: white;
            padding: 14px 22px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            transition: .2s;
            display: inline-block;
        }

        .btn:hover {
            background: #967342;
        }

        .success {
            background: #e6f3e9;
            color: #347347;
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 25px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
        }

        .campaign {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .campaign img {
            width: 100%;
            height: 185px;
            object-fit: cover;
        }

        .placeholder {
            height: 185px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #E8DDCA, #F0E5E7);
            color: #967342;
            font-size: 40px;
        }

        .content {
            padding: 22px;
        }

        .content h3 {
            font-size: 19px;
            margin-bottom: 12px;
        }

        .content p {
            color: #887e73;
            line-height: 1.6;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .amount {
            color: #9C7950;
            font-weight: bold;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 12px;
            border-radius: 20px;
            background: #f3eee5;
            color: #80643d;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 65px 20px;
            border-radius: 15px;
            text-align: center;
            color: #887e73;
        }

        .empty h2 {
            color: #403832;
            margin-bottom: 12px;
        }
        .result-btn {
    display: block;
    margin-top: 15px;
    padding: 12px;
    text-align: center;
    background: #F1E5E2;
    color: #80643d;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: bold;
    transition: .3s;
}

.result-btn:hover {
    background: #E8DDCA;
}

        @media(max-width: 600px) {
            .header {
                padding: 18px 20px;
            }

            .top h1 {
                font-size: 24px;
            }

            .top-buttons {
                width: 100%;
            }

            .top-buttons .btn {
                text-align: center;
                flex: 1;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="logo">AOUN</div>

    <a href="/" style="color:#80643d;text-decoration:none;">
        Accueil
    </a>
</header>

<main class="container">

    <div class="top">

        <div>
            <h1>Mes campagnes</h1>
            <p>Gérez vos initiatives solidaires depuis votre espace association.</p>
        </div>

        <div class="top-buttons">

            <a href="{{ route('association.campaigns.create') }}" class="btn">
                + Nouvelle campagne
            </a>

            <a href="{{ route('association.donations.index') }}" class="btn">
                Gestion des dons
            </a>

        </div>

    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($campaigns->count() > 0)

        <div class="grid">

            @foreach($campaigns as $campaign)

                <div class="campaign">

                    @if($campaign->image)

                        <img src="{{ asset('storage/' . $campaign->image) }}"
                             alt="{{ $campaign->title }}">

                    @else

                        <div class="placeholder">♡</div>

                    @endif

                    <div class="content">

                        <h3>{{ $campaign->title }}</h3>

                        <p>
                            {{ Str::limit($campaign->description, 120) }}
                        </p>

                        <div class="amount">
                            Objectif :
                            {{ number_format((float) $campaign->target_amount, 2) }} DH
                        </div>

                        <span class="status">
                            {{ ucfirst($campaign->status) }}
                        </span>
                        @if(!$campaign->campaignResult)

    <a href="{{ route('association.campaigns.results.create', $campaign->id) }}"
       class="result-btn">
        Publier les résultats
    </a>

@else

    <a href="{{ route('association.campaigns.results.create', $campaign->id) }}"
       class="result-btn">
        Modifier les résultats / Ajouter des photos
    </a>

@endif
                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h2>Aucune campagne pour le moment</h2>
            <p>Commencez par créer votre première campagne solidaire.</p>
        </div>

    @endif

</main>

</body>
</html>
``` 