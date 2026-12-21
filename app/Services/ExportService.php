<?php

namespace App\Services;

class ExportService
{
    public const UNIVERSITY = 'Ateneo de Zamboanga University';
    public const ADDRESS = 'La Purísima Street, Zamboanga City, Philippines';
    public const OFFICE_SUBTITLE = 'Social Development Unit — STMS';

    public static function logoDataUri(): string
    {
        return self::fileDataUri(public_path('images/Logo.png'), 'image/png');
    }

    public static function sealDataUri(): string
    {
        return self::fileDataUri(public_path('images/Ateneo_de_Zamboanga_University_seal.png'), 'image/png');
    }

    public static function buildLetterheadHtml(?string $documentTitle = null, ?string $meta = null, ?string $logo = null, ?string $seal = null): string
    {
        $logoSrc = $logo ?? self::logoDataUri();
        $sealSrc = $seal ?? self::sealDataUri();

        $left = $logoSrc !== ''
            ? '<img src="' . e($logoSrc) . '" alt="" width="90" height="90" style="width:90px;height:90px;display:block;border:none;">'
            : '';
        $right = $sealSrc !== ''
            ? '<img src="' . e($sealSrc) . '" alt="" width="96" height="96" style="width:96px;height:96px;display:block;border:none;">'
            : '';

        $titleHtml = $documentTitle
            ? '<div style="font-family:Arial,sans-serif;text-align:center;font-size:13pt;font-weight:700;color:#111827;margin:8px 0 2px;">' . e($documentTitle) . '</div>'
            : '';
        $metaHtml = $meta
            ? '<div style="font-family:Arial,sans-serif;text-align:center;font-size:9pt;color:#555;margin:0 0 10px;">' . e($meta) . '</div>'
            : '<div style="height:10px;"></div>';

        return '<table class="stms-letterhead" style="width:100%;border-collapse:collapse;margin-bottom:6px;font-family:Arial,sans-serif;">'
            . '<tr>'
            . '<td style="width:22%;vertical-align:middle;text-align:left;padding:0;">' . $left . '</td>'
            . '<td style="width:56%;vertical-align:middle;text-align:center;padding:4px 10px;">'
            . '<div style="font-size:16pt;font-weight:700;color:#1A237E;line-height:1.15;">' . e(self::UNIVERSITY) . '</div>'
            . '<div style="font-size:10pt;color:#333;margin-top:4px;line-height:1.25;">' . e(self::ADDRESS) . '</div>'
            . '<div style="font-size:11pt;font-weight:700;color:#222;margin-top:4px;">' . e(self::OFFICE_SUBTITLE) . '</div>'
            . '</td>'
            . '<td style="width:22%;vertical-align:middle;text-align:right;padding:0;">' . $right . '</td>'
            . '</tr>'
            . '</table>' . $titleHtml . $metaHtml;
    }

    /**
     * @param  array<int, string|int|float|null>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    public static function buildExcelHtml(string $documentTitle, array $headers, array $rows, string $meta = ''): string
    {
        $letterhead = self::buildLetterheadHtml($documentTitle, $meta);

        $th = implode('', array_map(fn ($cell) => '<th>' . e((string) $cell) . '</th>', $headers));
        $trs = implode('', array_map(function ($row) {
            return '<tr>' . implode('', array_map(fn ($cell) => '<td>' . e((string) $cell) . '</td>', $row)) . '</tr>';
        }, $rows));

        return '<!DOCTYPE html>'
            . '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">'
            . '<head>'
            . '<meta charset="utf-8">'
            . '<meta http-equiv="Content-Type" content="application/vnd.ms-excel; charset=utf-8">'
            . '<meta name="ExcelCreated" content="SDU-STMS">'
            . '<title>' . e($documentTitle) . '</title>'
            . '<style>'
            . 'body{font-family:Arial,sans-serif;}'
            . 'table.stms-data-grid{border-collapse:collapse;width:100%;margin-top:4px;}'
            . 'table.stms-data-grid th,table.stms-data-grid td{border:1px solid #9CA3AF;padding:6px 8px;font-size:10pt;vertical-align:top;text-align:left;}'
            . 'table.stms-data-grid th{background:#F4F7FE;color:#1B2559;font-weight:700;}'
            . '</style>'
            . '</head>'
            . '<body>'
            . $letterhead
            . '<table class="stms-data-grid"><thead><tr>' . $th . '</tr></thead><tbody>' . $trs . '</tbody></table>'
            . '</body>'
            . '</html>';
    }

    /**
     * @return array<int, array<int, string>>
     */
    public static function csvPreamble(string $documentTitle, string $meta = ''): array
    {
        $rows = [
            [self::UNIVERSITY],
            [self::ADDRESS],
            [self::OFFICE_SUBTITLE],
            [$documentTitle],
        ];

        if ($meta !== '') {
            $rows[] = [$meta];
        }

        $rows[] = [];

        return $rows;
    }

    private static function fileDataUri(string $path, string $mime): string
    {
        if (! is_file($path)) {
            return '';
        }

        $contents = file_get_contents($path);

        return $contents === false ? '' : 'data:' . $mime . ';base64,' . base64_encode($contents);
    }
}
