<?php

namespace Source\Support;

use Dompdf\Dompdf;
use Dompdf\Options;


/**
 * INSHOCK | Class Pdf
 *
 * @author Michael Campos <michael@inschok.com.br>
 * @package Source\Support
 */

class Pdf
{

    private $message;
    private $prefix;

    private $pdf;
    private $options;

    public function __construct(string $prefix = "pdf")
    {

        $this->options = new Options();
        $this->options->set('defaultFont', 'Arial');
        $this->options->set("isRemoteEnabled", true);

        $this->prefix = "{$prefix}-";
        $this->pdf = new Dompdf($this->options);
        $this->pdf->setHttpContext(
            stream_context_create([
                'ssl' => [
                    'allow_self_signed' => TRUE,
                    'verify_peer' => FALSE,
                    'verify_peer_name' => FALSE,
                ]
            ])
        );

        $this->pdf->setPaper('A4', 'potrait');
    }

    public function html(string $html): ?Pdf
    {
        if (empty($html)) {
            $this->message = "O html está vazio";
            return null;
        }

        $this->pdf->loadHtml($html);
        return $this;
    }

    public function render(): Pdf
    {
        $this->pdf->render();
        return $this;
    }

    public function stream($key): Pdf
    {
        if (empty($key)) {
            $this->message = "Essa é uma chave inválida";
            return null;
        }

        // Output the generated PDF to Browser
        $this->pdf->stream($this->prefix . $key);
        return $this;
    }

    public function message(): ?string
    {
        return $this->message;
    }
}
