@php
    $exportTitle = $documentTitle ?? null;
    $exportMeta = $meta ?? null;
    $logoUrl = file_exists(public_path('images/Logo.png')) ? asset('images/Logo.png') : '';
    $sealUrl = file_exists(public_path('images/Ateneo_de_Zamboanga_University_seal.png')) ? asset('images/Ateneo_de_Zamboanga_University_seal.png') : '';
@endphp

<table class="stms-letterhead" style="width:100%;border-collapse:collapse;margin-bottom:8px;font-family:Arial,Helvetica,sans-serif;">
    <tr>
        <td style="width:22%;vertical-align:middle;text-align:left;padding:0;">
            @if ($logoUrl !== '')
                <img src="{{ $logoUrl }}" alt="SDU logo" style="width:92px;height:92px;object-fit:contain;display:block;">
            @endif
        </td>
        <td style="width:56%;vertical-align:middle;text-align:center;padding:4px 12px;">
            <div style="font-size:17pt;font-weight:700;color:#1A237E;line-height:1.15;">
                Ateneo de Zamboanga University
            </div>
            <div style="font-size:10.5pt;color:#333;margin-top:4px;line-height:1.25;">
                La Purísima Street, Zamboanga City, Philippines
            </div>
            <div style="font-size:11.5pt;font-weight:700;color:#222;margin-top:4px;">
                Social Development Unit — STMS
            </div>
        </td>
        <td style="width:22%;vertical-align:middle;text-align:right;padding:0;">
            @if ($sealUrl !== '')
                <img src="{{ $sealUrl }}" alt="Ateneo de Zamboanga University seal" style="width:96px;height:96px;object-fit:contain;display:block;margin-left:auto;">
            @endif
        </td>
    </tr>
</table>

@if ($exportTitle)
    <h2 style="font-family:Arial,Helvetica,sans-serif;text-align:center;font-size:14pt;font-weight:700;color:#111827;margin:8px 0 4px;">
        {{ $exportTitle }}
    </h2>
@endif

@if ($exportMeta)
    <p style="font-family:Arial,Helvetica,sans-serif;text-align:center;font-size:9pt;color:#555;margin:0 0 10px;">
        {{ $exportMeta }}
    </p>
@endif
