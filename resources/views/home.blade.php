
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AOUN | Solidarité & Générosité</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F8F5EF;
            color: #403832;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            min-height: 88px;
            padding: 18px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #FFFEFC;
            border-bottom: 1px solid #EEE7DD;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #403832;
            text-decoration: none;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #C5A46D;
            color: white;
            border-radius: 13px;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        nav a {
            text-decoration: none;
            color: #625A51;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover { color: #C58E9C; }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-buttons a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .login { color: #403832; }

        .register {
            background: #C5A46D;
            color: white;
            padding: 13px 23px;
            border-radius: 30px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .register:hover {
            background: #A98A56;
            transform: translateY(-2px);
        }

        .campaign-link {
            color: #A56F7D;
            font-weight: 700;
            text-decoration: none;
            font-size: 14px;
        }

        .campaign-link:hover { color: #C58E9C; }

        /* HERO SECTION */
        .hero {
            min-height: 610px;
            padding: 100px 10%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background:
                radial-gradient(circle at 15% 20%, #F1DDE1 0%, transparent 28%),
                radial-gradient(circle at 85% 80%, #EFE5D5 0%, transparent 30%),
                #F8F6F1;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 850px;
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-block;
            color: #A56F7D;
            background: #F1E1E4;
            padding: 11px 22px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 30px;
        }

        .hero h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 62px;
            line-height: 1.25;
            color: #403832;
            margin-bottom: 25px;
        }

        .hero h1 span { color: #C58E9C; }

        .hero p {
            font-size: 17px;
            line-height: 1.9;
            color: #777067;
            margin: 0 auto 35px;
            max-width: 650px;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .primary-btn,
        .secondary-btn {
            display: inline-block;
            text-decoration: none;
            padding: 16px 30px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .primary-btn {
            background: #B18B51;
            color: white;
            box-shadow: 0 8px 20px rgba(177, 139, 81, 0.18);
        }

        .primary-btn:hover {
            background: #967442;
            transform: translateY(-3px);
        }

        .secondary-btn {
            color: #8E6873;
            background: #F1E1E4;
        }

        .secondary-btn:hover {
            background: #E9CDD4;
            transform: translateY(-3px);
        }

        .hero-line {
            width: 65px;
            height: 3px;
            background: #D5A5AF;
            margin: 0 auto 28px;
            border-radius: 5px;
        }

        /* INTRO SECTION */
        .intro {
            padding: 85px 8%;
            text-align: center;
            background: #FFFEFC;
        }

        .section-label {
            color: #B18B51;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .intro h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: #403832;
            margin-bottom: 18px;
        }

        .intro h2 span { color: #C58E9C; }

        .intro-text {
            max-width: 650px;
            margin: auto;
            color: #777067;
            font-size: 15px;
            line-height: 1.9;
        }

        /* VALUES */
        .values {
            padding: 65px 8% 90px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            background: #F8F5EF;
        }

        .value-card {
            background: #FFFEFC;
            padding: 38px 28px;
            text-align: center;
            border: 1px solid #EEE7DD;
            border-radius: 18px;
            transition: 0.3s;
        }

        .value-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(64, 56, 50, 0.07);
        }

        .value-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #F1E1E4;
            color: #A56F7D;
            font-size: 25px;
        }

        .value-card:nth-child(2) .value-icon {
            background: #EFE5D5;
            color: #A98A56;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 13px;
            color: #403832;
        }

        .value-card p {
            color: #81796F;
            font-size: 14px;
            line-height: 1.8;
        }

        /* FOOTER */
        footer {
            padding: 28px 8%;
            background: #403832;
            color: #E8DDCA;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 13px;
        }

        footer strong {
            color: #E3C5CC;
            letter-spacing: 2px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar {
                padding: 20px 5%;
                flex-wrap: wrap;
                gap: 20px;
            }

            nav {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 18px;
            }

            .hero h1 { font-size: 48px; }

            .values { grid-template-columns: 1fr; }
        }

        @media (max-width: 550px) {
            .nav-buttons { gap: 12px; }

            .register { padding: 11px 15px; }

            .hero {
                padding: 80px 6%;
                min-height: 540px;
            }

            .hero h1 { font-size: 38px; }

            .hero p { font-size: 15px; }

            .intro h2 { font-size: 30px; }

            footer {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    @if(session('success'))
        <div style="
            background: #e8f5e9;
            color: #2e7d32;
            padding: 18px;
            margin: 20px auto;
            width: 85%;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
        ">
            {{ session('success') }}
        </div>
    @endif

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="/" class="logo">
            <span class="logo-icon">A</span>
            <span>AOUN</span>
        </a>

        <nav>
            <a href="/">Accueil</a>
            <a href="#associations">Associations</a>
            <a href="{{ route('campaigns.public') }}">Campagnes</a>
            <a href="#apropos">À propos</a>
        </nav>

        <div class="nav-buttons">

            @auth
                <span class="login">
                    Bonjour, {{ Auth::user()->name }}
                </span>

                @if(Auth::user()->role === 'association')
                    <a href="{{ route('association.campaigns.index') }}"
                       class="campaign-link">
                        Mes campagnes
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="register">
                        Déconnexion
                    </button>
                </form>

            @else
                <a href="{{ route('login') }}" class="login">Connexion</a>

                <a href="{{ route('register') }}" class="register">
                    Rejoindre AOUN
                </a>
            @endauth

        </div>

    </header>

    <!-- HERO -->
    <main>

        <section class="hero">

            <div class="hero-content">

                <div class="hero-label">
                    ENSEMBLE POUR UN AVENIR MEILLEUR
                </div>

                <div class="hero-line"></div>

                <h1>
                    La solidarité commence<br>
                    par un <span>simple geste.</span>
                </h1>

                <p>
                    AOUN est une plateforme qui rapproche les personnes
                    généreuses des associations engagées. Ensemble,
                    transformons chaque geste de solidarité en un véritable
                    impact positif.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('campaigns.public') }}" class="primary-btn">
                        Découvrir les campagnes
                    </a>

                    <a href="#apropos" class="secondary-btn">
                        En savoir plus
                    </a>
                </div>

            </div>

        </section>

        <!-- INTRODUCTION -->
        <section class="intro" id="apropos">

            <div class="section-label">NOTRE MISSION</div>

            <h2>
                Donner du sens à <span>la solidarité</span>
            </h2>

            <p class="intro-text">
                Nous croyons que chaque personne peut contribuer à rendre
                le monde meilleur. AOUN facilite la rencontre entre les
                donateurs et les associations afin de soutenir des projets
                qui changent réellement des vies.
            </p>

        </section>

        <!-- VALUES -->
        <section class="values" id="associations">

            <div class="value-card">

                <div class="value-icon">♡</div>

                <h3>Associations engagées</h3>

                <p>
                    Découvrez des associations qui œuvrent chaque jour
                    pour améliorer la vie des personnes dans le besoin.
                </p>

            </div>

            <div class="value-card" id="campagnes">

                <div class="value-icon">✦</div>

                <h3>Campagnes solidaires</h3>

                <p>
                    Explorez des campagnes variées et choisissez
                    les initiatives que vous souhaitez soutenir.
                </p>

            </div>

            <div class="value-card">

                <div class="value-icon">♡</div>

                <h3>Un impact réel</h3>

                <p>
                    Chaque contribution compte et participe à construire
                    une communauté plus solidaire et responsable.
                </p>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>

        <p>© 2026 <strong>AOUN</strong> — Tous droits réservés.</p>

        <p>La solidarité nous rassemble.</p>

    </footer>

</body>
</html>
