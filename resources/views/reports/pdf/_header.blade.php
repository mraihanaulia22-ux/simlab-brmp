<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
    .kop { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 12px; }
    .kop h1 { font-size: 14px; margin: 0; text-transform: uppercase; }
    .kop p { margin: 2px 0 0; font-size: 9px; color: #475569; }
    .rep-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 4px; }
    .rep-period { text-align: center; font-size: 9px; color: #475569; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
    th { background-color: #f1f5f9; font-size: 9px; }
</style>
<div class="kop">
    <table style="width:100%; border:none; margin:0;">
        <tr>
            <td style="width:54px; border:none; vertical-align:middle; text-align:left;">
                @if(file_exists(public_path('images/logo-brmp.jpg')))
                    <img src="{{ public_path('images/logo-brmp.jpg') }}" alt="Logo BRMP" style="width:44px; height:44px; object-fit:cover; border-radius:6px;">
                @endif
            </td>
            <td style="border:none; vertical-align:middle; text-align:center;">
                <h1>Laboratorium Pengujian BRMP Lahan Rawa</h1>
                <p>Sistem Informasi Penerimaan Sampel Laboratorium</p>
            </td>
            <td style="width:54px; border:none;"></td>
        </tr>
    </table>
</div>
<div class="rep-title">{{ $title }}</div>
<div class="rep-period">Periode: {{ $start->format('d/m/Y') }} s/d {{ $end->format('d/m/Y') }}</div>
