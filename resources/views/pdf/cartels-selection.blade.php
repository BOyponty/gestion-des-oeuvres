<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 0; padding: 0; }
        body { font-family: 'Helvetica', sans-serif; background: #fff; margin: 0; padding: 0; }
        .page {
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            page-break-after: always;
        }
        .title { font-family: 'Times New Roman', serif; font-size: 38px; font-weight: bold; color: #1a1a1a; margin-bottom: 20px; }
        .dimensions { font-size: 20px; color: #333; margin-bottom: 15px; }
        .technique { font-size: 18px; color: #444; margin-bottom: 20px; }
        .series { font-family: 'Times New Roman', serif; font-style: italic; font-size: 22px; color: #333; margin-bottom: 15px; }
        .artist { font-family: 'Times New Roman', serif; font-size: 22px; font-weight: bold; color: #1a1a1a; margin-bottom: 60px; }
        .logo-sub { font-size: 9px; text-transform: uppercase; letter-spacing: 3px; color: #888; margin-bottom: 2px; }
        .logo-main { font-family: 'Brush Script MT', 'Comic Sans MS', cursive; font-size: 48px; color: #222; margin-top: -5px; }
    </style>
</head>
<body>
    @foreach($cartels as $cartel)
        <div class="page">
            <div class="title">{{ $cartel->artwork->title }}</div>
            <div class="dimensions">{{ $cartel->artwork->dimensions }}</div>
            <div class="technique">Technique : {{ $cartel->artwork->technique }}</div>
            <div class="series">{{ $cartel->artwork->series }}, {{ $cartel->artwork->year }}</div>
            <div class="artist">{{ $cartel->artwork->artist_name }}</div>
            <div>
                <div class="logo-sub">Les Ateliers</div>
                <div class="logo-main">Coffi</div>
            </div>
        </div>
    @endforeach
</body>
</html>
