<nav class="navbar">

    {{-- Logo plateforme --}}
    <div class="nav-left">

        <h2>
            reseau_social
        </h2>

    </div>

    {{-- Menu --}}
    <div class="nav-center">

        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('annonces.index') }}">
            Annonces
        </a>

        <a href="{{ route('agences.index') }}">
            Agences
        </a>

        <a href="{{ route('messages.index') }}">
            Messages
        </a>

    </div>

    {{-- Connexion --}}
    <div class="nav-right">

        <a href="#">
            Se connecter
        </a>

        <a href="#">
            S'inscrire
        </a>

    </div>

</nav>