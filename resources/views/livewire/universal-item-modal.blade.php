<x-filament::modal id="univeral-item-modal-{{ $universalItem->id }}">
    <x-slot name="trigger">
        <svg class="cursor-pointer handle-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
        </svg>
    </x-slot>

    <form wire:submit="createUniversalItem">
        <div class="flex flex-col gap-4">
            <!--- change to filament form in component controller -->
            <label for="name">Navn:</label>
            <x-filament::input.wrapper>
            
                <x-filament::input type="text" placeholder="Name" wire:model.live="universalItemName" />
                @error('universalItemName')
                    <span class="error">{{ $message }}</span>
                @enderror
            </x-filament::input.wrapper>
            <label for="name">Beskrivelse:</label>
            <x-filament::input.wrapper>
                <x-filament::input type="text" name="universalItemDescription" placeholder="Description"
                    wire:model.live="universalItemDescription" />
                @error('universalItemDescription')
                    <span class="error">{{ $message }}</span>
                @enderror
            </x-filament::input.wrapper>
            <label for="name">Type:</label>
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="universalItemType">
                    @foreach ($this->universalItemLinkTypes as $key => $type)
                        <option @if ($this->universalItemType === $type) selected @endif value="{{ $key }}">
                            {{ $type }}</option>
                    @endforeach

                </x-filament::input.select>
            </x-filament::input.wrapper>

            <label for="name">Lenke:</label>
            @if ($universalItemType === 'external-link')
                <x-filament::input.wrapper>
                    <x-filament::input placeholder="Full lenke med https://" type="text" name="universalItemLink" placeholder="Link"
                        wire:model.live="universalItemLink" />

                </x-filament::input.wrapper>
            @elseif ($universalItemType === 'internal-link')
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="universalItemLink">
                        @foreach ($this->getInternalLinks() as $slug => $name)
                            <option @if($universalItem->link === $slug) selected  @endif value="{{ $slug }}">{{ $name }} (/{{$slug != '' ? $slug :'/'}})</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            @endif
            {{-- <livewire:link-type-text :type="$universalItemType" :universal-item="$universalItem" :url="$universalItemLink" :key="'link-type-text-' . $universalItem->id" /> --}}


            <x-filament::button class="w-full" type="submit" wire:click="createUniversalItem">
                Update universal item
            </x-filament::button>

        </div>
    </form>

</x-filament::modal>
