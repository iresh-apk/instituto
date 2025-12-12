<nav class="bg-nav h-nav flex flex-row justify-between items-center px-4">
    <div class="flex space-x-2">
        <a href="{{ route('main') }}" class="btn btn-sm btn-primary rounded-lg">Inicio</a>
        <a href="{{ route('about') }}" class="btn btn-sm btn-warning rounded-lg">About</a>
        <a href="{{ route('contacto') }}" class="btn btn-sm btn-info rounded-lg">Contacto</a>
        <a href="{{ route('noticias') }}" class="btn btn-sm btn-secondary rounded-lg">Noticias</a>
        <a href="{{ route('referencias') }}" class="btn btn-sm btn-accent rounded-lg">Referencias</a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary rounded-lg">Dashboard</a>
            <a href="{{ route('mensajes') }}" class="btn btn-sm btn-success rounded-lg">Enviar Mensaje</a>
        @endauth
    </div>
    <div class="flex space-x-2">
        @auth
            <span class="text-gray-700 flex items-center font-medium">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-error rounded-lg">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-success rounded-lg">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-info rounded-lg">Register</a>
        @endauth
    </div>
</nav>