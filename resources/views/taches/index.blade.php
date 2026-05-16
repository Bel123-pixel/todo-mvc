@extends('layouts.app')

@section('contenu')
    @if(session('message'))
        <p class="success">{{ session('message') }}</p>
    @endif

    <a href="/taches/create" class="btn btn-blue">+ Nouvelle tâche</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($taches as $tache)
            <tr>
                <td>{{ $tache->titre }}</td>
                <td>{{ $tache->description }}</td>
                <td>{{ $tache->terminee ? 'Terminée' : 'En cours' }}</td>
                <td style="white-space: nowrap;">
                    <div style="display: flex; gap: 8px;">
                        <a href="/taches/{{ $tache->id }}/edit" class="btn btn-blue">Modifier</a>
                        <form action="/taches/{{ $tache->id }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-red" onclick="return confirm('Supprimer cette tâche ?')">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
