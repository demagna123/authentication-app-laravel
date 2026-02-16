@extends('layouts.app')
@section('content')

<style>
    .home-box {
    text-align: center;
    background-color: #ffffff;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    max-width: 600px;
    margin: 2rem auto;
}

.home-title {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.home-text {
    font-size: 1.1rem;
    color: #555;
    margin-bottom: 1rem;
}

.btn {
    display: inline-block;
    background-color: #3498db;
    color: white;
    padding: 0.6rem 1.2rem;
    margin: 0.5rem;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}

.btn:hover {
    background-color: #2980b9;
}

.btn-alt {
    background-color: #103249;
}

.btn-alt:hover {
    background-color: #103249;
}

</style>
    <div class="home-box">
        <h1 class="home-title">Bienvenue sur la page d'accueil</h1>
        <p class="home-text">Ceci est un exemple de système d'authentification Laravel.</p>

        @auth
            <p class="home-text">Connecté en tant que <strong>{{ Auth::user()->name }}</strong>.</p>
            <a href="{{ route('profil') }}" class="btn">Aller au profil</a>
        @else
            <p class="home-text">Veuillez vous connecter ou vous inscrire pour continuer.</p>
            <a href="{{ route('login') }}" class="btn">Connexion</a>
            <a href="{{ route('registration') }}" class="btn btn-alt">Inscription</a>
        @endauth
    </div>
@endsection
