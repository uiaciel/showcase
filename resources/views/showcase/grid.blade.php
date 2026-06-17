@extends('layouts.app')

@section('content')
<div class="container mx-auto py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Showcase Demo Websites</h1>
        <p class="text-lg text-gray-600">Jelajahi berbagai demonstrasi website yang telah kami buat</p>
    </div>

    @livewire('showcase-grid')
</div>
@endsection
