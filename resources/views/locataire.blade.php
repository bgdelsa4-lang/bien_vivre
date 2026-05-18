@extends('layouts.app')

@section('title', 'Locataire')

@section('content')

<h1>Espace Locataire</h1>

<br>

{{-- Biens achetés --}}
<div class="card">

    <h2>Biens achetés</h2>

    @foreach($biensAchetes as $bien)

        <p>
            <strong>{{ $bien['nom'] }}</strong>
        </p>

        <p>
            Prix : {{ $bien['prix'] }} FCFA
        </p>

        <hr>

    @endforeach

</div>

<br>

{{-- Biens likés --}}
<div class="card">

    <h2>Biens aimés</h2>

    @foreach($biensLikes as $bien)

        <p>
            <strong>{{ $bien['nom'] }}</strong>
        </p>

        <p>
            Prix : {{ $bien['prix'] }} FCFA
        </p>

        <hr>

    @endforeach

</div>

@endsection