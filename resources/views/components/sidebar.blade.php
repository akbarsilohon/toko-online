<aside class="sidebar" id="sidebar">
    <div class="sidebar_header">
        <a href="/" target="_blank" class="side_home">
            <span class="brand_icon">
                <i class="fa-solid fa-shop"></i>
            </span>
            <span class="brand_text">{{ get_option('nama_situs', 'Toko Online') }}</span>
        </a>

        <span class="toggle_side">
            <i class="fa-solid fa-angle-left"></i>
        </span>
    </div>

    <nav class="side_nav">
        <a href="{{ route('dashboard') }}" class="nav_item {{ Route::is('dashboard') ? 'active' : '' }}">
            <span class="nav_icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </span>
            <span class="nav_text">Dashboard</span>
        </a>

        
        @can('isAdmin')
            {{-- Menu yang hanya bisa diakses role admin --}}
        @endcan

        @canAny(['isAdmin', 'isManager'])
            {{-- Menu untuk role admin dan manager --}}
        @endcanAny

        @can('isUser')
            {{-- Menu Untuk role User --}}
        @endcan
    </nav>
</aside>