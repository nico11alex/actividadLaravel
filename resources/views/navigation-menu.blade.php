<nav id="navbar">
    <div>
        <!-- Logo -->
        @guest
        <a href="{{ route('dashboard') }}" class="navbar-logo">
            Velo<span>Studio</span>
        </a>
        @endguest

        @auth 
        @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('admin.dashboard') }}" class="navbar-logo">
                Velo<span>Studio</span>
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="navbar-logo">
                Velo<span>Studio</span>
            </a>
        @endif
        @endauth

        <!-- User Menu -->
        <div class="navbar-user">
            @guest
                <div class="navbar-auth-buttons">
                    <a href="{{ route('login') }}" class="navbar-login-btn">
                        Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="navbar-register-btn">
                        Registrarse
                    </a>
                </div>
            @endguest

            @auth
                <div style="display: flex; align-items: center; gap: 10px; position: relative;" x-data="{ open: false }">
                    <div class="navbar-user-info">
                        <p class="navbar-user-name">{{ auth()->user()->name }}</p>
                        <p class="navbar-user-role">
                            @if(auth()->user()->hasRole('admin'))
                                <span class="navbar-user-badge admin">Admin</span>
                            @else
                                <span class="navbar-user-badge user">Usuario</span>
                            @endif
                        </p>
                    </div>

                    <button @click="open = !open" class="navbar-avatar-btn">
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.outside="open = false" class="navbar-dropdown" x-transition>
                        <!-- Profile Section -->
                        <div class="navbar-dropdown-header">
                            <p>{{ auth()->user()->name }}</p>
                            <p>{{ auth()->user()->email }}</p>
                        </div>

                        <!-- Menu Items -->
                        <div class="navbar-dropdown-items">
                            <!-- Dashboard -->
                            <a href="{{ route('dashboard') }}" class="navbar-dropdown-link">
                                📊 Inicio
                            </a>

                            <!-- My Orders -->
                            <a href="{{ route('orders.index') }}" class="navbar-dropdown-link">
                                📦 Mis Órdenes
                            </a>

                            <!-- Catalog -->
                            <a href="{{ route('catalog.index') }}" class="navbar-dropdown-link">
                                🚴 Catálogo
                            </a>

                            <!-- Profile -->
                            <a href="{{ route('profile.show') }}" class="navbar-dropdown-link">
                                👤 Mi Perfil
                            </a>

                            @if(auth()->user()->hasRole('admin'))
                                <div class="navbar-dropdown-separator"></div>
                                <p class="navbar-dropdown-section-title">Administración</p>
                                <a href="{{ route('admin.products.index') }}" class="navbar-dropdown-link admin-link">
                                    ⚙️ Gestionar Productos
                                </a>
                            @endif

                            <div class="navbar-dropdown-separator"></div>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="navbar-dropdown-link logout" style="width: 100%; text-align: left;">
                                    🚪 Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>
