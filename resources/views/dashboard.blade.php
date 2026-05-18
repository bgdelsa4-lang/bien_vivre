@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Bienvenue --}}
    <div class="card">
        <h2>👋 Bonjour, {{ auth()->user()->name }} !</h2>
        <p>Bienvenue sur <strong>Bien_Vivre</strong>. Voici un résumé de votre activité.</p>
    </div>

    {{-- Statistiques --}}
    <div class="row">

        <div class="card">
            <h3>🏠 Annonces bailleurs</h3>
            <p style="font-size:32px; font-weight:bold; color:#8b5e3c;">12</p>
            <a href="{{ route('annonces.index') }}" class="btn">Voir tout</a>
        </div>

        <div class="card">
            <h3>🏢 Annonces agences</h3>
            <p style="font-size:32px; font-weight:bold; color:#8b5e3c;">8</p>
            <a href="{{ route('agences.index') }}" class="btn">Voir tout</a>
        </div>

        <div class="card">
            <h3>💬 Messages</h3>
            <p style="font-size:32px; font-weight:bold; color:#8b5e3c;">3</p>
            <a href="{{ route('messages.index') }}" class="btn">Voir tout</a>
        </div>

    </div>

    {{-- Publications récentes --}}
    <div class="card">
        <h3>📋 Publications récentes</h3>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f3e8dc; color:#8b5e3c;">
                    <th style="padding:10px; text-align:left;">Titre</th>
                    <th style="padding:10px; text-align: