<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF_8">
        <title>Application station</title>
        <meta name="viewport"content="widt=device-width,initial-scal=1">
        <link rel="stylesheet" href="{{ asset('css/app.css')}}">
        <script src="{{ asset('js/app.js')}}"></script>
        <link href="https://cdn.jsdeLivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdeLivr.net/npm/bootstrap-icons/font/bootstrap.icons.css" rel="stylesheet">
</head>
<body>
    
    <div class="container">
        <a class="navbar-brand" href="#">Station</a>
        @yield('content')
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.main.js"></script>
</body>
</html>