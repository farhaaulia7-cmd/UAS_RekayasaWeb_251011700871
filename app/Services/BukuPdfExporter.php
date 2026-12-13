<?php

namespace App\Services;

use Illuminate\Support\Collection;

class BukuPdfExporter
{
    private const PAGE_WIDTH = 841.89;
    private const PAGE_HEIGHT = 595.28;
    private const MARGIN_X = 36.0;
    private const TABLE_WIDTH = 769.89;

    /** @var array<int, string> */
    private array $pages = [];

    /**
     * Generate binary PDF content for the given collection of books.
     */
    public function generate(Collection $books, string $printedBy = 'Admin'): string
    {
        $this->pages = [];

        $columns = [
            ['label' => 'No', 'width' => 35.0, 'align' => 'center'],
            ['label' => 'ID Buku', 'width' => 60.0, 'align' => 'center'],
            ['label' => 'Judul Buku', 'width' => 250.0, 'align' => 'left'],
            ['label' => 'Penulis', 'width' => 175.0, 'align' => 'left'],
            ['label' => 'Penerbit', 'width' => 170.0, 'align' => 'left'],
            ['label' => 'Tahun Terbit', 'width' => 79.89, 'align' => 'center'],
        ];

        $stream = $this->renderDocumentHeader($books->count());
        $y = 492.0;
        $stream .= $this->renderTableHeader($columns, $y);
        $y -= 24.0;

        if ($books->isEmpty()) {
            $stream .= $this->renderEmptyRow($y);
            $this->pages[] = $stream;
        } else {
            foreach ($books as $index => $book) {
                $cells = [
                    (string) ($index + 1),
                    'BK-' . str_pad((string) $book->id_buku, 4, '0', STR_PAD_LEFT),
                    (string) $book->judul_buku,
                    (string) $book->penulis,
                    (string) $book->penerbit,
                    (string) $book->tahun_terbit,
                ];

                $wrappedCells = [];
                $maxLines = 1;
                foreach ($columns as $colIdx => $col) {
                    $maxChars = max(4, (int) floor(($col['width'] - 12) / 5.2));
                    $lines = $this->wrapText($cells[$colIdx], $maxChars);
                    $wrappedCells[$colIdx] = $lines;
                    $maxLines = max($maxLines, count($lines));
                }

                $rowHeight = ($maxLines * 13.0) + 10.0;

                if ($y - $rowHeight < 52.0) {
                    $this->pages[] = $stream;
                    $stream = $this->renderContinuationHeader();
                    $y = 532.0;
                    $stream .= $this->renderTableHeader($columns, $y);
                    $y -= 24.0;
                }

                $stream .= $this->renderTableRow($columns, $wrappedCells, $y, $rowHeight, $index % 2 === 1);
                $y -= $rowHeight;
            }

            $this->pages[] = $stream;
        }

        $totalPages = count($this->pages);
        $printedAt = date('d/m/Y H:i');
        foreach ($this->pages as $pageIndex => &$pageStream) {
            $pageStream .= $this->renderFooter($pageIndex + 1, $totalPages, $printedAt, $printedBy);
        }
        unset($pageStream);

        return $this->compilePdf();
    }

    private function renderDocumentHeader(int $totalBooks): string
    {
        $s = '';
        // Top accent bar
        $s .= "0.086 0.396 0.204 rg\n";
        $s .= sprintf("%.2F %.2F %.2F %.2F re f\n", self::MARGIN_X, 558.0, self::TABLE_WIDTH, 4.0);

        // Title
        $s .= "0.086 0.396 0.204 rg\n";
        $s .= $this->text('F2', 15, self::MARGIN_X, 536.0, 'LAPORAN DATA BUKU PERPUSTAKAAN');

        // Subtitle
        $s .= "0.30 0.34 0.32 rg\n";
        $s .= $this->text('F1', 10, self::MARGIN_X, 520.0, 'Pustaka Digital - Sistem Informasi S-1 Universitas Pamulang (NIM: 251011700871)');

        // Summary on right
        $summary = 'Total Koleksi: ' . $totalBooks . ' Buku';
        $s .= "0.10 0.12 0.11 rg\n";
        $s .= $this->text('F2', 10, self::MARGIN_X + self::TABLE_WIDTH - (strlen($summary) * 5.6), 520.0, $summary);

        // Divider
        $s .= "0.80 0.84 0.81 RG 0.7 w\n";
        $s .= sprintf("%.2F %.2F m %.2F %.2F l S\n", self::MARGIN_X, 508.0, self::MARGIN_X + self::TABLE_WIDTH, 508.0);

        return $s;
    }

    private function renderContinuationHeader(): string
    {
        $s = "0.086 0.396 0.204 rg\n";
        $s .= $this->text('F2', 11, self::MARGIN_X, 548.0, 'LAPORAN DATA BUKU PERPUSTAKAAN (Lanjutan)');
        return $s;
    }

    /**
     * @param array<int, array{label: string, width: float, align: string}> $columns
     */
    private function renderTableHeader(array $columns, float $topY): string
    {
        $height = 24.0;
        $s = "0.086 0.396 0.204 rg\n";
        $s .= sprintf("%.2F %.2F %.2F %.2F re f\n", self::MARGIN_X, $topY - $height, self::TABLE_WIDTH, $height);

        $x = self::MARGIN_X;
        $s .= "1 1 1 rg\n";
        foreach ($columns as $col) {
            $textWidth = strlen($col['label']) * 5.4;
            $textX = $col['align'] === 'center'
                ? $x + ($col['width'] - $textWidth) / 2
                : $x + 6.0;
            $s .= $this->text('F2', 9.5, max($x + 3.0, $textX), $topY - 15.5, $col['label']);
            $x += $col['width'];
        }

        return $s;
    }

    /**
     * @param array<int, array{label: string, width: float, align: string}> $columns
     * @param array<int, array<int, string>> $wrappedCells
     */
    private function renderTableRow(array $columns, array $wrappedCells, float $topY, float $height, bool $shaded): string
    {
        $s = '';
        if ($shaded) {
            $s .= "0.955 0.975 0.962 rg\n";
            $s .= sprintf("%.2F %.2F %.2F %.2F re f\n", self::MARGIN_X, $topY - $height, self::TABLE_WIDTH, $height);
        }

        $s .= "0.82 0.85 0.83 RG 0.5 w\n";
        $s .= sprintf("%.2F %.2F %.2F %.2F re S\n", self::MARGIN_X, $topY - $height, self::TABLE_WIDTH, $height);

        $x = self::MARGIN_X;
        $s .= "0.15 0.17 0.16 rg\n";
        foreach ($columns as $colIdx => $col) {
            if ($colIdx > 0) {
                $s .= "0.82 0.85 0.83 RG 0.5 w\n";
                $s .= sprintf("%.2F %.2F m %.2F %.2F l S\n", $x, $topY, $x, $topY - $height);
                $s .= "0.15 0.17 0.16 rg\n";
            }

            $lines = $wrappedCells[$colIdx];
            foreach ($lines as $lineIdx => $line) {
                $lineY = $topY - 14.0 - ($lineIdx * 13.0);
                $approxWidth = strlen($line) * 4.9;
                $textX = $col['align'] === 'center'
                    ? $x + ($col['width'] - $approxWidth) / 2
                    : $x + 6.0;
                $s .= $this->text('F1', 9.0, max($x + 3.0, $textX), $lineY, $line);
            }

            $x += $col['width'];
        }

        return $s;
    }

    private function renderEmptyRow(float $topY): string
    {
        $height = 28.0;
        $s = "0.82 0.85 0.83 RG 0.5 w\n";
        $s .= sprintf("%.2F %.2F %.2F %.2F re S\n", self::MARGIN_X, $topY - $height, self::TABLE_WIDTH, $height);
        $s .= "0.40 0.43 0.41 rg\n";
        $msg = 'Belum ada data buku yang tersimpan.';
        $s .= $this->text('F1', 9.5, self::MARGIN_X + (self::TABLE_WIDTH - strlen($msg) * 5.0) / 2, $topY - 17.5, $msg);

        return $s;
    }

    private function renderFooter(int $page, int $totalPages, string $printedAt, string $printedBy): string
    {
        $s = "0.80 0.84 0.81 RG 0.5 w\n";
        $s .= sprintf("%.2F %.2F m %.2F %.2F l S\n", self::MARGIN_X, 38.0, self::MARGIN_X + self::TABLE_WIDTH, 38.0);

        $s .= "0.40 0.44 0.42 rg\n";
        $left = "Dicetak pada {$printedAt} oleh {$printedBy}";
        $right = "Halaman {$page} dari {$totalPages}";
        $s .= $this->text('F1', 8.5, self::MARGIN_X, 24.0, $left);
        $s .= $this->text('F1', 8.5, self::MARGIN_X + self::TABLE_WIDTH - (strlen($right) * 4.5), 24.0, $right);

        return $s;
    }

    private function text(string $font, float $size, float $x, float $y, string $content): string
    {
        $escaped = $this->escapePdfString($content);
        return sprintf("BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET\n", $font, $size, $x, $y, $escaped);
    }

    /**
     * @return array<int, string>
     */
    private function wrapText(string $text, int $maxChars): array
    {
        $normalized = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if ($normalized === '') {
            return ['-'];
        }

        $wrapped = wordwrap($normalized, $maxChars, "\n", true);
        return explode("\n", $wrapped);
    }

    private function escapePdfString(string $text): string
    {
        if (function_exists('mb_convert_encoding')) {
            $converted = @mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
            if (is_string($converted)) {
                $text = $converted;
            }
        }

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private function compilePdf(): string
    {
        $objects = [];
        $pageObjectIds = [];

        // 1: Catalog, 2: Pages, 3: Font F1 (Helvetica), 4: Font F2 (Helvetica-Bold)
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";

        $nextId = 5;
        foreach ($this->pages as $pageStream) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageObjectIds[] = $pageId;

            $objects[$contentId] = "<< /Length " . strlen($pageStream) . " >>\nstream\n" . $pageStream . "endstream";
            $objects[$pageId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>",
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
                $contentId
            );
        }

        $kids = implode(' ', array_map(fn (int $id): string => $id . ' 0 R', $pageObjectIds));
        $objects[2] = sprintf("<< /Type /Pages /Kids [%s] /Count %d >>", $kids, count($pageObjectIds));
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjects}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $totalObjects; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjects} /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
