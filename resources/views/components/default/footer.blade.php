

<footer class="bg-white  shadow-sm mt-4 mb-4 dark:bg-gray-800">
    <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">
      <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2025 <a href="https://flowbite.com/" class="hover:underline">Digisol</a>. All Rights Reserved.
    </span>
    <ul class="flex flex-wrap items-center mt-3 text-sm font-medium text-gray-500 dark:text-gray-400 sm:mt-0">

        @foreach (App\Models\Universal::where('name','Footer')->first()->items as $item)
        <li>
            <a href="{{$item->link}}" class="hover:underline me-4 md:me-6">{{$item->name}}</a>
        </li>
        @endforeach
        
    </ul>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

</body>

</html>
