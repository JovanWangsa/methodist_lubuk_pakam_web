@use('App\Support\Aset')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('judul', 'Dasbor') | Dasbor {{ $pengaturan['nama_singkat'] ?? config('app.name') }}</title>
    {{-- Tema gelap dan sidebar ciut dipasang sebelum halaman tergambar supaya tidak berkedip. --}}
    <script>
        try {
            const tema = localStorage.getItem('dasbor-tema');
            if (tema === 'gelap' || (!tema && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');
            if (localStorage.getItem('dasbor-ciut') === '1') document.documentElement.dataset.ciut = '1';
        } catch (e) {}
    </script>
    <link rel="stylesheet" href="{{ Aset::url('css/admin.css') }}">
    <script src="{{ Aset::url('js/admin.js') }}" defer></script>
</head>
<body class="bg-surface-container-low font-body-md text-body-md text-on-surface antialiased">
@yield('kerangka')
</body>
</html>
