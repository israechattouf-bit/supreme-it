<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Service</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:40px;
        }

        h1{
            color:#0d6efd;
        }

        form{
            background:white;
            padding:20px;
            border-radius:8px;
            max-width:600px;
        }

        input,
        textarea{
            width:100%;
            padding:10px;
            margin-bottom:15px;
        }

        button{
            background:#0d6efd;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
        }
    </style>
</head>
<body>

<h1>Modifier un Service</h1>

<form action="{{ route('services.update', $service->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Titre</label>
    <input type="text" name="titre" value="{{ $service->titre }}">

    <label>Description</label>
    <textarea name="description" rows="5">{{ $service->description }}</textarea>

    <label>Icône</label>
    <input type="text" name="icone" value="{{ $service->icone }}">

    <button type="submit">Mettre à jour</button>

</form>

</body>
</html>