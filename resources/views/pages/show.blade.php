@extends('layouts.base')

@section('content')

    @if($components)
    @forelse ($components as $component)

        <x-global.component-handler :component="$component" page="{{$page_id}}" theme="{{$theme->id}}"/>        

            @empty
        <p class="color-red">No components found for this page.</p>
    @endforelse
    @endif
@endsection