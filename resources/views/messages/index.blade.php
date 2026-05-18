@extends('layouts.app')

@section('title', 'Messages')

@section('content')

<h1>Messagerie</h1>

<br>

@foreach($messages as $message)

    <div class="card">

        <h3>{{ $message['nom'] }}</h3>

        <p>{{ $message['message'] }}</p>

    </div>

@endforeach

@endsection



