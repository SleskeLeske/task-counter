<x-filament-widgets::widget>
    <x-filament::section class="mb-5" collapsible>
        <x-slot name="heading">
            <div class="flex items-center gap-3">
                {{ __('Velg universal') }}
                <x-filament::modal id="createUniversalModal">
                    <x-slot name="trigger">
                        <x-filament::button class="flex items-center" icon="heroicon-m-plus" color="success">
                            {{ __('Create new universal') }}
                        </x-filament::button>
                    </x-slot>

                    <x-slot name="heading">
                        {{ __('Make new universal') }}
                    </x-slot>

                    <form wire:submit="createUniversal">
                        <div class="flex flex-col gap-4">
                            <x-filament::input.wrapper>
                                <x-filament::input type="text" placeholder="Name" wire:model.live="name" />
                            </x-filament::input.wrapper>

                            <x-filament::input.wrapper>
                                <x-filament::input.select wire:model.live="universalType">
                                    @foreach ($this->getUniversalTypes() as $key => $type)
                                        <option value="{{ $type }}">{{ $key }}</option>
                                    @endforeach
                                </x-filament::input.select>
                            </x-filament::input.wrapper>

                            <x-filament::button wire:click="createUniversal" class="w-full" type="submit">
                                New universal
                            </x-filament::button>
                        </div>
                    </form>
                </x-filament::modal>
            </div>
        </x-slot>
        <div class="w-full flex gap-2 items-center">
            <label for="selectedUniversal">Choose universal:</label>
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="selectedUniversalId">
                    @foreach ($this->getUniversals() as $universal)
                        <option @if (isset($universal) && isset($selectedUniversalId) && $universal->id == $selectedUniversalId) selected @endif value="{{ $universal->id }}">
                            {{ $universal->name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            {{ __('Rediger universal') }}
        </x-slot>

        <x-slot name="description">
            Drag and drop items to reorder them. Click on the three dots to edit it.
        </x-slot>
    

        <div>
            @if (isset($selectedUniversalId) && $selectedUniversalId !== null)
                {{-- TODO: Dropping respects children --}}
                <ul drag-root="moveItem"
                    class="w-48 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @forelse ($selectedUniversal->items->where('parent_id',null)->sortBy('sort_order') as $item)
                        <li drag-item="{{ $item->id }}" draggable="true" wire:key="item-{{ $item->id }}"
                            class="drag-item w-full dark:bg-black px-4 py-2 border-b border-gray-200 dark:border-gray-600">
                            <div class="flex justify-between">
                                <div class="flex gap-1 items-center">
                                    <svg class="cursor-move handle-icon" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
                                    </svg>

                                    <p> {{ $item->name }}</p>
                                </div>
                                <div>
                                    <livewire:universal-item-modal :universal-item="$item" key='universal-item-modal-{{$item->id}}' @saved="$refresh"/>
                                </div>
                            </div>
                        </li>
                    @empty
                        <p>Ingen</p>
                    @endforelse
                </ul>
            @endif
        </div>
    </x-filament::section>

    @assets
        <script>
            function getDropTarget(element) {
                // Ensure the drop target is the closest drag-item element
                while (element && !element.hasAttribute("drag-item")) {
                    element = element.parentElement;
                }
                return element;

            }

            window.onload = function() {

                var dragRoot = document.querySelector("[drag-root]");

                var dragItems = dragRoot.querySelectorAll("[drag-item]").forEach(item => {
                    item.addEventListener("dragstart", function(e) {
                        e.target.setAttribute("dragging", true);

                    });
                    item.addEventListener("dragenter", function(e) {

                        var dropTarget = getDropTarget(e.target);
                        dropTarget.classList.add("hovered-drag-item");


                        e.preventDefault();
                    });

                    item.addEventListener("dragleave", function(e) {
                        var dropTarget = getDropTarget(e.target);
                        dropTarget.classList.remove("hovered-drag-item");
                        // remove dropzone classes from the item
                        dropTarget.classList.remove("top-dropzone", "bottom-dropzone");

                    });

                    item.addEventListener("dragover", function(e) {
                        // check if mouse is hovering over the top or bottom half of the item
                        let rect = e.target.getBoundingClientRect();
                        let mouseY = e.clientY - rect.top; // mouse position relative to the item

                        var dropTarget = getDropTarget(e.target);
                        if (mouseY < rect.height / 2) {

                            // mouse is in the top half:
                            dropTarget.classList.add("top-dropzone");
                            dropTarget.classList.remove("bottom-dropzone");
                        } else {
                            // mouse is in the bottom half
                            dropTarget.classList.add("bottom-dropzone");
                            dropTarget.classList.remove("top-dropzone");
                        }
                        e.preventDefault();
                    });

                    item.addEventListener("drop", e => {


                        let draggingElement = document.querySelector("[dragging]");

                        var dropTarget = getDropTarget(e.target);

                        dropTarget.classList.remove("hovered-drag-item");
                        // check if mouse is hovering over the top or bottom half of the item
                        let rect = dropTarget.getBoundingClientRect();
                        let mouseY = e.clientY - rect.top; // mouse position relative to the item
                        if (mouseY < rect.height / 2) {
                            // mouse is in the top half:
                            dropTarget.before(draggingElement);
                        } else {

                            // mouse is in the bottom half
                            dropTarget.after(draggingElement);
                        }

                        let component = Livewire.find('{{ $this->getId() }}');

                        let orderIds = Array.from(dragRoot.querySelectorAll("[drag-item]")).map(function(
                            item) {
                            return item.getAttribute("drag-item");
                        });
                        let method = dragRoot.getAttribute("drag-root");
                        component.call(method, orderIds);

                    });


                    item.addEventListener("dragend", function(e) {
                        e.target.removeAttribute("dragging", true);
                        //remove all dropzone classes
                        dragRoot.querySelectorAll(".top-dropzone, .bottom-dropzone").forEach(dropzone => {
                            dropzone.classList.remove("top-dropzone", "bottom-dropzone");
                        });

                    });
                });
            }
        </script>

        <style>
            .handle-icon {
                width: 1rem;
                height: 1rem;
                margin-right: 0.5rem;
                opacity: 0.5;
            }

            .cursor-move {
                cursor: move;
            }

            .cursor-pointer {
                cursor: pointer;
            }


            .asdf {
                background-color: blue !important;
            }

            .drag-item {
                position: relative;
                transition: ease all 0.2s;
                border-bottom: 0;
                border-top: 0;
                border-top: 1px solid transparent;
                border-bottom: 1px solid transparent;
            }

            .drag-item.top-dropzone {
                background-color: rgba(var(--gray-800));
                border-top: 1px solid white;
            }

            .drag-item.bottom-dropzone {
                background-color: rgba(var(--gray-800));
                border-bottom: 1px solid white;
            }
        </style>
    @endassets

</x-filament-widgets::widget>
