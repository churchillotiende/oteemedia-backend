<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class TestController extends Controller
{
    public function exportPdf()
    {
        Log::info('Hit pdf');
        $projects = Project::with('donors', 'partners', 'thematicArea')->orderBy('name')->get();
        $pdf = Pdf::loadView('livewire.printables.project_report', [
            'projects' => $projects,
        ]);

        return $pdf->download('projects-report.pdf');
    }
}
