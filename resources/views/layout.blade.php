<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark mb-4 navbar-expand-sm">
        <div class="container">
            <a href="{{ route('students.index') }}" class="navbar-brand">Étudiants Maisonneuve</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            Étudiant
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{route('students.create')}}">Nouveau Étudiant</a></li>
                            <!-- <li><a class="dropdown-item" href="#"></a></li> -->
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


<div class="container flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success mt-5 alert-dismissible fade show" role="alert">
            {{session('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>        
    @endif
    @yield('content')
</div>
<footer class="footer mt-auto py-3 bg-dark text-white">
        <div class="container text-center">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
            <br>Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
        </div>
    </footer>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
</script>
</html>
