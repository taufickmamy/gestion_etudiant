@extends('layouts.app')

@section('title', 'Ajouter un étudiant - Gestion des Étudiants')

@section('content')
    <h1>Ajouter un étudiant</h1>

    <form method="POST" action="{{ route('students.store') }}" class="form">
        @csrf
        @include('students._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
@endsection
