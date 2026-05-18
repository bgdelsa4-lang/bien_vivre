@extends('layouts.app')

@section('title', 'Annonces')

@section('content')

<h1>Annonces</h1>

@foreach($annonces as $annonce)
    <div class="card">
        <h2>{{ $annonce['titre'] }}</h2>
        <p>{{ $annonce['description'] }}</p>
        <p><strong>Prix:</strong> {{ number_format($annonce['prix'], 0, ',', ' ') }} FCFA</p>
        <img src="{{ $annonce['image'] }}" alt="{{ $annonce['titre'] }}" style="width:100%; height:auto;">
        <a href="{{ route('annonces.show') }}" class="btn">Voir les détails</a>
    </div>

@endsection
