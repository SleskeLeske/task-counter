<div>
    <x-filament::input.wrapper>
        <x-filament::input type="text" name="universalItemLink" placeholder="Link"
            wire:model.live="universalItemLink" />
        @error('universalItemLink')
            <span class="error">{{ $message }}</span>
        @enderror
    </x-filament::input.wrapper>
    <p>{{$url}}</p>
</div>