@extends('layouts.app')

@section('content')

<style>
    .profile-container {
    max-width: 600px;
    margin: 2rem auto;
    background-color: #ffffff;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    text-align: center;
}

.profile-title {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.welcome-message {
    font-size: 1.3rem;
    color: #555;
}

.welcome-message span {
    font-weight: bold;
    color: #3498db;
}

</style>
    <div class="profile-container">
        <h1 class="profile-title">Mon Profil</h1>
        <h3 class="welcome-message">Bienvenue, <span>{{ Auth::user()->name }}</span> 👋</h3>
    </div>
@endsection
