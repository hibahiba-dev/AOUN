
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Association | AOUN</title>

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
            padding: 45px 20px;
        }

        .container {
            max-width: 760px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            color: #B18B51;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .header p {
            color: #887D72;
            line-height: 1.6;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(64, 56, 50, 0.07);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #E8DDCA;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: #FFFEFC;
            color: #403832;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #C5A46D;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .hint {
            font-size: 12px;
            color: #988D82;
            margin-top: 7px;
        }

        .error {
            color: #B34D5D;
            font-size: 13px;
            margin-top: 6px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #B18B51;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #96713D;
            transform: translateY(-2px);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #A17D50;
            text-decoration: none;
            font-size: 14px;
        }

        .required {
            color: #C58E9C;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 23px 18px;
            }

            .header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="logo">AOUN</div>
        <h1>Créer le profil de votre association</h1>
        <p>
            Présentez votre association et rejoignez notre communauté
            de solidarité et de générosité.
        </p>
    </div>

    <div class="form-card">

        <form action="{{ route('association.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Nom de l'association <span class="required">*</span></label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Ex : Association Espoir"
                       required>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Téléphone <span class="required">*</span></label>
                <input type="text" name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Ex : 06XXXXXXXX"
                       required>
                @error('phone')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Adresse <span class="required">*</span></label>
                <input type="text" name="address"
                       value="{{ old('address') }}"
                       placeholder="Ville, quartier, adresse..."
                       required>
                @error('address')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Catégorie de l'association</label>
                <select name="category_id">
                    <option value="">Choisir une catégorie</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Description de l'association <span class="required">*</span></label>
                <textarea name="description"
                          placeholder="Présentez les objectifs et les activités de votre association..."
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Logo de l'association</label>
                <input type="file" name="logo" accept="image/*">
                <p class="hint">Formats acceptés : JPG, PNG, WEBP. Taille maximale : 2 Mo.</p>
                @error('logo')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="submit-btn">
                Envoyer ma demande
            </button>

        </form>

        <a href="/" class="back">Retour à l'accueil</a>

    </div>

</div>

</body>
</html>
