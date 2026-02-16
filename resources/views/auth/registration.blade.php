@extends('layouts.app')

@section('content')

<style>
    .form-container {
    max-width: 500px;
    margin: 2rem auto;
    padding: 2rem;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
}

.form-title {
    text-align: center;
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    color: #2c3e50;
}

.alert {
    background-color: #f8d7da;
    color: #721c24;
    padding: 1rem;
    margin-bottom: 1rem;
    border-left: 4px solid #dc3545;
    border-radius: 6px;
}

.form-box {
    display: flex;
    flex-direction: column;
}

.form-box label {
    font-weight: bold;
    margin-top: 1rem;
    margin-bottom: 0.4rem;
    color: #333;
}

.form-box input {
    padding: 0.6rem;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 1rem;
}

.form-box button {
    margin-top: 1.5rem;
    padding: 0.8rem;
    background-color: #103249;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
}

.form-box button:hover {
    background-color: #103249;
}

</style>
    <div class="form-container">
        <h1 class="form-title">Inscription</h1>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('registration') }}" method="post" class="form-box">
            @csrf

            <label for="name">Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Saisir le nom">

            <label for="email">E-mail</label>
            <input type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Saisir l'e-mail">

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" placeholder="Saisir le mot de passe">

            <label for="password_confirmation">Confirmation</label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirmer le mot de passe">

            <button type="submit">S'inscrire</button>
        </form>
    </div>
@endsection
