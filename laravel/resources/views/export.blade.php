@extends('layouts.app')

@section('title', 'Export - Gestion des Étudiants')

@section('content')
    <h1>Export des données</h1>

    <div class="stats-grid">
        <div class="stat-card stat-total">
            <h3>Total</h3>
            <p class="stat-number">{{ $students->count() }}</p>
        </div>
        @foreach ($stats as $s)
            <div class="stat-card stat-{{ $s->status }}">
                <h3>{{ ucfirst($s->status) }}</h3>
                <p class="stat-number">{{ $s->count }}</p>
            </div>
        @endforeach
    </div>

    <div class="export-actions">
        <h2>Exporter en CSV</h2>
        <form method="GET" action="{{ route('export.csv') }}" class="search-row">
            <select name="status">
                <option value="">Tous les statuts</option>
                @foreach (\App\Models\Student::STATUSES as $st)
                    <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Télécharger CSV</button>
        </form>
    </div>

    <h2>Aperçu des données ({{ $students->count() }} étudiants)</h2>
    <table class="table">
        <thead>
            <tr>
                <th>N° Inscription</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Filière</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->enrollment_number }}</td>
                    <td>{{ $student->last_name }}</td>
                    <td>{{ $student->first_name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->field_of_study ?? '-' }}</td>
                    <td><span class="status status-{{ $student->status }}">{{ $student->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Aucune donnée à exporter.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
