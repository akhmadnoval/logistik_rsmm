<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvService
{
    /**
     * Stream a UTF-8 BOM CSV template file suitable for Microsoft Excel.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $sampleRows
     */
    public static function streamTemplate(string $filename, array $headers, array $sampleRows = []): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $sampleRows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($sampleRows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Parse an uploaded CSV file with automatic delimiter detection (comma or semicolon).
     *
     * @return array<int, array<string, string>>
     */
    public static function parseFile(string $filePath): array
    {
        $content = file_get_contents($filePath);
        if ($content === false || trim($content) === '') {
            return [];
        }

        // Remove UTF-8 BOM if present
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

        $lines = preg_split("/\r\n|\n|\r/", $content);
        if (! $lines || count($lines) < 2) {
            return [];
        }

        $firstLine = $lines[0];
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $headers = array_map(
            fn ($h) => strtolower(trim((string) $h)),
            str_getcsv($firstLine, $delimiter)
        );

        $rows = [];
        for ($i = 1; $i < count($lines); $i++) {
            $line = trim($lines[$i]);
            if ($line === '') {
                continue;
            }

            $values = str_getcsv($line, $delimiter);
            $assoc = [];
            foreach ($headers as $idx => $key) {
                if ($key !== '') {
                    $assoc[$key] = trim((string) ($values[$idx] ?? ''));
                }
            }

            if (! empty(array_filter($assoc, fn ($v) => $v !== ''))) {
                $rows[] = $assoc;
            }
        }

        return $rows;
    }
}
