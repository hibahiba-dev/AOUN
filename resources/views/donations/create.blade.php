
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Faire un don | AOUN</title>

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
            background: #FFFEFC;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #EEE7DD;
        }

        .logo {
            color: #B18B51;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 3px;
            text-decoration: none;
        }

        nav a {
            text-decoration: none;
            color: #625A51;
            font-size: 14px;
        }

        .page-header {
            text-align: center;
            padding: 45px 20px 25px;
        }

        .page-header h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .page-header p {
            color: #81796F;
            line-height: 1.7;
        }

        .container {
            max-width: 750px;
            width: 92%;
            margin: 20px auto 70px;
        }

        .campaign-info {
            background: linear-gradient(120deg, #EFE5D5, #F1E1E4);
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .campaign-info span {
            color: #987747;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .campaign-info h2 {
            margin: 10px 0;
            font-size: 22px;
        }

        .campaign-info p {
            color: #776D63;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            border: 1px solid #EEE7DD;
            box-shadow: 0 10px 30px rgba(64, 56, 50, 0.05);
        }

        .form-card h2 {
            font-size: 21px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
        }

        input:not([type="checkbox"]), textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #E5DED4;
            border-radius: 8px;
            outline: none;
            background: #FFFEFC;
            color: #403832;
        }

        input:focus, textarea:focus {
            border-color: #C5A46D;
        }

        input[type="file"] {
            background: #F8F5EF;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .help {
            color: #8B8176;
            font-size: 12px;
            margin-top: 7px;
        }

        .consent {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 25px 0;
            font-size: 13px;
            color: #625A51;
            line-height: 1.7;
        }

        .consent input {
            margin-top: 4px;
        }

        .error {
            color: #B34B55;
            font-size: 13px;
            margin-top: 7px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 30px;
            background: #B18B51;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #967442;
            transform: translateY(-2px);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #987747;
            text-decoration: none;
            font-size: 14px;
        }

        footer {
            background: #403832;
            color: #E8DDCA;
            padding: 25px;
            text-align: center;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 23px;
            }

            .page-header h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="/" class="logo">AOUN</a>
    <a href="{{ route('campaigns.public') }}">Retour aux campagnes</a>
</nav>

<section class="page-header">
    <h1>Votre geste fait la différence</h1>
    <p>Chaque contribution peut changer une vie. Merci pour votre solidarité.</p>
</section>

<div class="container">

    <div class="campaign-info">
        <span>CAMPAGNE SÉLECTIONNÉE</span>

        <h2>{{ $campaign->title }}</h2>

        <p>
            Association :
            {{ $campaign->association->name ?? 'Association partenaire' }}
        </p>

        <p style="margin-top: 8px;">
            Objectif :
            <strong>{{ number_format($campaign->target_amount, 2, ',', ' ') }} DH</strong>
        </p>
    </div>

    <div class="form-card">

        <h2>Informations du donateur</h2>

        @if ($errors->any())
            <div style="background:#FCEBEC;padding:15px;border-radius:8px;margin-bottom:20px;">
                <strong>Veuillez vérifier les informations :</strong>
                @foreach ($errors->all() as $error)
                    <p class="error">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('donations.store', $campaign->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text"
                       name="donor_name"
                       value="{{ old('donor_name', Auth::user()->name) }}"
                       placeholder="Votre nom complet"
                       required>
            </div>

            <div class="form-group">
                <label>Numéro de téléphone</label>
                <input type="tel"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Exemple : 0612345678"
                       required>
            </div>

            <div class="form-group">
                <label>Montant du don (DH)</label>
                <input type="number"
                       name="amount"
                       value="{{ old('amount') }}"
                       min="1"
                       step="0.01"
                       placeholder="Saisissez le montant"
                       required>
            </div>

            <div class="form-group">
                <label>Preuve du virement bancaire</label>
                <input type="file"
                       name="payment_proof"
                       accept=".jpg,.jpeg,.png,.pdf"
                       required>

                <p class="help">
                    Formats acceptés : JPG, PNG ou PDF. Taille maximale : 5 Mo.
                </p>
            </div>

            <div class="consent">
                <input type="checkbox"
                       name="contact_consent"
                       value="1"
                       {{ old('contact_consent') ? 'checked' : '' }}
                       required>

                <span>
                    J'accepte que l'association me contacte concernant
                    ce don et puisse m'ajouter au groupe WhatsApp de la campagne.
                </span>
            </div>

            <button type="submit" class="submit-btn">
                Envoyer ma demande de don
            </button>

        </form>

        <a href="{{ route('campaigns.public') }}" class="back">
            ← Retour aux campagnes
        </a>

    </div>

</div>

<footer>
    © 2026 AOUN — Solidarité, engagement et générosité.
</footer>

</body>
</html>
