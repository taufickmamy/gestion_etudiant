@extends('layouts.app')

@section('title', 'Étudiants - Gestion des Étudiants')

@section('content')
    <div class="header-actions">
        <h1>Liste des Étudiants</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Ajouter un étudiant</a>
    </div>

    <form method="GET" action="{{ route('students.index') }}" class="search-form">
        <div class="search-row">
            <input type="text" name="search" placeholder="Rechercher par nom, email, n° inscription..." value="{{ $search }}">
            <select name="status">
                <option value="">Tous les statuts</option>
                @foreach (\App\Models\Student::STATUSES as $s)
                    <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>N° Inscription</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Filière</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->enrollment_number }}</td>
                    <td>{{ $student->last_name }}</td>
                    <td>{{ $student->first_name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone ?? '-' }}</td>
                    <td>{{ $student->field_of_study ?? '-' }}</td>
                    <td><span class="status status-{{ $student->status }}">{{ $student->status }}</span></td>
                    <td class="actions">
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form method="POST" action="{{ route('students.destroy', $student) }}"
                              onsubmit="return confirm('Supprimer cet étudiant ?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Aucun étudiant trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($students->hasPages())
        <div class="pagination">
            @if ($students->onFirstPage())
                <span class="btn btn-sm btn-secondary">&laquo; Précédent</span>
            @else
                <a href="{{ $students->previousPageUrl() }}" class="btn btn-sm">&laquo; Précédent</a>
            @endif

            <span class="page-info">Page {{ $students->currentPage() }} sur {{ $students->lastPage() }}</span>

            @if ($students->hasMorePages())
                <a href="{{ $students->nextPageUrl() }}" class="btn btn-sm">Suivant &raquo;</a>
            @else
                <span class="btn btn-sm btn-secondary">Suivant &raquo;</span>
            @endif
        </div>
    @endif
@endsection
