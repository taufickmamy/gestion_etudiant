@extends('layouts.app')

@section('title', 'Modifier un étudiant - Gestion des Étudiants')

@section('content')
    <h1>Modifier un étudiant</h1>

    <form method="POST" action="{{ route('students.update', $student) }}" class="form">
        @csrf
        @method('PUT')
        @include('students._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
@endsection
