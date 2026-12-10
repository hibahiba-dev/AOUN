
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | AOUN</title>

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

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #403832;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
        }

        .logo {
            font-size: 27px;
            color: #D5B77F;
            font-weight: bold;
            letter-spacing: 4px;
            text-align: center;
            margin-bottom: 10px;
        }

        .admin-label {
            text-align: center;
            color: #D8CFC3;
            font-size: 12px;
            margin-bottom: 45px;
        }

        .menu-title {
            color: #B7AA9C;
            font-size: 11px;
            letter-spacing: 1px;
            margin: 25px 10px 12px;
        }

        .menu-item {
            display: block;
            padding: 14px 13px;
            border-radius: 8px;
            color: #E8DDCA;
            text-decoration: none;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .menu-item.active {
            background: #B18B51;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .welcome {
            color: #887D72;
            font-size: 13px;
            margin-top: 7px;
        }

        .admin-name {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(64,56,50,0.04);
            border: 1px solid #EFE8DD;
        }

        .stat-card p {
            color: #887D72;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .stat-card h2 {
            font-size: 30px;
            color: #403832;
        }

        .stat-card span {
            display: block;
            width: 35px;
            height: 4px;
            border-radius: 5px;
            background: #C5A46D;
            margin-top: 15px;
        }

        .stat-card:nth-child(2) span {
            background: #D5A5AF;
        }

        .stat-card:nth-child(3) span {
            background: #9EAD91;
        }

        .stat-card:nth-child(4) span {
            background: #C58E9C;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(64,56,50,0.04);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 10px;
        }

        .table-header h2 {
            font-size: 19px;
        }

        .table-header p {
            font-size: 12px;
            color: #988D82;
            margin-top: 7px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            font-size: 12px;
            color: #887D72;
            background: #FAF8F4;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #F0EBE4;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            background: #F8F0E2;
            color: #A17D50;
        }

        .status.approved {
            background: #EDF3E9;
            color: #637B57;
        }

        .status.rejected {
            background: #F8EDEF;
            color: #B34D5D;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-btn {
            border: none;
            padding: 9px 12px;
            border-radius: 7px;
            color: white;
            font-size: 11px;
            cursor: pointer;
        }

        .approve-btn {
            background: #718866;
        }

        .approve-btn:hover {
            background: #596E4F;
        }

        .reject-btn {
            background: #C47780;
        }

        .reject-btn:hover {
            background: #A85D68;
        }

        .no-action {
            color: #A69A90;
            font-size: 12px;
        }

        .alert-success {
            background: #EDF3E9;
            color: #637B57;
            border: 1px solid #D8E5D1;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #988D82;
        }

        .logout-btn {
            border: none;
            background: transparent;
            color: #E8DDCA;
            cursor: pointer;
            font-size: 14px;
            padding: 14px 13px;
            width: 100%;
            text-align: left;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">AOUN</div>
    <div class="admin-label">ESPACE ADMINISTRATEUR</div>

    <div class="menu-title">MENU PRINCIPAL</div>

    <a href="{{ route('admin.dashboard') }}" class="menu-item active">
        ◈ Tableau de bord
    </a>

    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        ◈ Associations
    </a>

    <div class="menu-title">COMPTE</div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">
            ↪ Déconnexion
        </button>
    </form>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Tableau de bord</h1>
            <p class="welcome">Bienvenue dans votre espace de gestion AOUN.</p>
        </div>

        <div class="admin-name">
            Administrateur AOUN
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="stats">

        <div class="stat-card">
            <p>Total Associations</p>
            <h2>{{ $totalAssociations }}</h2>
            <span></span>
        </div>

        <div class="stat-card">
            <p>En attente</p>
            <h2>{{ $pendingAssociations }}</h2>
            <span></span>
        </div>

        <div class="stat-card">
            <p>Approuvées</p>
            <h2>{{ $approvedAssociations }}</h2>
            <span></span>
        </div>

        <div class="stat-card">
            <p>Rejetées</p>
            <h2>{{ $rejectedAssociations }}</h2>
            <span></span>
        </div>

    </section>

    <section class="table-card">

        <div class="table-header">
            <div>
                <h2>Gestion des associations</h2>
                <p>Liste des associations inscrites sur AOUN.</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Association</th>
                    <th>Téléphone</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($associations as $association)
                    <tr>
                        <td>{{ $association->name }}</td>

                        <td>{{ $association->phone }}</td>

                        <td>
                            {{ $association->category->name ?? 'Non définie' }}
                        </td>

                        <td>
                            @if($association->status === 'approved')
                                <span class="status approved">Approuvée</span>
                            @elseif($association->status === 'rejected')
                                <span class="status rejected">Rejetée</span>
                            @else
                                <span class="status">En attente</span>
                            @endif
                        </td>

                        <td>
                            @if($association->status === 'pending')
                                <div class="actions">

                                    <form action="{{ route('admin.associations.approve', $association->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment approuver cette association ?');">
                                        @csrf
                                        <button type="submit" class="action-btn approve-btn">
                                            Approuver
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.associations.reject', $association->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment rejeter cette association ?');">
                                        @csrf
                                        <button type="submit" class="action-btn reject-btn">
                                            Rejeter
                                        </button>
                                    </form>

                                </div>
                            @else
                                <span class="no-action">Aucune action</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Aucune association enregistrée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </section>

</main>

</body>
</html>
