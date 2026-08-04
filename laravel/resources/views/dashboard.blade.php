@extends('layouts.app')

@section('title', 'Tableau de bord - Gestion des Étudiants')

@section('content')
    <h1>Tableau de bord</h1>

    <div class="stats-grid">
        <div class="stat-card stat-total">
            <h3>Total Étudiants</h3>
            <p class="stat-number">{{ $totalStudents }}</p>
        </div>
        <div class="stat-card stat-active">
            <h3>Actifs</h3>
            <p class="stat-number">{{ $activeStudents }}</p>
        </div>
        <div class="stat-card stat-graduated">
            <h3>Diplômés</h3>
            <p class="stat-number">{{ $graduatedStudents }}</p>
        </div>
    </div>

    <div class="recent-section">
        <h2>Derniers étudiants inscrits</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>N° Inscription</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentStudents as $student)
                    <tr>
                        <td>{{ $student->enrollment_number }}</td>
                        <td>{{ $student->last_name }}</td>
                        <td>{{ $student->first_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td><span class="status status-{{ $student->status }}">{{ $student->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Aucun étudiant inscrit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
