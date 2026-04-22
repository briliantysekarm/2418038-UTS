<!doctype html>
<html lang="en">

@include('Layouts.admin.header')

<body>

<div class="app-wrapper">

    @include('Layouts.admin.navbar')
    @include('Layouts.admin.sidebar')

    <main class="app-main">
        @yield('content')
    </main>

</div>

@include('layouts.admin.scripts')
@stack('scripts')
</body>
</html>
