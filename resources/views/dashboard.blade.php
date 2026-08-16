<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:0;
        }

        .header{
            background:#0d6efd;
            color:white;
            padding:20px;
            text-align:center;
        }

        .container{
            width:90%;
            margin:auto;
            margin-top:40px;
        }

        .cards{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
        }

        .card{
            flex:1;
            min-width:220px;
            background:white;
            border-radius:10px;
            padding:25px;
            text-align:center;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        h2{
            margin-bottom:10px;
        }

        .logout{
            margin-top:40px;
            text-align:center;
        }

        button{
            background:red;
            color:white;
            border:none;
            padding:10px 20px;
            border-radius:5px;
            cursor:pointer;
        }
    </style>

</head>

<body>

<div class="header">
    <h1>Dashboard Admin Supreme IT</h1>
</div>

<div class="container">

    <div class="cards">

        <div class="card">
            <h2>Services</h2>
            <h1>{{ $services }}</h1>
        </div>

        <div class="card">
            <h2>Portfolio</h2>
            <h1>{{ $portfolios }}</h1>
        </div>

        <div class="card">
            <h2>Messages</h2>
            <h1>{{ $messages }}</h1>
        </div>

    </div>

    <div style="margin-top:40px; text-align:center;">

        <a href="{{ route('services.index') }}"
           style="display:inline-block;background:#0d6efd;color:white;padding:12px 20px;
           text-decoration:none;border-radius:5px;margin:10px;">
            Gérer les Services
        </a>

        <a href="{{ route('portfolios.index') }}"
           style="display:inline-block;background:#198754;color:white;padding:12px 20px;
           text-decoration:none;border-radius:5px;margin:10px;">
            Gérer les Portfolios
        </a>

        <a href="{{ route('messages.index') }}"
           style="display:inline-block;background:#ffc107;color:black;padding:12px 20px;
           text-decoration:none;border-radius:5px;margin:10px;">
            Gérer les Messages
        </a>

    </div>

    <div class="logout">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Déconnexion</button>
        </form>

    </div>

</div>

</body>
</html>