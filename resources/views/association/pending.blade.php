
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande en attente | AOUN</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F8F5EF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #403832;
        }

        .card {
            background: white;
            max-width: 620px;
            width: 100%;
            padding: 50px 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(64, 56, 50, 0.08);
        }

        .logo {
            color: #B18B51;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 4px;
            margin-bottom: 35px;
        }

        .icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #F5E9EB;
            color: #C58E9C;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 17px;
        }

        p {
            color: #81766C;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 18px;
        }

        .status {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 30px;
            background: #F8F0E2;
            color: #A17D50;
            font-size: 13px;
            font-weight: bold;
            margin: 10px 0 25px;
        }

        .home-btn {
            display: inline-block;
            padding: 14px 28px;
            background: #B18B51;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            transition: 0.3s;
        }

        .home-btn:hover {
            background: #96713D;
            transform: translateY(-2px);
        }

        @media(max-width: 500px) {
            .card {
                padding: 35px 22px;
            }

            h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="logo">AOUN</div>

        <div class="icon">✓</div>

        <h1>Votre demande a été envoyée !</h1>

        <p>
            Merci d'avoir choisi AOUN.
            Votre demande d'inscription en tant qu'association
            a bien été reçue.
        </p>

        <div class="status">
            Demande en attente de validation
        </div>

        <p>
            Notre équipe va examiner les informations fournies.
            Vous pourrez accéder à votre espace association
            après la validation de votre compte.
        </p>

        <a href="/" class="home-btn">Retour à l'accueil</a>

    </div>

</body>
</html>
