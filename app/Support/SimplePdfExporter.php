<?php

namespace App\Support;

class SimplePdfExporter
{
    /**
     * Hasilkan dokumen PDF 1.4 sederhana yang valid berisi judul dan baris teks terformat.
     *
     * @param  array<int, string>  $lines
     */
    public static function generate(string $title, array $lines): string
    {
        $allLines = array_merge([$title, str_repeat('-', 78)], $lines);
        $pages = array_chunk($allLines, 42);

        $objects = [];
        $pageObjectIds = [];
        $nextId = 4; // 1: Catalog, 2: Pages, 3: Font

        foreach ($pages as $pageLines) {
            $stream = "BT\n/F1 10 Tf\n40 780 Td\n15 TL\n";
            foreach ($pageLines as $idx => $line) {
                $escaped = self::escapePdfText($line);
                if ($idx === 0) {
                    $stream .= "({$escaped}) Tj\n";
                } else {
                    $stream .= "T* ({$escaped}) Tj\n";
                }
            }
            $stream .= "ET";

            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjectIds[] = $pageId;

            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
        }

        $kids = implode(' ', array_map(fn (int $id) => "{$id} 0 R", $pageObjectIds));
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = "<< /Type /Pages /Kids [{$kids}] /Count ".count($pageObjectIds).' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>';

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjects}\n0000000000 65535 f \n";

        for ($i = 1; $i < $totalObjects; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjects} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private static function escapePdfText(string $text): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }
}
