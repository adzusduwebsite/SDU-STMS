<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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
            ? '<img src="'.e($logoSrc).'" alt="" width="90" height="90" style="width:90px;height:90px;display:block;border:none;">'
            : '';
        $right = $sealSrc !== ''
            ? '<img src="'.e($sealSrc).'" alt="" width="96" height="96" style="width:96px;height:96px;display:block;border:none;">'
            : '';

        $titleHtml = $documentTitle
            ? '<div style="font-family:Arial,sans-serif;text-align:center;font-size:13pt;font-weight:700;color:#111827;margin:8px 0 2px;">'.e($documentTitle).'</div>'
            : '';
        $metaHtml = $meta
            ? '<div style="font-family:Arial,sans-serif;text-align:center;font-size:9pt;color:#555;margin:0 0 10px;">'.e($meta).'</div>'
            : '<div style="height:10px;"></div>';

        return '<table class="stms-letterhead" style="width:100%;border-collapse:collapse;margin-bottom:6px;font-family:Arial,sans-serif;">'
            .'<tr>'
            .'<td style="width:22%;vertical-align:middle;text-align:left;padding:0;">'.$left.'</td>'
            .'<td style="width:56%;vertical-align:middle;text-align:center;padding:4px 10px;">'
            .'<div style="font-size:16pt;font-weight:700;color:#1A237E;line-height:1.15;">'.e(self::UNIVERSITY).'</div>'
            .'<div style="font-size:10pt;color:#333;margin-top:4px;line-height:1.25;">'.e(self::ADDRESS).'</div>'
            .'<div style="font-size:11pt;font-weight:700;color:#222;margin-top:4px;">'.e(self::OFFICE_SUBTITLE).'</div>'
            .'</td>'
            .'<td style="width:22%;vertical-align:middle;text-align:right;padding:0;">'.$right.'</td>'
            .'</tr>'
            .'</table>'.$titleHtml.$metaHtml;
    }

    /**
     * @param  array<int, string|int|float|null>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    public static function buildExcelHtml(string $documentTitle, array $headers, array $rows, string $meta = ''): string
    {
        $letterhead = self::buildLetterheadHtml($documentTitle, $meta);

        $th = implode('', array_map(fn ($cell) => '<th>'.e((string) $cell).'</th>', $headers));
        $trs = implode('', array_map(function ($row) {
            return '<tr>'.implode('', array_map(fn ($cell) => '<td>'.e((string) $cell).'</td>', $row)).'</tr>';
        }, $rows));

        return '<!DOCTYPE html>'
            .'<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">'
            .'<head>'
            .'<meta charset="utf-8">'
            .'<meta http-equiv="Content-Type" content="application/vnd.ms-excel; charset=utf-8">'
            .'<meta name="ExcelCreated" content="SDU-STMS">'
            .'<title>'.e($documentTitle).'</title>'
            .'<style>'
            .'body{font-family:Arial,sans-serif;}'
            .'table.stms-data-grid{border-collapse:collapse;width:100%;margin-top:4px;}'
            .'table.stms-data-grid th,table.stms-data-grid td{border:1px solid #9CA3AF;padding:6px 8px;font-size:10pt;vertical-align:top;text-align:left;}'
            .'table.stms-data-grid th{background:#F4F7FE;color:#1B2559;font-weight:700;}'
            .'</style>'
            .'</head>'
            .'<body>'
            .$letterhead
            .'<table class="stms-data-grid"><thead><tr>'.$th.'</tr></thead><tbody>'.$trs.'</tbody></table>'
            .'</body>'
            .'</html>';
    }

    /**
     * Build a real .xlsx workbook with embedded letterhead images and proper column widths.
     *
     * @param  array<int, string|int|float|null>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    public static function buildSpreadsheet(string $documentTitle, array $headers, array $rows, string $meta = ''): string
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr(trim(preg_replace('/[\\\\\\/\\*\\?\\[\\]:]/', ' ', $documentTitle)), 0, 31) ?: 'Report');

        $colCount = max(1, count($headers));
        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $centerStart = $colCount >= 3 ? 2 : 1;
        $centerEnd = $colCount >= 3 ? $colCount - 1 : $colCount;
        $centerStartCol = Coordinate::stringFromColumnIndex($centerStart);
        $centerEndCol = Coordinate::stringFromColumnIndex($centerEnd);

        foreach ($headers as $index => $header) {
            $maxLength = mb_strlen((string) $header);
            foreach ($rows as $row) {
                foreach (explode("\n", (string) ($row[$index] ?? '')) as $line) {
                    $maxLength = max($maxLength, mb_strlen($line));
                }
            }
            $sheet->getColumnDimensionByColumn($index + 1)
                ->setWidth(min(45, max(($index === 0 || $index === $colCount - 1) ? 14 : 12, $maxLength + 3)));
        }

        $setMerged = function (string $range, string $value, array $font, int $rowHeight) use ($sheet) {
            if (str_contains($range, ':')) {
                $sheet->mergeCells($range);
            }
            $start = explode(':', $range)[0];
            $sheet->setCellValue($start, $value);
            $sheet->getStyle($start)->applyFromArray([
                'font' => $font,
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center', 'wrapText' => true],
            ]);
            $sheet->getRowDimension((int) preg_replace('/[^0-9]/', '', $start))->setRowHeight($rowHeight);
        };

        $centerRange = fn (int $row) => $centerStartCol.$row.':'.$centerEndCol.$row;
        $fullRange = fn (int $row) => 'A'.$row.':'.$lastCol.$row;

        $setMerged($centerRange(1), self::UNIVERSITY, ['name' => 'Arial', 'size' => 16, 'bold' => true, 'color' => ['argb' => 'FF1A237E']], 26);
        $setMerged($centerRange(2), self::ADDRESS, ['name' => 'Arial', 'size' => 10, 'color' => ['argb' => 'FF333333']], 18);
        $setMerged($centerRange(3), self::OFFICE_SUBTITLE, ['name' => 'Arial', 'size' => 11, 'bold' => true, 'color' => ['argb' => 'FF222222']], 22);
        $sheet->getRowDimension(4)->setRowHeight(6);
        $setMerged($fullRange(5), $documentTitle, ['name' => 'Arial', 'size' => 13, 'bold' => true, 'color' => ['argb' => 'FF111827']], 22);
        $setMerged($fullRange(6), $meta, ['name' => 'Arial', 'size' => 9, 'color' => ['argb' => 'FF555555']], 16);
        $sheet->getRowDimension(7)->setRowHeight(6);

        $headerRowNumber = 8;
        $sheet->getRowDimension($headerRowNumber)->setRowHeight(24);
        $headerStyle = [
            'font' => ['name' => 'Arial', 'size' => 10, 'bold' => true, 'color' => ['argb' => 'FF1B2559']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF4F7FE']],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center', 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF9CA3AF']]],
        ];
        foreach ($headers as $index => $header) {
            $coordinate = Coordinate::stringFromColumnIndex($index + 1).$headerRowNumber;
            $sheet->setCellValue($coordinate, (string) $header);
            $sheet->getStyle($coordinate)->applyFromArray($headerStyle);
        }

        $rowNumber = $headerRowNumber + 1;
        foreach ($rows as $row) {
            foreach ($row as $index => $value) {
                $coordinate = Coordinate::stringFromColumnIndex($index + 1).$rowNumber;
                $sheet->setCellValue($coordinate, $value ?? '');
                $sheet->getStyle($coordinate)->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 10, 'color' => ['argb' => 'FF111827']],
                    'alignment' => ['horizontal' => 'left', 'vertical' => 'top', 'wrapText' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF9CA3AF']]],
                ]);
            }
            $rowNumber++;
        }

        $logoPath = public_path('images/Logo.png');
        if (is_file($logoPath)) {
            $drawing = new Drawing;
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(6);
            $drawing->setOffsetY(4);
            $drawing->setWorksheet($sheet);
        }

        $sealPath = public_path('images/Ateneo_de_Zamboanga_University_seal.png');
        if (is_file($sealPath)) {
            $drawing = new Drawing;
            $drawing->setPath($sealPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates($lastCol.'1');
            $drawing->setOffsetX(6);
            $drawing->setOffsetY(4);
            $drawing->setWorksheet($sheet);
        }

        $sheet->freezePane('A'.($headerRowNumber + 1));
        $sheet->getPageSetup()
            ->setOrientation($colCount > 6 ? PageSetup::ORIENTATION_LANDSCAPE : PageSetup::ORIENTATION_PORTRAIT)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setFitToPage(true);

        $writer = new Xlsx($spreadsheet);
        $temp = tempnam(sys_get_temp_dir(), 'stms_xlsx_');
        $writer->save($temp);
        $content = file_get_contents($temp);
        @unlink($temp);
        $spreadsheet->disconnectWorksheets();

        return $content === false ? '' : $content;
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

        return $contents === false ? '' : 'data:'.$mime.';base64,'.base64_encode($contents);
    }
}
