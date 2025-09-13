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

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #1e8449;
        }
    </style>

    <div class="form-container">
        <h2>Modifier le rendez-vous</h2>

        <form method="POST" action="{{ route('rendezvous.update', $rendezvous->id) }}">
            @csrf
            @method('PUT')

            <label for="date">Date</label>
            <input type="date" name="date" id="date" value="{{ \Carbon\Carbon::parse($rendezvous->date_heure)->format('Y-m-d') }}" required>

            <label for="heure">Heure</label>
            <input type="time" name="heure" id="heure" value="{{ \Carbon\Carbon::parse($rendezvous->date_heure)->format('H:i') }}" required>

            <label for="motif">Motif</label>
            <input type="text" name="motif" id="motif" value="{{ $rendezvous->motif }}" required>

            <button type="submit">Mettre à jour</button>
        </form>
    </div>
@endsection
