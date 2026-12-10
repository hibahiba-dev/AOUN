
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle campagne | AOUN</title>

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
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #9C7950;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(64, 56, 50, .07);
        }

        .heading {
            margin-bottom: 30px;
            border-bottom: 1px solid #eee6dc;
            padding-bottom: 22px;
        }

        .heading h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #887e73;
            line-height: 1.6;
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

        input, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e5ded4;
            border-radius: 9px;
            background: #fffdfa;
            color: #403832;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #C5A46D;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .hint {
            color: #968b80;
            font-size: 12px;
            margin-top: 7px;
        }

        .error {
            color: #b44343;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            border: none;
            padding: 13px 24px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-cancel {
            background: #f1ede7;
            color: #62584f;
        }

        .btn-submit {
            background: #B18B51;
            color: white;
        }

        .btn-submit:hover {
            background: #967342;
        }

        @media(max-width: 600px) {
            .card {
                padding: 25px 18px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .heading h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('association.campaigns.index') }}" class="back">
        ← Retour aux campagnes
    </a>

    <div class="card">

        <div class="heading">
            <h1>Créer une nouvelle campagne</h1>
            <p>
                Présentez votre projet solidaire et donnez aux donateurs
                l'occasion de contribuer à votre initiative.
            </p>
        </div>

        <form action="{{ route('association.campaigns.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="title">Titre de la campagne *</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title') }}"
                       placeholder="Ex : Aide aux enfants défavorisés"
                       required>
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description de la campagne *</label>
                <textarea id="description" name="description"
                          placeholder="Décrivez votre projet, ses objectifs et les bénéficiaires..."
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="target_amount">Objectif financier (DH) *</label>
                <input type="number" id="target_amount"
                       name="target_amount"
                       min="1" step="0.01"
                       value="{{ old('target_amount') }}"
                       placeholder="Ex : 15000"
                       required>
                @error('target_amount')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">

                <div class="form-group">
                    <label for="start_date">Date de début</label>
                    <input type="date" id="start_date"
                           name="start_date"
                           value="{{ old('start_date') }}">
                    @error('start_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">Date de fin</label>
                    <input type="date" id="end_date"
                           name="end_date"
                           value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label for="image">Image de la campagne</label>
                <input type="file" id="image" name="image"
                       accept=".jpg,.jpeg,.png,.webp">
                <p class="hint">Formats acceptés : JPG, PNG, WEBP — 2 Mo maximum.</p>
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a href="{{ route('association.campaigns.index') }}"
                   class="btn btn-cancel">Annuler</a>

                <button type="submit" class="btn btn-submit">
                    Créer la campagne
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
