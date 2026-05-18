@extends('app')

@section('title', 'S\'inscrire')

@section('content')
<div style="max-width:420px; margin:40px auto; background:white; 
            padding:30px; border-radius:12px; 
            box-shadow:0 4px 16px rgba(0,0,0,0.1);">

    <h2 style="text-align:center; color:#1a1a2e; margin-bottom:25px;">
        Créer un compte
    </h2>

    <form method="POST" action="/register">
        @csrf

        <label style="font-size:13px; color:#555;">Nom complet</label>
        <input type="text" name="nom" required
            style="width:100%; padding:10px; margin:6px 0 15px; 
                   border:1px solid #ddd; border-radius:8px; font-size:14px;">

        <label style="font-size:13px; color:#555;">Email</label>
        <input type="email" name="email" required
            style="width:100%; padding:10px; margin:6px 0 15px; 
                   border:1px solid #ddd; border-radius:8px; font-size:14px;">

        <label style="font-size:13px; color:#555;">Téléphone</label>
        <input type="tel" name="telephone"
            style="width:100%; padding:10px; margin:6px 0 15px; 
                   border:1px solid #ddd; border-radius:8px; font-size:14px;">

        <label style="font-size:13px; color:#555;">Mot de passe</label>
        <input type="password" name="password" required
            style="width:100%; padding:10px; margin:6px 0 15px; 
                   border:1px solid #ddd; border-radius:8px; font-size:14px;">

        <label style="font-size:13px; color:#555;">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" required
            style="width:100%; padding:10px; margin:6px 0 20px; 
                   border:1px solid #ddd; border-radius:8px; font-size:14px;">

        <button type="submit"
            style="width:100%; padding:12px; background:#1a1a2e; 
                   color:#e2b96f; border:none; border-radius:8px; 
                   font-size:15px; font-weight:bold; cursor:pointer;">
            S'inscrire
        </button>
    </form>

    <p style="text-align:center; margin-top:15px; font-size:13px; color:#555;">
        Déjà inscrit ? 
        <a href="/login" style="color:#1a1a2e; font-weight:bold;">
            Se connecter
        </a>
    </p>
</div>
@endsection