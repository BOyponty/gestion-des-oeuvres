<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cartel - {{ $cartel->artwork->title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .container {
            width: 100%;
            padding-top: 250px; /* Centre le contenu verticalement sur la page A4 */
            text-align: center;
        }
        .title {
            font-family: 'Times New Roman', serif;
            font-size: 40px;
            font-weight: bold;
            color: #111;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }
        .dimensions {
            font-size: 22px;
            color: #333;
            margin-bottom: 12px;
        }
        .technique {
            font-size: 18px;
            color: #444;
            margin-bottom: 15px;
        }
        .series {
            font-family: 'Times New Roman', serif;
            font-style: italic;
            font-size: 22px;
            color: #222;
            margin-bottom: 15px;
        }
        .artist {
            font-family: 'Times New Roman', serif;
            font-size: 22px;
            font-weight: bold;
            color: #111;
            margin-bottom: 70px;
        }
        .logo-box {
            margin-top: 80px;
            display: inline-block;
            border: 1px solid #ccc; /* Optionnel : un cadre léger autour du logo */
            padding: 10px 40px;
        }
        .logo-sub {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #888;
            margin-bottom: 2px;
        }
        .logo-main {
            font-family: 'Times New Roman', serif;
            font-style: italic;
            font-size: 45px;
            color: #222;
            margin-top: -5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="title">{{ $cartel->artwork->title }}</div>
        <div class="dimensions">{{ $cartel->artwork->dimensions }}</div>
        <div class="technique">Technique : {{ $cartel->artwork->technique }}</div>
        <div class="series">{{ $cartel->artwork->series }}, {{ $cartel->artwork->year }}</div>
        <div class="artist">{{ $cartel->artwork->artist_name }}</div>

        <div class="logo-box">
            <div class="logo-sub">Les Ateliers</div>
            <div class="logo-main">Coffi</div>
        </div>
    </div>
</body>
</html>
