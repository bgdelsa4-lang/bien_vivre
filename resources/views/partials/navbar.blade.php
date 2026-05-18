<header class="navbar">

    {{-- Logo --}}
    <h2>
        <a href="{{ route('dashboard') }}" 
           style="color:white; text-decoration:none;">
            Bien_Vivre
        </a>
    </h2>

    {{-- Informations utilisateur --}}
    <div>

        <p>
            Utilisateur :
            {{ session('user_name', 'Utilisateur') }}
        </p>

        <p>
            Rôle :
            {{ session('role', 'Bailleur') }}
        </p>

    </div>

</header>