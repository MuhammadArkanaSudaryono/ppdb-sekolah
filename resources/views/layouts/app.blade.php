<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB | SMK Wikra</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- AOS Animation --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fafbff;
        }

        /* Global container spacing */
        section {
            padding-top: 50px;
            padding-bottom: 50px;
        }

        /* Custom scrollbar (biar lebih modern) */
        ::-webkit-scrollbar {
            width: 7px;
        }
        ::-webkit-scrollbar-thumb {
            background: #b8b8b8;
            border-radius: 5px;
        }

        /* Navbar link active effect */
        .nav-link:hover {
            color: #3461ff !important;
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- CONTENT DIISI DARI VIEW --}}
    @yield('content')

    {{-- Bootstrap + AOS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>

    @stack('scripts')

</body>
</html>
