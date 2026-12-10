@extends('layouts.app')
@section('title', 'Edit ' . $product->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <p class="uppercase tracking-[.3em] text-xs text-tone-deep font-bold text-center">Inventory</p>
    <h1 class="font-display font-black italic text-5xl text-center mt-1">Edit Piece</h1>

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="mt-8 bg-white border-2 border-brand p-6 md:p-8">
        @csrf
        @method('PUT')
        @include('products._form')
        <button class="mt-8 w-full bg-brand hover:bg-pop text-white uppercase tracking-[.25em] font-bold py-4">Save Changes</button>
    </form>
</div>
@endsection
