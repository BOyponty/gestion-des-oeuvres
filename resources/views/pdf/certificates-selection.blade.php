<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 20px; }
        body { font-family: 'Helvetica', Arial, sans-serif; background: #fff; margin: 0; padding: 0; }
        .page { page-break-after: always; }
        .cert-wrapper { background-color: #F8F8F4; border: 6px double #C5A059; padding: 40px; box-sizing: border-box; }
        .header-title { font-family: 'Times New Roman', serif; font-size: 42px; color: #2d3748; letter-spacing: 5px; text-align: center; margin: 0; padding-top: 10px; }
        .header-subtitle { font-family: 'Times New Roman', serif; font-style: italic; font-size: 32px; color: #C5A059; text-align: center; margin: 0 0 5px 0; }
        .header-sub { font-size: 9px; font-weight: bold; letter-spacing: 3px; text-transform: uppercase; color: #555; text-align: center; margin-bottom: 25px; }
        .description { font-size: 10px; font-style: italic; color: #666; text-align: center; line-height: 1.5; padding: 0 30px; margin-bottom: 30px; }
        .layout-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .img-container { width: 35%; padding-right: 20px; vertical-align: top; }
        .img-container img { width: 100%; max-width: 200px; border: 1px solid #ccc; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table td { padding: 8px 0; vertical-align: bottom; }
        .label { width: 40%; font-size: 8px; font-weight: bold; text-transform: uppercase; color: #666; letter-spacing: 1px; }
        .value { width: 60%; font-size: 11px; font-weight: bold; color: #111; border-bottom: 1px solid #999; padding-bottom: 3px; }
        .signatures-table { width: 100%; margin-top: 30px; }
        .signatures-table td { width: 50%; text-align: center; }
        .sig-text { font-family: 'Times New Roman', serif; font-style: italic; font-size: 28px; color: #222; margin-bottom: 5px; }
        .sig-date { font-size: 12px; font-style: italic; color: #555; margin-bottom: 5px; margin-top: 10px; }
        .sig-line { width: 150px; margin: 0 auto; border-top: 1px solid #999; padding-top: 5px; font-size: 8px; text-transform: uppercase; color: #777; letter-spacing: 1px; }
    </style>
</head>
<body>
    @foreach($certificates as $certificate)
        <div class="page">
            <div class="cert-wrapper">
                <h1 class="header-title">CERTIFICATE</h1>
                <div class="header-subtitle">of Authenticity</div>
                <div class="header-sub">Of Original Artwork</div>
                <p class="description">This certificate confirms that the artwork identified in this document is a genuine and unique creation...</p>
                <table class="layout-table">
                    <tr>
                        <td class="img-container">
                            @if($certificate->artwork->image_path)
                                <img src="{{ public_path('storage/' . $certificate->artwork->image_path) }}">
                            @endif
                        </td>
                        <td>
                            <table class="data-table">
                                <tr><td class="label">Title of Artwork</td><td class="value">{{ $certificate->artwork->title }}</td></tr>
                                <tr><td class="label">Artist Name</td><td class="value">{{ $certificate->artwork->artist_name }}</td></tr>
                                <tr><td class="label">Year of Completion</td><td class="value">{{ $certificate->artwork->year }}</td></tr>
                                <tr><td class="label">Dimensions</td><td class="value">{{ $certificate->artwork->dimensions }}</td></tr>
                                <tr><td class="label">Medium / Material</td><td class="value">{{ $certificate->artwork->technique }}</td></tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <table class="signatures-table">
                    <tr>
                        <td><div class="sig-text">Signature</div><div class="sig-line">Artist's Signature</div></td>
                        <td><div class="sig-date">{{ date('F-d-Y') }}</div><div class="sig-line">Date</div></td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach
</body>
</html>
