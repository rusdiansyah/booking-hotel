<div>
    <div class="row">
        @foreach ($listKamar as $item)
            <livewire:card-kamar :key="$item->id" :$item />
        @endforeach
    </div>
</div>
