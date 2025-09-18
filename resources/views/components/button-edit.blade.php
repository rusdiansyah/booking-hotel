@props(['id','modal'=>'Ya'])
<button type="button" wire:click="edit({{ $id }})"
@if ($modal=='Ya')
data-toggle="modal" data-target="#modalForm"
@endif
class="btn btn-sm btn-success">
    <i class="fas fa-edit"></i> {{ $slot }}
</button>
