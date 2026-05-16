@extends('layouts.app')

@section('contenu')
    <h2>Nouvelle tâche</h2>

    <form action="/taches" method="POST">
        @csrf
        <p>
            <label>Titre :</label><br>
            <input type="text" name="titre" style="width:100%" value="{{ old('titre') }}">
            @error('titre') <br><span class="error">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Description :</label><br>
            <textarea name="description" style="width:100%" rows="4">{{ old('description') }}</textarea>
        </p>
        <button class="btn btn-blue">Enregistrer</button>
        <a href="/taches" class="btn btn-red">Annuler</a>
    </form>
@endsection
