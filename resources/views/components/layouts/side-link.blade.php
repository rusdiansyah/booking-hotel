<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
        data-accordion="false">
        <x-menu-item link="/dashboard" label="Dashboard" icon="fa-tachometer-alt" />

        <li class="nav-item {{ request()->segment(1) == 'setting' ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->segment(1) == 'setting' ? 'active' : '' }}">
                <i class="nav-icon fas fa-cogs"></i>
                <p>
                    Setting
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <x-menu-item link="/setting/identitas" label="Identitas" />
                <x-menu-item link="/setting/favicon" label="Favicon" />
                <x-menu-item link="/setting/logo_login" label="Background Login" />
                <x-menu-item link="/setting/logo_home" label="Login Home" />
            </ul>
        </li>
        <li class="nav-item {{ request()->segment(1) == 'user' ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->segment(1) == 'user' ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>
                    Management User
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <x-menu-item link="/user/role" label="Role" />
                <x-menu-item link="/user/user" label="User" />
            </ul>
        </li>
        <li class="nav-item {{ request()->segment(1) == 'hotel' ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->segment(1) == 'hotel' ? 'active' : '' }}">
                <i class="nav-icon fas fa-building"></i>
                <p>
                    Management Hotel
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <x-menu-item link="/hotel/rekening" label="Rekening Bank" />
                <x-menu-item link="/hotel/tipe" label="Tipe" />
                <x-menu-item link="/hotel/kamar" label="Kamar" />
                <x-menu-item link="/hotel/pesanan" label="Pesanan" />
                <x-menu-item link="/hotel/pembayaran" label="Pembayaran" />
                <x-menu-item link="/hotel/checkIn" label="Check In" />
                <x-menu-item link="/hotel/checkOut" label="Check Out" />
            </ul>
        </li>
        <x-menu-item link="/logout" label="Logout" icon="fa-sign-out-alt" />
    </ul>
</nav>
