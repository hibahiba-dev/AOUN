
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des dons | AOUN</title>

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
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }

        .logo {
            color: #B18B51;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        nav a {
            text-decoration: none;
            color: #403832;
            font-weight: bold;
            font-size: 14px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 45px auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .header p {
            color: #82766B;
            line-height: 1.6;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .table-container {
            background: white;
            border-radius: 14px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 5px 22px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 17px 13px;
            text-align: left;
            border-bottom: 1px solid #eee8df;
            font-size: 14px;
        }

        th {
            color: #967442;
            background: #F8F5EF;
        }

        td {
            color: #62574E;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #d4edda;
            color: #155724;
        }

        .rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .proof {
            color: #B18B51;
            text-decoration: none;
            font-weight: bold;
        }

        .proof:hover {
            text-decoration: underline;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .btn {
            border: none;
            padding: 9px 12px;
            border-radius: 7px;
            color: white;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .accept {
            background: #558B62;
        }

        .reject {
            background: #B65C5C;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #82766B;
        }

        .empty h3 {
            color: #403832;
            margin-bottom: 10px;
        }

        footer {
            background: #403832;
            color: #eee5d8;
            text-align: center;
            padding: 23px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .container {
                width: 94%;
            }

            .header h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">AOUN</div>
        <a href="{{ route('association.campaigns.index') }}">
            Retour à mes campagnes
        </a>
    </nav>

    <div class="container">

        <div class="header">
            <h1>Gestion des dons</h1>
            <p>
                Consultez les demandes de dons reçues et gérez
                les contributions de vos campagnes solidaires.
            </p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-container">

            @if($donations->count() > 0)

                <table>
                    <thead>
                        <tr>
                            <th>Donateur</th>
                            <th>Campagne</th>
                            <th>Téléphone</th>
                            <th>Montant</th>
                            <th>Justificatif</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($donations as $donation)

                            <tr>
                                <td>{{ $donation->donor_name }}</td>

                                <td>{{ $donation->campaign->title }}</td>

                                <td>{{ $donation->phone }}</td>

                                <td>
                                    <strong>
                                        {{ number_format($donation->amount, 2, ',', ' ') }} DH
                                    </strong>
                                </td>

                                <td>
                                    <a class="proof"
                                       href="{{ asset('storage/' . $donation->payment_proof) }}"
                                       target="_blank">
                                        Voir le fichier
                                    </a>
                                </td>

                                <td>
                                    @if($donation->status === 'pending')
                                        <span class="status pending">En attente</span>
                                    @elseif($donation->status === 'approved')
                                        <span class="status approved">Accepté</span>
                                    @else
                                        <span class="status rejected">Refusé</span>
                                    @endif
                                </td>

                                <td>
                                    @if($donation->status === 'pending')

                                        <div class="actions">

                                            <form method="POST"
                                                  action="{{ route('association.donations.approve', $donation->id) }}"
                                                  onsubmit="return confirm('Accepter ce don ?')">
                                                @csrf
                                                <button type="submit" class="btn accept">
                                                    Accepter
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('association.donations.reject', $donation->id) }}"
                                                  onsubmit="return confirm('Refuser ce don ?')">
                                                @csrf
                                                <button type="submit" class="btn reject">
                                                    Refuser
                                                </button>
                                            </form>

                                        </div>

                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

            @else

                <div class="empty">
                    <h3>Aucun don pour le moment</h3>
                    <p>Les demandes de dons apparaîtront ici.</p>
                </div>

            @endif

        </div>

    </div>

    <footer>
        © {{ date('Y') }} AOUN — Ensemble, faisons la différence.
    </footer>

</body>
</html>
