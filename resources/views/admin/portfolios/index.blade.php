<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Portfolios</title>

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
    @if(session('success'))

<div style="background:#d4edda;
color:#155724;
padding:15px;
margin-bottom:20px;
border-radius:5px;">

    {{ session('success') }}

</div>

@endif

<h1>Gestion des Portfolios</h1>



<a href="{{ route('portfolios.create') }}" class="btn">
    + Ajouter un Portfolio
</a>

<table>

<tr>
    <th>ID</th>
    <th>Titre</th>
    <th>Catégorie</th>
    <th>Image</th>
    <th>Actions</th>
</tr>
@foreach($portfolios as $portfolio)

<tr>
    <td>{{ $portfolio->id }}</td>
    <td>{{ $portfolio->titre }}</td>
    <td>{{ $portfolio->categorie }}</td>
    <td>{{ $portfolio->image }}</td>

    <td>

        <a href="{{ route('portfolios.edit', $portfolio->id) }}" class="btn">
            Modifier
        </a>

        <form action="{{ route('portfolios.destroy', $portfolio->id) }}"
              method="POST"
              style="display:inline;">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                onclick="return confirm('Voulez-vous vraiment supprimer ce portfolio ?')">
                Supprimer
            </button>

        </form>

    </td>
</tr>

@endforeach

</table>

</body>
</html>