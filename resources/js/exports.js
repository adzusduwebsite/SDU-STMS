(function () {
    const UNIVERSITY = 'Ateneo de Zamboanga University';
    const ADDRESS = 'La Purísima Street, Zamboanga City, Philippines';
    const OFFICE_SUBTITLE = 'Social Development Unit — STMS';
    const LOGO_URL = new URL('/images/Logo.png', window.location.origin).href;
    const SEAL_URL = new URL('/images/Ateneo_de_Zamboanga_University_seal.png', window.location.origin).href;
    const imageCache = {};
    let excelJsPromise = null;

    const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    async function fetchDataUrl(url) {
        if (imageCache[url]) return imageCache[url];

        try {
            const response = await fetch(url);
            if (!response.ok) return url;
            const blob = await response.blob();
            const dataUrl = await new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => resolve(reader.result);
                reader.onerror = reject;
                reader.readAsDataURL(blob);
            });
            imageCache[url] = dataUrl;
            return dataUrl;
        } catch (error) {
            return url;
        }
    }

    function splitDataUrl(dataUrl) {
        const match = /^data:image\/([a-zA-Z0-9+.-]+);base64,(.+)$/.exec(dataUrl || '');
        if (!match) return null;
        const ext = match[1].toLowerCase() === 'jpeg' ? 'jpeg' : match[1].toLowerCase();
        return { extension: ext, base64: match[2] };
    }

    function loadExcelJs() {
        if (window.ExcelJS) return Promise.resolve(window.ExcelJS);
        if (excelJsPromise) return excelJsPromise;

        excelJsPromise = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = '/vendor/exceljs.min.js';
            script.onload = () => resolve(window.ExcelJS);
            script.onerror = () => reject(new Error('Unable to load Excel export library.'));
            document.head.appendChild(script);
        });

        return excelJsPromise;
    }

    function buildLetterheadHtml(logoSrc, sealSrc, documentTitle, meta) {
        const leftImg = logoSrc
            ? `<img src="${escapeHtml(logoSrc)}" alt="" width="90" height="90" style="width:90px;height:90px;display:block;border:none;">`
            : '';
        const rightImg = sealSrc
            ? `<img src="${escapeHtml(sealSrc)}" alt="" width="96" height="96" style="width:96px;height:96px;display:block;border:none;">`
            : '';
        const titleHtml = documentTitle
            ? `<div style="font-family:Arial,sans-serif;text-align:center;font-size:13pt;font-weight:700;color:#111827;margin:8px 0 2px;">${escapeHtml(documentTitle)}</div>`
            : '';
        const metaHtml = meta
            ? `<div style="font-family:Arial,sans-serif;text-align:center;font-size:9pt;color:#555;margin:0 0 10px;">${escapeHtml(meta)}</div>`
            : '<div style="height:10px;"></div>';

        return `<table class="stms-letterhead" style="width:100%;border-collapse:collapse;margin-bottom:6px;font-family:Arial,sans-serif;">
<tr>
<td style="width:22%;vertical-align:middle;text-align:left;padding:0;">${leftImg}</td>
<td style="width:56%;vertical-align:middle;text-align:center;padding:4px 10px;">
<div style="font-size:16pt;font-weight:700;color:#1A237E;line-height:1.15;">${escapeHtml(UNIVERSITY)}</div>
<div style="font-size:10pt;color:#333;margin-top:4px;line-height:1.25;">${escapeHtml(ADDRESS)}</div>
<div style="font-size:11pt;font-weight:700;color:#222;margin-top:4px;">${escapeHtml(OFFICE_SUBTITLE)}</div>
</td>
<td style="width:22%;vertical-align:middle;text-align:right;padding:0;">${rightImg}</td>
</tr>
</table>${titleHtml}${metaHtml}`;
    }

    function buildTableHtml(headers, rows) {
        const th = headers.map((cell) => `<th style="border:1px solid #9CA3AF;padding:6px 8px;font-size:10pt;background:#F4F7FE;color:#1B2559;font-weight:700;text-align:left;">${escapeHtml(cell)}</th>`).join('');
        const trs = rows.map((row) => `<tr>${row.map((cell) => `<td style="border:1px solid #9CA3AF;padding:6px 8px;font-size:10pt;vertical-align:top;text-align:left;">${escapeHtml(cell)}</td>`).join('')}</tr>`).join('');
        return `<table class="stms-data-grid" border="1" cellspacing="0" cellpadding="4" style="border-collapse:collapse;width:100%;margin-top:4px;"><thead><tr>${th}</tr></thead><tbody>${trs}</tbody></table>`;
    }

    function generatedMeta(extra = '') {
        const stamp = new Date().toLocaleString('en-US', {
            month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit',
        });
        return (extra ? extra + ' | ' : '') + 'Generated: ' + stamp;
    }

    async function downloadExcel(filenameBase, documentTitle, headers, rows, meta = '') {
        const ExcelJS = await loadExcelJs();
        const [logoDataUrl, sealDataUrl] = await Promise.all([fetchDataUrl(LOGO_URL), fetchDataUrl(SEAL_URL)]);

        const workbook = new ExcelJS.Workbook();
        workbook.creator = 'SDU-STMS';
        workbook.created = new Date();

        const safeTitle = String(documentTitle || 'Report').replace(/[\\/*?:\[\]]/g, ' ').trim().slice(0, 31) || 'Report';
        const sheet = workbook.addWorksheet(safeTitle);
        const colCount = Math.max(1, headers.length);
        const lastCol = colCount;

        const colWidths = headers.map((header, index) => {
            let maxLength = String(header ?? '').length;
            rows.forEach((row) => {
                String(row[index] ?? '').split('\n').forEach((line) => {
                    maxLength = Math.max(maxLength, line.length);
                });
            });
            return Math.min(45, Math.max(index === 0 || index === lastCol - 1 ? 14 : 12, maxLength + 3));
        });

        colWidths.forEach((width, index) => {
            sheet.getColumn(index + 1).width = width;
        });

        const centerStart = colCount >= 3 ? 2 : 1;
        const centerEnd = colCount >= 3 ? colCount - 1 : colCount;
        const centerRange = (row) => `${String.fromCharCode(64 + centerStart)}${row}:${String.fromCharCode(64 + centerEnd)}${row}`;
        const fullRange = (row) => `A${row}:${String.fromCharCode(64 + colCount)}${row}`;
        const thinBorder = {
            top: { style: 'thin', color: { argb: 'FF9CA3AF' } },
            left: { style: 'thin', color: { argb: 'FF9CA3AF' } },
            bottom: { style: 'thin', color: { argb: 'FF9CA3AF' } },
            right: { style: 'thin', color: { argb: 'FF9CA3AF' } },
        };

        const setMergedValue = (rowNumber, value, style) => {
            if (centerEnd > centerStart) {
                sheet.mergeCells(centerRange(rowNumber));
            }
            const cell = sheet.getCell(`${String.fromCharCode(64 + centerStart)}${rowNumber}`);
            cell.value = value;
            cell.style = style;
        };

        sheet.getRow(1).height = 26;
        setMergedValue(1, UNIVERSITY, {
            font: { name: 'Arial', size: 16, bold: true, color: { argb: 'FF1A237E' } },
            alignment: { horizontal: 'center', vertical: 'middle', wrapText: true },
        });

        sheet.getRow(2).height = 18;
        setMergedValue(2, ADDRESS, {
            font: { name: 'Arial', size: 10, color: { argb: 'FF333333' } },
            alignment: { horizontal: 'center', vertical: 'middle' },
        });

        sheet.getRow(3).height = 22;
        setMergedValue(3, OFFICE_SUBTITLE, {
            font: { name: 'Arial', size: 11, bold: true, color: { argb: 'FF222222' } },
            alignment: { horizontal: 'center', vertical: 'middle' },
        });

        sheet.getRow(4).height = 6;
        sheet.getRow(5).height = 22;
        if (colCount > 1) sheet.mergeCells(fullRange(5));
        const titleCell = sheet.getCell('A5');
        titleCell.value = documentTitle || '';
        titleCell.style = {
            font: { name: 'Arial', size: 13, bold: true, color: { argb: 'FF111827' } },
            alignment: { horizontal: 'center', vertical: 'middle' },
        };

        sheet.getRow(6).height = 16;
        if (colCount > 1) sheet.mergeCells(fullRange(6));
        const metaCell = sheet.getCell('A6');
        metaCell.value = meta || '';
        metaCell.style = {
            font: { name: 'Arial', size: 9, color: { argb: 'FF555555' } },
            alignment: { horizontal: 'center', vertical: 'middle' },
        };

        sheet.getRow(7).height = 6;

        const headerRowNumber = 8;
        const headerRow = sheet.getRow(headerRowNumber);
        headerRow.height = 24;
        headers.forEach((header, index) => {
            const cell = headerRow.getCell(index + 1);
            cell.value = header;
            cell.style = {
                font: { name: 'Arial', size: 10, bold: true, color: { argb: 'FF1B2559' } },
                fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF4F7FE' } },
                alignment: { horizontal: 'left', vertical: 'middle', wrapText: true },
                border: thinBorder,
            };
        });

        rows.forEach((row, rowIndex) => {
            const excelRow = sheet.getRow(headerRowNumber + 1 + rowIndex);
            row.forEach((value, colIndex) => {
                const cell = excelRow.getCell(colIndex + 1);
                cell.value = value ?? '';
                cell.style = {
                    font: { name: 'Arial', size: 10, color: { argb: 'FF111827' } },
                    alignment: { horizontal: 'left', vertical: 'top', wrapText: true },
                    border: thinBorder,
                };
            });
        });

        const logo = splitDataUrl(logoDataUrl);
        if (logo) {
            const imageId = workbook.addImage({ base64: logo.base64, extension: logo.extension });
            sheet.addImage(imageId, {
                tl: { col: 0.12, row: 0.08 },
                ext: { width: 68, height: 68 },
            });
        }

        const seal = splitDataUrl(sealDataUrl);
        if (seal) {
            const imageId = workbook.addImage({ base64: seal.base64, extension: seal.extension });
            sheet.addImage(imageId, {
                tl: { col: lastCol - 1 + 0.12, row: 0.08 },
                ext: { width: 68, height: 68 },
            });
        }

        sheet.views = [{ state: 'frozen', ySplit: headerRowNumber }];
        sheet.pageSetup = {
            orientation: colCount > 6 ? 'landscape' : 'portrait',
            fitToPage: true,
            fitToWidth: 1,
            fitToHeight: 0,
            margins: { left: 0.4, right: 0.4, top: 0.5, bottom: 0.5, header: 0.2, footer: 0.2 },
        };

        const buffer = await workbook.xlsx.writeBuffer();
        const safeBase = String(filenameBase || 'export').replace(/\.(csv|xls|xlsx)$/i, '');
        const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `${safeBase}.xlsx`;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    async function printContent(documentTitle, content, meta = '') {
        const [logo, seal] = await Promise.all([fetchDataUrl(LOGO_URL), fetchDataUrl(SEAL_URL)]);

        let innerHtml = '';
        if (typeof content === 'string') {
            innerHtml = content;
        } else if (content) {
            const clone = content.cloneNode(true);
            clone.querySelectorAll('.no-print, script, [data-modal]').forEach((el) => el.remove());
            innerHtml = clone.outerHTML;
        }

        const styles = [...document.querySelectorAll('link[rel="stylesheet"], style')]
            .map((node) => {
                if (node.tagName === 'LINK') {
                    return `<link rel="stylesheet" href="${escapeHtml(node.href)}">`;
                }
                return node.outerHTML;
            }).join('\n');

        const printWindow = window.open('', '_blank', 'width=1100,height=800');
        if (!printWindow) {
            window.alert('Please allow pop-ups to print.');
            return;
        }

        const html = `<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>${escapeHtml(documentTitle || 'SDU-STMS Report')}</title>
${styles}
<style>
    body { background: #fff !important; color: #111827 !important; margin: 10mm !important; font-family: Arial, Helvetica, sans-serif !important; }
    .stms-letterhead { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    .stms-print-content { width: 100%; }
    .stms-print-content table { width: 100%; border-collapse: collapse; }
    .stms-print-content th, .stms-print-content td { border: 1px solid #9CA3AF !important; padding: 5px 7px !important; text-align: left; vertical-align: top; font-size: 9.5pt; }
    .stms-print-content th { background: #F4F7FE !important; color: #1B2559 !important; font-weight: 700 !important; }
    .no-print { display: none !important; }
    @media print {
        body { margin: 8mm !important; }
        body * { visibility: visible !important; }
        #sidebar, #sidebarOverlay, button[aria-label="Notifications"], .no-print { display: none !important; }
    }
</style>
</head>
<body>
${buildLetterheadHtml(logo, seal, documentTitle, meta)}
<div class="stms-print-content">${innerHtml}</div>
</body>
</html>`;

        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();

        await new Promise((resolve) => {
            const images = [...printWindow.document.images];
            if (images.every((img) => img.complete)) {
                resolve();
                return;
            }
            let remaining = images.length;
            const done = () => {
                remaining -= 1;
                if (remaining <= 0) resolve();
            };
            images.forEach((img) => {
                if (img.complete) return done();
                img.addEventListener('load', done, { once: true });
                img.addEventListener('error', done, { once: true });
            });
            setTimeout(resolve, 1500);
        });

        printWindow.focus();
        printWindow.print();
    }

    function tableToMatrix(table) {
        if (!table) return { headers: [], rows: [] };
        const headerCells = [...table.querySelectorAll('thead th')].filter((cell) => !cell.classList.contains('no-print'));
        const headers = headerCells.map((cell) => cell.innerText.trim());
        const bodyRows = [...table.querySelectorAll('tbody tr')]
            .filter((row) => !row.classList.contains('hidden') && !row.querySelector('[colspan]'))
            .map((row) => [...row.querySelectorAll('td')]
                .filter((cell) => !cell.classList.contains('no-print') && !cell.classList.contains('col-off'))
                .map((cell) => cell.innerText.trim().replace(/\s+/g, ' ')));
        return { headers, rows: bodyRows };
    }

    window.StmsExport = {
        UNIVERSITY,
        ADDRESS,
        OFFICE_SUBTITLE,
        LOGO_URL,
        SEAL_URL,
        buildLetterheadHtml,
        buildTableHtml,
        downloadExcel,
        printContent,
        generatedMeta,
        tableToMatrix,
        fetchDataUrl,
    };
})();
