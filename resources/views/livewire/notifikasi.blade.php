<div wire:poll>
    <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            <span class="badge badge-warning navbar-badge">{{ $data->count() }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-header">{{ $data->count() }} Pesanan</span>
            <div class="dropdown-divider"></div>
            @foreach ($data as $item)
                <a href="{{ route('pesanan') }}" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> {{ $item->user->name }}
                    <span class="float-right text-muted text-sm">{{ $item->kamar->nama }}</span>
                </a>
            @endforeach
        </div>
    </li>
</div>
