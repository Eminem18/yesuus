<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>@yield('page-title')</title>

        @include('backend.layouts.stylesheets')
        @yield('page-style')
    </head>
    <body class="font-sans antialiased">
        <!--Page Header -->
            @include('backend.layouts.header')
        <!-- end Page Header -->

        <!-- Sidebar Menu -->
            @include('backend.layouts.sidebar')
        <!-- end Sidebar Menu -->

        <main class="app-wrapper">
            @yield('content')
        </main>
        
        <!-- Footer -->
        @include('backend.layouts.footer')
        @include('backend.layouts.script')
    </body>
</html>
