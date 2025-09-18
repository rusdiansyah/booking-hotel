<div>
    <div class="row">
        @foreach ($listKamar as $item)
            <livewire:user.kamar-card :key="$item->id" :$item />
        @endforeach
    </div>
</div>
