<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                @if(Auth::user()->role === 'admin')
                    Welcome to Admin Dashboard
                @elseif(Auth::user()->role === 'vendor')
                    Welcome to Vendor Dashboard
                @else
                    Welcome to Dashboard
                @endif
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    @auth
                        @if(Auth::user()->role === 'vendor')
                            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">My Products</a></li>
                        @endif
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Pending Products</a></li>
                        @endif
                        <li class="nav-item"><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-link nav-link">Logout</button></form></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>