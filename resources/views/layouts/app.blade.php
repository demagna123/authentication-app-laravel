<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'auth')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
        }

        nav {
            background-color: #2c3e50;
            padding: 1rem 2rem;
        }

        nav ul {
            list-style: none;
            display: flex;
            text-align: right;
            gap: 1.5rem;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            color: #ecf0f1;
            text-decoration: none;
            font-weight: bold;
        }

        nav ul li a:hover {
            color: #1abc9c;
        }

        .container {
            max-width: 960px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        
    </style>
</head>
<body>

    <nav>
        <ul>
            @auth
                <li><a href="{{ route('profil') }}">Profil</a></li>
                <li><a href="{{ route('logout') }}">Déconnexion</a></li>
            @else
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('registration') }}">Inscription</a></li>
                <li><a href="{{ route('login') }}">Connexion</a></li>
            @endauth
        </ul>
    </nav>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>
