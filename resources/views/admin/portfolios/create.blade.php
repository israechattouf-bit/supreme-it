<form action="{{ route('portfolios.store') }}" method="POST">

    @csrf

    <label>Titre</label><br>
    <input type="text" name="titre" value="{{ old('titre') }}"><br><br>

    <label>Catégorie</label><br>
    <input type="text" name="categorie" value="{{ old('categorie') }}"><br><br>

    <label>Description</label><br>
    <textarea name="description" rows="5">{{ old('description') }}</textarea><br><br>

    <label>Image</label><br>
    <input type="text" name="image" value="{{ old('image') }}"><br><br>

    <button type="submit">
        Enregistrer
    </button>

</form>