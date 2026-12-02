<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PdfExportService
{
    /**
     * Render and download tabular data as an A4 PDF via DomPDF.
     */
    public static function download(
        string $filename,
        string $title,
        array $headers,
        array $rows,
        string $orientation = 'portrait'
    ): Response {
        $pdfFilename = str_ends_with($filename, '.pdf') ? $filename : $filename . '.pdf';

        $pdf = Pdf::loadView('admin.exports.table-pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now()->format('d/m/Y H:i') . ' WIB',
        ])->setPaper('a4', $orientation);

        return $pdf->download($pdfFilename);
    }
}

