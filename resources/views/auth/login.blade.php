
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | AOUN</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #F8F5EF, #F2E6E3);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: #fffdf9;
            padding: 45px;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(64, 56, 50, 0.09);
        }

        .logo {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 4px;
            color: #403832;
        }

        .logo span {
            color: #C58E9C;
        }

        .subtitle {
            text-align: center;
            color: #8D8279;
            margin: 12px 0 35px;
            font-size: 14px;
        }

        h2 {
            color: #403832;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .description {
            color: #948981;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #554B43;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #E8DDCA;
            border-radius: 10px;
            background: #fff;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #C58E9C;
            box-shadow: 0 0 0 3px rgba(197, 142, 156, 0.12);
        }

        .error {
            color: #B54747;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #B18B51;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #96713D;
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 28px;
            color: #8D8279;
            font-size: 14px;
        }

        .register-link a {
            color: #B18B51;
            font-weight: 600;
            text-decoration: none;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #A69A90;
            font-size: 13px;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">A<span>O</span>UN</div>
    <p class="subtitle">Solidarité · Engagement · Espoir</p>

    <h2>Bienvenue !</h2>
    <p class="description">Connectez-vous à votre espace AOUN.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Adresse e-mail</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="exemple@email.com" required>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password"
                   placeholder="Votre mot de passe" required>

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Se connecter</button>
    </form>

    <div class="register-link">
        Vous n'avez pas encore de compte ?
        <a href="{{ route('register') }}">Créer un compte</a>
    </div>

    <a href="/" class="back-home">← Retour à l'accueil</a>

</div>

</body>
</html>
