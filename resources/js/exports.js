(function () {
    const UNIVERSITY = 'Ateneo de Zamboanga University';
    const ADDRESS = 'La Purísima Street, Zamboanga City, Philippines';
    const OFFICE_SUBTITLE = 'Social Development Unit — STMS';
    const LOGO_URL = new URL('/images/Logo.png', window.location.origin).href;
    const SEAL_URL = new URL('/images/Ateneo_de_Zamboanga_University_seal.png', window.location.origin).href;
    const imageCache = {};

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

    function buildExcelHtml(documentTitle, headers, rows, meta, logoSrc, sealSrc) {
        return `<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
<head>
<meta charset="utf-8">
<meta http-equiv="Content-Type" content="application/vnd.ms-excel; charset=utf-8">
<meta name="ExcelCreated" content="SDU-STMS">
<title>${escapeHtml(documentTitle)}</title>
</head>
<body>
${buildLetterheadHtml(logoSrc, sealSrc, documentTitle, meta)}
${buildTableHtml(headers, rows)}
</body>
</html>`;
    }

    async function downloadExcel(filenameBase, documentTitle, headers, rows, meta = '') {
        const [logo, seal] = await Promise.all([fetchDataUrl(LOGO_URL), fetchDataUrl(SEAL_URL)]);
        const html = buildExcelHtml(documentTitle, headers, rows, meta, logo, seal);
        const safeBase = String(filenameBase || 'export').replace(/\.(csv|xls|xlsx)$/i, '');
        const blob = new Blob(['\ufeff' + html], { type: 'application/vnd.ms-excel;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `${safeBase}.xls`;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    function generatedMeta(extra = '') {
        const stamp = new Date().toLocaleString('en-US', {
            month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit',
        });
        return (extra ? extra + ' | ' : '') + 'Generated: ' + stamp;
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
        buildExcelHtml,
        downloadExcel,
        generatedMeta,
        tableToMatrix,
        fetchDataUrl,
    };
})();
