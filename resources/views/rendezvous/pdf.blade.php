<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes rendez-vous</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #2c3e50;
            margin: 0;
            padding: 20px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        header p {
            font-size: 14px;
            color: #7f8c8d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: white;
            text-transform: capitalize;
            font-size: 12px;
        }

        .badge.attente { background-color: #f39c12; }
        .badge.confirmé { background-color: #2ecc71; }
        .badge.refusé { background-color: #e74c3c; }

        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>

<header>
    <h1>📄 Mes rendez-vous</h1>
    <p>Exporté le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</p>
</header>

<table>
    <thead>
    <tr>
        <th>Motif</th>
        <th>Date</th>
        <th>
            @if(Auth::user()->role === 'medecin')
                Patient
            @else
                Médecin
            @endif
        </th>
        <th>Statut</th>
    </tr>
    </thead>
    <tbody>
    @foreach($rendezvous as $rdv)
        <tr>
            <td>{{ $rdv->motif }}</td>
            <td>{{ \Carbon\Carbon::parse($rdv->date_heure)->format('d/m/Y H:i') }}</td>
            <td>
                @if(Auth::user()->role === 'medecin')
                    {{ $rdv->patient->name ?? 'Patient inconnu' }}
                @else
                    Dr. {{ $rdv->medecin->name ?? 'Médecin inconnu' }}
                @endif
            </td>
            <td>
                    <span class="badge {{ $rdv->statut }}">
                        {{ $rdv->statut }}
                    </span>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<footer>
    © {{ date('Y') }} {{ Auth::user()->name }} — Plateforme de rendez-vous médical
</footer>

</body>
</html>
