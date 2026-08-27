  <nav id="navbar">
    <div class="nav-logo">Velo<span>Studio</span></div>
    <ul class="nav-links">
      <li><a href="#categorias">Categorías</a></li>
      <li><a href="#bicicletas">Bicicletas</a></li>
      <li><a href="#nosotros">Nosotros</a></li>
      <li><a href="#contacto">Contacto</a></li>
      <li><a href="#bicicletas">Ver Catálogo</a></li>
    </ul>
    @guest
      <a href="{{route('login')}}" class="nav-cta">Iniciar sesion</a>
      <a href="{{route('register')}}" class="nav-cta">Registrarse</a>
    @endguest

    @auth
      <span>
        Hola {{auth()->user()->name}}
      </span>

      @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('admin.products.index') }}" class="nav-cta">Panel Admin</a>
      @else
        <a href="{{ route('orders.index') }}" class="nav-cta">Mis Órdenes</a>
      @endif

      <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="nav-cta">
                Cerrar sesión
            </button>
      </form>
    @endauth
    
    <button class="hamburger" aria-label="Menú">
      <span></span><span></span><span></span>
    </button>
  </nav>
