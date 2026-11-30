<?php

class libreriaPDF
{
    public static function instanciar(): self
    {
        return new self();
    }

    public function renderizarTablaHTML(array $lista, array $columnas, string $titulo): string
    {
        $lineas = [];
        $lineas[] = 'CARTOLIMP - ' . $titulo;
        $lineas[] = str_repeat('=', 60);
        $lineas[] = implode(' | ', $columnas);
        $lineas[] = str_repeat('-', 60);
        foreach ($lista as $fila) {
            if (is_array($fila)) {
                $lineas[] = implode(' | ', array_map('strval', $fila));
            } else {
                $lineas[] = (string)$fila;
            }
        }
        $lineas[] = str_repeat('=', 60);
        return implode("\n", $lineas);
    }

    public function generarYDescargarPDF(string $html): void
    {
        $textoPlano = strip_tags(str_replace(['<br>', '<br/>', '</p>', '</tr>', '</h1>', '</h2>'], "\n", $html));
        $lineas = array_values(array_filter(array_map('trim', explode("\n", $textoPlano)), static fn(string $l): bool => $l !== ''));

        $stream = "BT\n/F1 10 Tf\n50 780 Td\n14 TL\n";
        foreach ($lineas as $linea) {
            $ascii = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $linea);
            if ($ascii === false) {
                $ascii = preg_replace('/[^\x20-\x7E]/', '', $linea) ?? '';
            }
            $esc = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
            $stream .= '(' . $esc . ") Tj T*\n";
        }
        $stream .= "ET";

        $objetos = [];
        $objetos[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objetos[2] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objetos[3] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n";
        $objetos[4] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>\nendobj\n";
        $objetos[5] = "5 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objetos as $i => $obj) {
            $offsets[$i] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objetos) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objetos as $i => $_) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objetos) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefPos . "\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="comprobante_cartolimp.pdf"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
    }
}
