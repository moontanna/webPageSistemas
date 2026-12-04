<style>
        .user-menu {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
        font-family: 'Poppins', Arial, sans-serif;
    }

    .user-trigger {
        width: auto !important;
        height: auto !important;
        min-height: 0 !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center;
        gap: 10px;
        padding: 5px 12px 5px 6px !important;
        border: 1px solid #e0e7e2 !important;
        border-radius: 50px !important;
        background: #f8faf9 !important;
        color: #172b25 !important;
        font-family: inherit;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        cursor: pointer;
        transition: all 0.2s ease;
    }


    .user-trigger:hover {
        border-color: #28734f;
        background: #eef6f1;
    }

    .user-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #28734f;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .user-chevron {
        font-size: 0.7rem;
        color: #62716b;
        transition: transform 0.2s ease;
    }

    .user-menu.active .user-chevron {
        transform: rotate(180deg);
    }

    .user-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        min-width: 230px;
        background: #fff;
        border: 1px solid #e0e7e2;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(23, 43, 37, 0.14);
        padding: 8px;
        z-index: 999;
        text-align: left;
    }

    .user-menu.active .user-dropdown {
        display: block;
        animation: fadeInUserDrop 0.18s ease-out;
    }

    @keyframes fadeInUserDrop {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-header {
        padding: 10px 12px;
        border-bottom: 1px solid #e0e7e2;
        margin-bottom: 6px;
    }

    .dropdown-name {
        display: block;
        font-size: 0.92rem;
        font-weight: 700;
        color: #172b25;
    }

    .dropdown-email {
        display: block;
        font-size: 0.78rem;
        font-weight: 400;
        color: #62716b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 9px 12px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #172b25;
        font-family: inherit;
        font-size: 0.86rem;
        font-weight: 500;
        text-decoration: none;
        text-align: left;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .dropdown-item:hover {
        background: #f2f6f4;
        color: #19543a;
    }

    .dropdown-item.danger {
        color: #c93b37;
    }

    .dropdown-item.danger:hover {
        background: #fdf2f2;
    }
</style>

@auth
    <div class="user-menu" id="userMenu">
        <button type="button" class="user-trigger" id="userMenuBtn" aria-expanded="false">
            <span class="user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</span>
            <span>{{ Auth::user()->name }}</span>
            <span class="user-chevron">▼</span>
        </button>

        <div class="user-dropdown">
            <div class="dropdown-header">
                <span class="dropdown-name">{{ Auth::user()->name }}</span>
                <span class="dropdown-email">{{ Auth::user()->email }}</span>
            </div>

            @if(Auth::user()->rol === 'admin')
                <a href="{{ route('administrador.dashboard') }}" class="dropdown-item">
                    Panel Administrador
                </a>
            @endif

            <a href="{{ route('perfil') }}" class="dropdown-item">
                Mi perfil
            </a>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="dropdown-item danger">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const userMenu = document.getElementById('userMenu');
            const userMenuBtn = document.getElementById('userMenuBtn');

            if (userMenu && userMenuBtn) {
                userMenuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = userMenu.classList.toggle('active');
                    userMenuBtn.setAttribute('aria-expanded', isOpen);
                });

                document.addEventListener('click', function (e) {
                    if (!userMenu.contains(e.target)) {
                        userMenu.classList.remove('active');
                        userMenuBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        })();
    </script>
    @else
    <a href="{{ route('login') }}" style="display: inline-block; padding: 9px 18px; border-radius: 6px; background: #28734f; color: #fff; text-decoration: none; font-weight: 600; transition: background 0.18s ease;" onmouseover="this.style.background='#19543a'" onmouseout="this.style.background='#28734f'">Iniciar sesión</a>
@endauth


