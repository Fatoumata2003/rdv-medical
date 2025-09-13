@extends('layouts.app')

@section('content')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background-image: url('{{ asset('images/rendezvous.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }

        .table-overlay {
            background-color: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(6px);
            padding: 40px;
            border-radius: 12px;
            max-width: 1000px;
            width: 100%;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            text-align: center;
            margin-top: 40px;
        }

        h2 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
            color: #34495e;
        }

        th {
            background-color: #3498db;
            color: white;
            font-size: 17px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: bold;
            color: white;
            text-transform: capitalize;
        }

        .badge.attente { background-color: #f39c12; }
        .badge.confirmé { background-color: #2ecc71; }
        .badge.refusé { background-color: #e74c3c; }

        .btn {
            padding: 8px 14px;
            margin: 4px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-edit { background-color: #2980b9; color: white; }
        .btn-delete { background-color: #c0392b; color: white; }
        .btn-valider { background-color: #27ae60; color: white; }
        .btn-refuser { background-color: #d35400; color: white; }

        .top-link {
            text-align: right;
            margin-bottom: 20px;
        }

        .top-link a {
            background-color: #3498db;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .top-link a:hover {
            background-color: #2980b9;
        }

        .no-data {
            font-size: 18px;
            color: #7f8c8d;
            margin-top: 30px;
        }

        footer {
            width: 100%;
            padding: 20px;
            font-size: 14px;
            color: #7f8c8d;
            background-color: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(4px);
            border-top: 1px solid #ccc;
            text-align: center;
            margin-top: 40px;
        }
    </style>

    <div class="page-wrapper">
        <div class="table-overlay">
            <h2>📅 Mes rendez-vous</h2>

            <div class="top-link">
                @if(Auth::user()->role === 'patient')
                    <a href="{{ route('rendezvous.create') }}">➕ Nouveau rendez-vous</a>
                @endif

                <a href="{{ route('rendezvous.pdf') }}">📄 Exporter en PDF</a>
            </div>

            @if($rendezvous->isEmpty())
                <div class="no-data">Aucun rendez-vous pour le moment.</div>
            @else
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
                        <th>Actions</th>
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
                            <td>
                                @if(Auth::user()->role === 'patient')
                                    <a href="{{ route('rendezvous.edit', $rdv->id) }}" class="btn btn-edit">✏️ Modifier</a>
                                    <form method="POST" action="{{ route('rendezvous.destroy', $rdv->id) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer ce rendez-vous ?')">🗑️ Supprimer</button>
                                    </form>
                                @endif

                                @if(Auth::user()->role === 'medecin' && $rdv->statut === 'en_attente')
                                    <form method="POST" action="{{ route('rendezvous.valider', $rdv->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-valider">✅ Valider</button>
                                    </form>
                                    <form method="POST" action="{{ route('rendezvous.refuser', $rdv->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-refuser">❌ Refuser</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
