<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function cetak()
    {
        $pdf = Pdf::loadView('pdf.contoh');

        return $pdf->download('contoh.pdf');
    }
}
