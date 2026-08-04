<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ExportController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status');

        $query = Student::query();
        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $students = $query->orderBy('last_name')->orderBy('first_name')->get();
        $stats = Student::selectRaw('status, COUNT(*) as count')->groupBy('status')->get();

        return view('export', compact('students', 'stats', 'statusFilter'));
    }

    public function csv(Request $request): StreamedResponse
    {
        $statusFilter = (string) $request->query('status');

        $query = Student::query();
        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $students = $query->orderBy('last_name')->orderBy('first_name')->get();

        return response()->streamDownload(function () use ($students) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, [
                'N° Inscription', 'Nom', 'Prénom', 'Email', 'Téléphone',
                'Date de Naissance', 'Genre', 'Adresse', 'Filière', "Date d'inscription", 'Statut',
            ]);

            foreach ($students as $student) {
                fputcsv($output, [
                    $student->enrollment_number,
                    $student->last_name,
                    $student->first_name,
                    $student->email,
                    $student->phone,
                    $student->date_of_birth?->format('Y-m-d'),
                    $student->gender,
                    $student->address,
                    $student->field_of_study,
                    $student->enrollment_date?->format('Y-m-d'),
                    $student->status,
                ]);
            }

            fclose($output);
        }, 'etudiants_' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}
