<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Messages</title>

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

        .btn-delete{
            background:red;
            color:white;
            border:none;
            padding:8px 12px;
            cursor:pointer;
            border-radius:5px;
        }
    </style>

</head>
<body>

<h1>Gestion des Messages</h1>

<table>

<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Sujet</th>
    <th>Message</th>
    <th>Action</th>
</tr>

@foreach($messages as $message)

<tr>
    <td>{{ $message->id }}</td>
    <td>{{ $message->nom }}</td>
    <td>{{ $message->email }}</td>
    <td>{{ $message->telephone }}</td>
    <td>{{ $message->sujet }}</td>
    <td>{{ $message->message }}</td>

    <td>
        <form action="{{ route('messages.destroy', $message->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="btn-delete"
                onclick="return confirm('Supprimer ce message ?')">
                Supprimer
            </button>

        </form>
    </td>

</tr>

@endforeach

</table>

</body>
</html>