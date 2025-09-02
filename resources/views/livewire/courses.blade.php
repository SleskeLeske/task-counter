<div>
    <div class="w-full flex justify-center">
        <input wire:model="search" type="text" class="shadow appearance-none border rounded w-1/2 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Search courses by name...">
    </div>

    <div class="w-full flex justify-center">
        <div class="flex flex-col md:flex-wrap md:flex-row p-5">
            @foreach ($courses as $course)

                <div class="w-full md:w-1/2 lg:w-1/3 md:px-2 py-2">
                    <div class="bg-white rounded shadow p-5 h-full relative flex flex-col justify-between gap-3">
                        
                        <h5 class="font-black uppercase text-2xl mb-4">
                            {{ $course->name }}
                        </h5>
                        <h6 class="font-bold text-gray-700 text-xl mb-3">NOK {{ $course->price }}</h6>
                        <p class="text-gray-900 font-normal mb-12">
                            {{ $course->description }}
                        </p>
                        <div class="flex justify-end mt-5  w-full">
                            @if(in_array($course->id,array_column($this->getCart()['products'],'id')))
                            <button wire:click="removeFromCart({{ $course->id }})" class="block uppercase font-bold text-red-600 hover:text-red-500 mr-4">
                                Remove from cart
                            </button>
                            @else
                            <button wire:click="addToCart({{ $course->id }})" class="block uppercase font-bold text-green-600 hover:text-green-500 mr-4">
                                Add to cart
                            </button>
                            @endif
                        </div>
                    </div>
                    
                </div>

            @endforeach
        </div>
    </div>

{{--     <div>
        @foreach ($this->getCart()['products'] as $product)
            <div class="flex justify-between items-center bg-gray-100 p-4 mb-2 rounded">
                <span>{{ $product['name'] }} ({{ $product['quantity'] }})</span>
                <span>NOK {{ $product['price'] * $product['quantity'] }}</span>
            </div>
            
        @endforeach
    </div> --}}


   {{--  <div class="w-full flex justify-center pb-6">
        {{ $courses->links('layouts.pagination') }}
    </div> --}}
</div>