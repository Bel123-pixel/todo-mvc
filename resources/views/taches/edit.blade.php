@extends('layouts.app')

@section('contenu')
    <h2>Modifier la tâche</h2>

    <form action="/taches/{{ $tache->id }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Titre :</label><br>
            <input type="text" name="titre" style="width:100%" value="{{ $tache->titre }}">
            @error('titre') <br><span class="error">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Description :</label><br>
            <textarea name="description" style="width:100%" rows="4">{{ $tache->description }}</textarea>
        </p>
        <p>
            <input type="checkbox" name="terminee" value="1" {{ $tache->terminee ? 'checked' : '' }}>
            <label>Terminée</label>
        </p>
        <button class="btn btn-blue">Enregistrer</button>
        <a href="/taches" class="btn btn-red">Annuler</a>
    </form>
@endsection
