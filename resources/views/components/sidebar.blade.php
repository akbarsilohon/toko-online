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
            <a href="{{ route('admin.produk.index') }}" class="nav_item {{ request()->is('dashboard/produk*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-box-open"></i>
                </span>
                <span class="nav_text">Produk</span>
            </a>

            <a href="{{ route('admin.halaman.index') }}" class="nav_item {{ request()->is('dashboard/halaman*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-regular fa-file-lines"></i>
                </span>
                <span class="nav_text">Halaman</span>
            </a>
        @endcan

        @canAny(['isAdmin', 'isAsistent'])
            <a href="{{ route('admin.order.index') }}" class="nav_item {{ request()->is('dashboard/order*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-cart-flatbed"></i>
                </span>
                <span class="nav_text">Order</span>
            </a>

            <a href="{{ route('admin.payment.index') }}" class="nav_item {{ request()->is('dashboard/payment*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-money-check-dollar"></i>
                </span>
                <span class="nav_text">Pembayaran</span>
            </a>

            <a href="" class="nav_item">
                <span class="nav_icon">
                    <i class="fa-solid fa-receipt"></i>
                </span>
                <span class="nav_text">Invoice</span>
            </a>
        @endcanAny

        @can('isAdmin')
            <a href="{{ route('admin.bank.index') }}" class="nav_item {{ request()->is('dashboard/my-bank*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-brands fa-cc-visa"></i>
                </span>
                <span class="nav_text">My Bank</span>
            </a>

            <a href="" class="nav_item">
                <span class="nav_icon">
                    <i class="fa-solid fa-plug"></i>
                </span>
                <span class="nav_text">Plugin</span>
            </a>

            <a href="{{ route('admin.license.index') }}" class="nav_item {{ request()->is('dashboard/license-manager*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-key"></i>
                </span>
                <span class="nav_text">Lisensi</span>
            </a>

            <a href="" class="nav_item">
                <span class="nav_icon">
                    <i class="fa-solid fa-user-group"></i>
                </span>
                <span class="nav_text">Pengguna</span>
            </a>
        @endcan

        @can('isMember')
            <a href="{{ route('member.order.index') }}" class="nav_item {{ request()->is('dashboard/mybe/order*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-cart-flatbed"></i>
                </span>
                <span class="nav_text">My Order</span>
            </a>

            <a href="{{ route('member.transaksi.index') }}" class="nav_item {{ request()->is('dashboard/mybe/riwayat-transaksi*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-money-check-dollar"></i>
                </span>
                <span class="nav_text">Riwayat Transaksi</span>
            </a>

            <a href="{{ route('member.invoice.index') }}" class="nav_item {{ request()->is('dashboard/mybe/invoice*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-receipt"></i>
                </span>
                <span class="nav_text">My Invoice</span>
            </a>

            <a href="{{ route('member.lisensi.index') }}" class="nav_item {{ request()->is('dashboard/mybe/my-lisensi*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-key"></i>
                </span>
                <span class="nav_text">My Lisensi</span>
            </a>

            <a href="{{ route('member.plugin.index') }}" class="nav_item {{ request()->is('dashboard/mybe/my-plugin*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-solid fa-plug"></i>
                </span>
                <span class="nav_text">My Plugins</span>
            </a>

            <a href="{{ route('member.docs.index') }}" class="nav_item {{ request()->is('dashboard/mybe/dokumentasi*') ? 'active' : '' }}">
                <span class="nav_icon">
                    <i class="fa-brands fa-youtube"></i>
                </span>
                <span class="nav_text">Dokumentasi</span>
            </a>
        @endcan

        <a href="#" class="nav_item {{ request()->is('dashboard/profile*') ? 'active' : '' }}">
            <span class="nav_icon">
                <i class="fa-solid fa-user"></i>
            </span>
            <span class="nav_text">Profile</span>
        </a>
    </nav>
</aside>