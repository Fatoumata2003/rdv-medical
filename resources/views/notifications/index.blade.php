@extends('layouts.app')

@section('content')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            background-image: url('{{ asset('images/notifications.jpg') }}');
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
            margin-bottom: 30px;
        }

        .notif {
            display: flex;
            align-items: center;
            background-color: #ecf0f1;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .notif-icon {
            font-size: 24px;
            margin-right: 15px;
            color: #3498db;
        }

        .notif-content {
            text-align: left;
        }

        .notif-content h4 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }

        .notif-content p {
            margin: 5px 0 0;
            color: #7f8c8d;
            font-size: 15px;
        }
    </style>

    <div class="page-wrapper">
        <div class="table-overlay">
            <h2>🔔 Notifications</h2>

            <div class="notif">
                <div class="notif-icon">📅</div>
                <div class="notif-content">
                    <h4>Rendez-vous confirmé</h4>
                    <p>Votre rendez-vous du 10/09/2025 à 11h00 avec Dr. Adji Gueye a été validé.</p>
                </div>
            </div>

            <div class="notif">
                <div class="notif-icon">❌</div>
                <div class="notif-content">
                    <h4>Rendez-vous refusé</h4>
                    <p>Votre demande du 08/09/2025 a été refusée par Dr. Ndiaye.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
