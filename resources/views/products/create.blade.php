@extends('layouts.app')
@section('title', 'Add an Item')

@section('content')
<div class="max-w-2xl mx-auto">
    <p class="uppercase tracking-[.3em] text-xs text-tone-deep font-bold text-center">Inventory</p>
    <h1 class="font-display font-black italic text-5xl text-center mt-1">New Arrival</h1>

    <div class="mt-6 mb-8">
        <div class="flex justify-between text-xs uppercase tracking-widest font-bold mb-1"><span>Pieces uploaded</span><span>{{ $total }} / 100</span></div>
        <div class="h-2 bg-brand/10"><div class="h-full bg-pop" style="width: {{ min(100, $total) }}%"></div></div>
    </div>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="bg-white border-2 border-brand p-6 md:p-8">
        @csrf
        @include('products._form')
        <button class="mt-8 w-full bg-brand hover:bg-pop text-white uppercase tracking-[.25em] font-bold py-4">Upload Item</button>
    </form>
</div>
@endsection
