<div style="padding: 20px; border: 2px solid #ccc;">
    <h3>Simple Picture Test</h3>
    <p>{{ $message }}</p>
    
    <input type="file" wire:model="photo">
    
    @if($photo)
        <p>Preview:</p>
        <img src="{{ $photo->temporaryUrl() }}" style="max-width: 200px;">
    @endif
</div>