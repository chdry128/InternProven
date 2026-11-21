<?php

namespace App\Services;

use App\Models\Internship;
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
        ]);

        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Helvetica',
            'dpi' => 150,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_left' => 0,
            'margin_right' => 0,
        ]);

        return $pdf->output();
    }
}
