
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier les résultats | AOUN</title>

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

        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .logo {
            color: #B18B51;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        header a, .back {
            color: #80643d;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 750px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 5px 22px rgba(0,0,0,.05);
        }

        h1 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .intro {
            color: #887e73;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .campaign-info {
            background: #F8F5EF;
            padding: 17px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .campaign-info strong {
            color: #B18B51;
        }

        .field {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
            font-size: 14px;
        }

        textarea, input[type="file"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5ddd2;
            border-radius: 9px;
            background: #fff;
            color: #403832;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }

        textarea:focus, input:focus {
            outline: none;
            border-color: #B18B51;
        }

        .help {
            color: #887e73;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .error {
            color: #b33a3a;
            font-size: 13px;
            margin-top: 7px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            background: #B18B51;
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            background: #967442;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .existing-images {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }

        .existing-images img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 9px;
        }

        .section-title {
            font-size: 16px;
            margin: 25px 0 12px;
            color: #80643d;
        }

        .success {
            background: #edf7ed;
            color: #27632c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 25px 20px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">AOUN</div>
    <a href="{{ route('association.campaigns.index') }}">
        Mes campagnes
    </a>
</header>

<main class="container">

    <div class="form-card">

        <h1>
            {{ $result ? 'Modifier les résultats' : 'Publier les résultats' }}
        </h1>

        <p class="intro">
            Présentez les réalisations de votre campagne et partagez
            les résultats avec les personnes qui vous ont soutenus.
        </p>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="campaign-info">
            Campagne :
            <strong>{{ $campaign->title }}</strong>
        </div>

        <form method="POST"
              action="{{ route('association.campaigns.results.store', $campaign->id) }}"
              enctype="multipart/form-data">

            @csrf

            <div class="field">
                <label for="result_description">
                    Description des résultats
                </label>

                <textarea
                    id="result_description"
                    name="result_description"
                    placeholder="Décrivez les réalisations de votre campagne..."
                    required>{{ old('result_description', $result?->result_description) }}</textarea>

                @error('result_description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="images">
                    Photos des réalisations
                </label>

                <input
                    type="file"
                    id="images"
                    name="images[]"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple>

                <p class="help">
                    Vous pouvez sélectionner plusieurs photos.
                    Formats acceptés : JPG, PNG, WEBP.
                    Taille maximale : 5 Mo par image.
                </p>

                @error('images')
                    <div class="error">{{ $message }}</div>
                @enderror

                @error('images.*')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            @if($result && $result->images->count())
                <h3 class="section-title">Photos déjà publiées</h3>

                <div class="existing-images">
                    @foreach($result->images as $image)
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="Photo de réalisation">
                    @endforeach
                </div>
            @endif

            <div class="field" style="margin-top:25px;">
                <label for="evidence_file">
                    Document justificatif (facultatif)
                </label>

                <input
                    type="file"
                    id="evidence_file"
                    name="evidence_file"
                    accept=".jpg,.jpeg,.png,.webp,.pdf">

                <p class="help">
                    Formats acceptés : JPG, PNG, WEBP ou PDF.
                    Taille maximale : 5 Mo.
                </p>

                @error('evidence_file')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">
                {{ $result ? 'Enregistrer les modifications' : 'Publier les résultats' }}
            </button>

        </form>

        <a href="{{ route('association.campaigns.index') }}" class="back">
            ← Retour à mes campagnes
        </a>

    </div>

</main>

</body>
</html>

