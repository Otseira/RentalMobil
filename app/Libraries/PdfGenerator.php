<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfGenerator
{
    protected Dompdf $dompdf;

    public function __construct()
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $this->dompdf = new Dompdf($options);
    }

    /**
     * Generate PDF dari HTML
     */
    public function generate(string $html, string $filename = 'document.pdf', string $paper = 'A4', string $orientation = 'portrait'): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper($paper, $orientation);
        $this->dompdf->render();

        $output = $this->dompdf->output();

        return service('response')
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "inline; filename=\"{$filename}\"")
            ->setBody($output);
    }

    /**
     * Download PDF (force download)
     */
    public function download(string $html, string $filename = 'document.pdf'): \CodeIgniter\HTTP\ResponseInterface
    {
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();

        $output = $this->dompdf->output();

        return service('response')
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->setBody($output);
    }
}
