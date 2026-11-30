<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;

class PdfController extends Controller
{
    public function downloadPdf()
    {
        $filePath = resource_path('Vinnex_Investment_Services_Revised_Corporate_Brochure.pdf');

        if (!file_exists($filePath)) {
            abort(404);
        }

        return Response::download($filePath, 'Vinnex_Investment_Services_Revised_Corporate_Brochure.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
