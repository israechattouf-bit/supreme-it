<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Service</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:40px;
        }

        .container{
            width:600px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        h1{
            color:#0d6efd;
            margin-bottom:20px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            background:#0d6efd;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:5px;
            cursor:pointer;
        }

        a{
            text-decoration:none;
            margin-left:15px;
        }

        .error{
            color:red;
            margin-bottom:15px;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>Ajouter un Service</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('services.store') }}" method="POST">
        @csrf

        <label>Titre</label>
        <input type="text" name="titre">

        <label>Description</label>
        <textarea name="description" rows="5"></textarea>

        <label>Icône</label>
        <input type="text" name="icone" placeholder="Ex: fa-solid fa-code">

        <button type="submit">Enregistrer</button>

        <a href="{{ route('services.index')}}">Annuler</a>

    </form>

</div>

</body>
</html>