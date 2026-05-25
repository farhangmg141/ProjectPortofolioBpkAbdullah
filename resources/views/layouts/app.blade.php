<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation Library (Optional but recommended) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    
    <!-- CSS Tambahan dari Halaman Lain -->
    @stack('styles')
</head>
<body id="page-top">

    @include('partials.navbar')

    <div class="container-fluid">
        @yield('content')
    </div>

    @include('partials.footer')

    @include('partials.scripts')
    
    <!-- AOS Animation Library JS (Optional but recommended) -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    
    <!-- JavaScript Tambahan dari Halaman Lain -->
    @stack('scripts')

</body>
</html>