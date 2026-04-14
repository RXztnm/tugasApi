<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Cuaca Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f7fb;
            color: #222;
        }
        .container {
            max-width: 680px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }
        h1 {
            margin-top: 0;
            font-size: 26px;
        }
        form {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }
        input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #0d6efd;
            color: white;
            cursor: pointer;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            background: #fafcff;
        }
        .error {
            color: #b42318;
            font-weight: 600;
            margin-bottom: 16px;
        }
        ul {
            padding-left: 18px;
            margin: 10px 0 0;
        }
        li {
            margin-bottom: 8px;
        }
        .small {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aplikasi Cuaca (Open-Meteo)</h1>
        <p class="small">Contoh integrasi API publik untuk tugas kuliah.</p>

        <form method="GET" action="{{ route('weather.index') }}">
            <input
                type="text"
                name="city"
                placeholder="Contoh: Bandung, Jakarta, Surabaya"
                value="{{ $city }}"
            >
            <button type="submit">Cari</button>
        </form>

        @if ($error)
            <div class="error">{{ $error }}</div>
        @endif

        @if ($weather)
            <div class="card">
                <h2 style="margin:0 0 12px;">{{ $weather['city'] }}, {{ $weather['country'] }}</h2>
                <ul>
                    <li><strong>Suhu:</strong> {{ $weather['temperature'] }} °C</li>
                    <li><strong>Kelembapan:</strong> {{ $weather['humidity'] }} %</li>
                    <li><strong>Kecepatan angin:</strong> {{ $weather['wind_speed'] }} km/jam</li>
                    <li><strong>Kondisi:</strong> {{ $weather['description'] }} (kode: {{ $weather['weather_code'] }})</li>
                    <li><strong>Waktu data:</strong> {{ $weather['time'] }}</li>
                </ul>
            </div>
        @endif
    </div>
</body>
</html>
