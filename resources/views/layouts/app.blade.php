<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF_8">
        <title>Application station</title>
        <meta name="viewport"content="widt=device-width,initial-scal=1">
        <link rel="stylesheet" href="{{ asset('css/app.css')}}">
        <script src="{{ asset('js/app.js')}}"></script>
</head>
<body>

    <div class="container">
        <a class="navbar-brand" href="#">Station</a>
        @yield('content')
</div>


</body>
</html>
