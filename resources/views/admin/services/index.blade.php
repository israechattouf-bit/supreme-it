<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Services</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:40px;
        }

        h1{
            color:#0d6efd;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        table th,
        table td{
            border:1px solid #ddd;
            padding:12px;
            text-align:left;
        }

        table th{
            background:#0d6efd;
            color:white;
        }

        .btn{
            display:inline-block;
            padding:10px 18px;
            background:#0d6efd;
            color:white;
            text-decoration:none;
            border-radius:5px;
            margin-bottom:20px;
        }
    </style>

</head>
<body>

<h1>Gestion des Services</h1>
@if(session('success'))

<div style="background:#d4edda;
color:#155724;
padding:15px;
margin-bottom:20px;
border-radius:5px;">

    {{ session('success') }}

</div>

@endif

<a href="{{ route('services.create') }}" class="btn">+ Ajouter un Service</a>

<table>

    <tr>
    <th>ID</th>
    <th>Titre</th>
    <th>Description</th>
    <th>Actions</th>
</tr>

    @foreach($services as $service)

    <tr>
    <td>{{ $service->id }}</td>
    <td>{{ $service->titre }}</td>
    <td>{{ $service->description }}</td>

   <td>

    <a href="{{ route('services.edit', $service->id) }}" class="btn">
        Modifier
    </a>

    <form action="{{ route('services.destroy', $service->id) }}"
          method="POST"
          style="display:inline;">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            onclick="return confirm('Voulez-vous vraiment supprimer ce service ?')">
            Supprimer
        </button>

    </form>

</td>
</tr>

    @endforeach

</table>

</body>
</html>