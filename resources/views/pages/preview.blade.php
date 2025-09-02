@extends('layouts.base')

@section('content')

    @foreach ($components as $component)
        <x-global.component-handler :component="$component" page="{{$page_id}}"/>        
    @endforeach
@endsection