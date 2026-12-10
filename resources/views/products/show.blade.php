@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('products.index') }}" class="uppercase text-xs tracking-[.25em] font-bold hover:text-pop-deep">← Back to the rack</a>

<div class="mt-6 grid md:grid-cols-2 gap-10">
    <div class="bg-tone-soft aspect-[3/4] border-2 border-brand">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
    </div>
    <div class="flex flex-col justify-center">
        <p class="uppercase tracking-[.3em] text-xs text-tone-deep font-bold">{{ $product->category->name }}</p>
        <h1 class="font-display font-black text-4xl md:text-5xl mt-2 leading-tight">{{ $product->name }}</h1>
        <p class="text-3xl font-bold mt-4">₱{{ number_format($product->price, 2) }}</p>

        <div class="border-t-2 border-dashed border-tone my-6"></div>

        <dl class="grid grid-cols-2 gap-y-3 text-sm uppercase tracking-widest">
            <dt class="text-brand/60">Size</dt>
            <dd><span class="bg-brand text-white font-bold px-3 py-1">{{ $product->size }}</span></dd>
            <dt class="text-brand/60">Availability</dt>
            <dd class="font-bold {{ $product->stock == 0 ? 'text-pop-deep' : '' }}">{{ $product->stock == 0 ? 'Sold out' : $product->stock . ' in stock' }}</dd>
        </dl>

        @if($product->description)
            <p class="mt-6 leading-relaxed">{{ $product->description }}</p>
        @endif

        <div class="mt-8 flex gap-3">
            <a href="{{ route('products.edit', $product) }}" class="border-2 border-brand hover:bg-brand hover:text-white uppercase tracking-widest text-sm font-bold px-6 py-2">Edit</a>
            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this item?')">
                @csrf @method('DELETE')
                <button class="bg-pop hover:bg-pop-deep text-white uppercase tracking-widest text-sm font-bold px-6 py-2 border-2 border-pop hover:border-pop-deep">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
