@include('layouts.head')
@livewireStyles
<x-default.header />

@yield('content')
@livewireScripts
<x-default.footer/>