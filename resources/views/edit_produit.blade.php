<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Modifier le produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container pt-4">
        <h1 class="title">Modifier le produit</h1>

        <form method="POST" action="{{ route('produits.update', $produit->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="nom" class="form-label">Nom du produit</label>
                <input type="text" class="form-control" id="nom" name="nom" value="{{ $produit->nom }}">
            </div>

            <div class="form-group mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input type="number" step="0.01" class="form-control" id="prix" name="prix" value="{{ $produit->prix }}">
            </div>

            <div class="form-group mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ $produit->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Modifier le produit</button>
        </form>
    </div>
</body>
</html>
