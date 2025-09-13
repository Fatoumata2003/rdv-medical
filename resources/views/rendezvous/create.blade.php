@extends('layouts.app')

@section('content')
    <style>
        .form-container {
            max-width: 600px;
            margin: auto;
            background-color: #fdfdfd;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }
    </style>

    <div class="form-container">
        <h2>Prendre un rendez-vous</h2>

        <form method="POST" action="{{ route('rendezvous.store') }}">
            @csrf

            <label for="date">Date</label>
            <input type="date" name="date" id="date" required>

            <label for="heure">Heure</label>
            <input type="time" name="heure" id="heure" required>

            <label for="medecin_id">Médecin</label>
            <select name="medecin_id" id="medecin_id" required>
                <option value="">-- Choisir un médecin --</option>
                @foreach($medecins as $medecin)
                    <option value="{{ $medecin->id }}">Dr. {{ $medecin->name }}</option>
                @endforeach
            </select>

            <label for="motif">Motif</label>
            <input type="text" name="motif" id="motif" placeholder="Motif du rendez-vous" required>

            <button type="submit">Valider</button>
        </form>
    </div>
@endsection
