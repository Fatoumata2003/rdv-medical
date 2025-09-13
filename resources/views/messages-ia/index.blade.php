@extends('layouts.app')

@section('content')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background-image: url('{{ asset('images/messages-ia.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .table-overlay {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            max-width: 1000px;
            margin: 40px auto;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        p {
            font-size: 18px;
            color: #34495e;
            margin-bottom: 30px;
        }

        .ia-box {
            background-color: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .ia-box h4 {
            margin: 0 0 10px;
            font-size: 18px;
            color: #2c3e50;
        }

        .ia-box p {
            margin: 0;
            color: #7f8c8d;
            font-size: 15px;
        }

        footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #7f8c8d;
            background-color: rgba(255, 255, 255, 0.8);
            border-top: 1px solid #ccc;
        }
    </style>

    <div class="page-wrapper">
        <div class="table-overlay">
            <h2>🤖 Messages IA Médicaux</h2>
            <p>Bienvenue {{ Auth::user()->name }} 👋<br>Voici des réponses intelligentes générées par notre assistant IA pour vous accompagner.</p>

            <div class="ia-box">
                <h4>🧠 Conseil : Gérer les migraines</h4>
                <p>Évitez les lumières fortes, hydratez-vous, et reposez-vous dans un environnement calme. Si les crises sont fréquentes, consultez un neurologue.</p>
            </div>

            <div class="ia-box">
                <h4>💬 Question fréquente : Dois-je consulter pour une toux persistante ?</h4>
                <p>Si la toux dure plus de 10 jours, s’accompagne de fièvre ou de douleurs thoraciques, une consultation est recommandée.</p>
            </div>
        </div>
    </div>
@endsection
