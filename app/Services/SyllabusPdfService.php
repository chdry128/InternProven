<?php

namespace App\Services;

use App\Models\Internship;
use App\Support\BrandAsset;
use Barryvdh\DomPDF\Facade\Pdf;

class SyllabusPdfService
{
    /**
     * Generate an official, branded PDF Syllabus for an internship program.
     */
    public static function generate(Internship $internship): string
    {
        // Ensure tasks relation is loaded and ordered by task_number
        if (!$internship->relationLoaded('tasks')) {
            $internship->load(['tasks' => function ($query) {
                $query->orderBy('task_number', 'asc');
            }]);
        }

        $pdf = Pdf::loadView('syllabus.template', [
            'internship' => $internship,
            'tasks' => $internship->tasks,
            'generatedAt' => now()->format('F j, Y'),
            'logoDataUri' => BrandAsset::markDataUri(),
        ]);

        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Helvetica',
            'dpi' => 150,
        ]);

        return $pdf->output();
    }
}
