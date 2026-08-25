
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<<<<<<< HEAD
=======
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Clínica Vet</a>
<<<<<<< HEAD
=======
            @if(auth()->check())
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
<<<<<<< HEAD
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('users.index') }}">Usuários</a>
                    </li>
=======

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('consultations.*') ? 'active' : '' }}" href="{{ route('consultations.index') }}">Consultas</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tutors.*') ? 'active' : '' }}" href="{{ route('tutors.index') }}">Tutores</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('animals.*') ? 'active' : '' }}" href="{{ route('animals.index') }}">Animais</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('species.*') ? 'active' : '' }}" href="{{ route('species.index') }}">Espécies</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('races.*') ? 'active' : '' }}" href="{{ route('races.index') }}">Raças</a>
                    </li>


                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Usuários</a>
                    </li>
                    @endif
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
                </ul>

                @auth
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        {{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text text-muted">
                                Perfil: <strong>{{ ucfirst(auth()->user()->role) }}</strong>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Sair</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
<<<<<<< HEAD
=======
            @endif
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
        </div>
    </nav>

    <main class="container">
<<<<<<< HEAD
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

=======
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
        @yield('content')
    </main>

    <script href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<<<<<<< HEAD
=======
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const deleteForms = document.querySelectorAll('.form-delete');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const resource = form.dataset.resource || 'este registro';
                    Swal.fire({
                        title: 'Tem certeza?',
                        text: `Deseja excluir ${resource} permanentemente?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3445',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Sim, excluir!',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso!',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Ops...',
                    text: '{{ session('error') }}',
                });
            @endif
        });
    </script>
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
</body>
</html>