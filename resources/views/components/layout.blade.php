@props(['judul'])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} · Layanan Uji</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="atas">
        <a href="{{ route('permohonan.index') }}" class="merek">Layanan Uji</a>
        <nav>
            <a href="{{ route('permohonan.index') }}">Daftar permohonan</a>
            <a href="{{ route('permohonan.create') }}">Permohonan baru</a>
        </nav>
    </header>
    <main>
        <h1>{{ $judul }}</h1>
        {{ $slot }}
    </main>
</body>
</html>
