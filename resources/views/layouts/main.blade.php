<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}">
    <title>{{$title}}</title>
</head>
<body>
    <header id="app-cmp-main-header">
        <nav>
            <ul>
                <li>
                    <a href="{{ route('products.list') }}">Product</a>
                </li>            
            </ul>
        </nav>
    </header>

    <main id="app-cmp-main-content">
        <header>
            <h1>{{ $title }}</h1>
            @yield('header')
            @show
        </header>

        @yield('content')
    </main>

    <footer id="app-cmp-footer">
        &copy; 
    </footer>
</body>
</html>