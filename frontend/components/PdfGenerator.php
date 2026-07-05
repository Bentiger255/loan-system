<?php

namespace frontend\components;

require_once __DIR__ . '/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;

class PdfGenerator
{
    public static function generate($html, $filename = 'document.pdf')
    {
        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        $dompdf->stream($filename, [
            'Attachment' => true
        ]);

        exit;
    }
}