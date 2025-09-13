@extends('layouts.app')

@section('content')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background-image: url('{{ asset('images/statistiques.jpg') }}');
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
        }

        .table-overlay {
            background-color: rgba(255, 255, 255, 0.95);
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
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #34495e;
            margin-bottom: 30px;
        }

        .stats-box {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .stat {
            background-color: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            width: 30%;
            min-width: 150px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .stat h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #2c3e50;
        }

        .stat p {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .confirmé { color: #27ae60; }
        .attente { color: #f39c12; }
        .refusé  { color: #e74c3c; }
    </style>

    <div class="page-wrapper">
        <div class="table-overlay">
            <h2>📊 Statistiques des rendez-vous</h2>
            <p>Bienvenue Dr. {{ Auth::user()->name }} 👋</p>

            <div class="stats-box">
                <div class="stat">
                    <h3>Confirmés</h3>
                    <p class="confirmé">{{ $confirmes }}</p>
                </div>
                <div class="stat">
                    <h3>En attente</h3>
                    <p class="attente">{{ $attentes }}</p>
                </div>
                <div class="stat">
                    <h3>Refusés</h3>
                    <p class="refusé">{{ $refuses }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
