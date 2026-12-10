@extends('layouts.app')
@section('title', 'Midnight Denim Co.')

@section('content')
{{-- Hero: typographic split --}}
<section class="grid md:grid-cols-5 border-2 border-brand mb-12 bg-white">
    <div class="md:col-span-3 p-8 md:p-12">
        <p class="uppercase tracking-[.3em] text-xs font-bold text-tone-deep">New season &middot; Everyday wear</p>
        <h1 class="font-display font-black text-5xl md:text-7xl leading-[.95] mt-3">
            Black.<br><span class="italic text-tone">Blue.</span><br>Everything<br>in between.
        </h1>
    </div>
    <div class="md:col-span-2 bg-tone-deep text-white p-6 flex">
        <div class="border-2 border-dashed border-white/70 w-full flex flex-col items-center justify-center text-center p-6">
            <p class="uppercase tracking-[.3em] text-xs">The staples</p>
            <p class="font-display italic text-3xl mt-3 leading-snug">Dress it up.<br>Keep it low-key.</p>
            <span class="mt-5 bg-pop text-white text-xs font-bold uppercase tracking-widest px-3 py-1">Pop of color</span>
        </div>
    </div>
</section>

<div class="grid lg:grid-cols-[230px_1fr] gap-10">
    {{-- Sidebar: search, category, sort --}}
    <aside>
        <form method="GET" action="{{ route('products.index') }}" class="lg:sticky lg:top-6 space-y-6">
            <div>
                <label class="uppercase text-xs tracking-widest font-bold">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="jeans, tee, jacket..."
                       class="w-full border-b-2 border-brand bg-transparent py-2 focus:outline-none focus:border-pop">
            </div>
            <div>
                <p class="uppercase text-xs tracking-widest font-bold mb-1">Category</p>
                <label class="flex items-center gap-2 py-1 cursor-pointer">
                    <input type="radio" name="category" value="" class="accent-black" @checked(!request('category'))> All
                </label>
                @foreach($categories as $c)
                    <label class="flex items-center gap-2 py-1 cursor-pointer">
                        <input type="radio" name="category" value="{{ $c->id }}" class="accent-black" @checked(request('category') == $c->id)> {{ $c->name }}
                    </label>
                @endforeach
            </div>
            <div>
                <label class="uppercase text-xs tracking-widest font-bold">Sort</label>
                <select name="sort" class="w-full border-b-2 border-brand bg-transparent py-2">
                    <option value="">Newest first</option>
                    <option value="price_asc" @selected(request('sort') == 'price_asc')>Price: low to high</option>
                    <option value="price_desc" @selected(request('sort') == 'price_desc')>Price: high to low</option>
                </select>
            </div>
            <button class="w-full bg-brand hover:bg-pop text-white uppercase tracking-widest text-sm font-bold py-3">Apply</button>
            @if(request()->hasAny(['search', 'category', 'sort']))
                <a href="{{ route('products.index') }}" class="block text-center text-sm underline">Clear filters</a>
            @endif
        </form>
    </aside>

    {{-- Product grid --}}
    <section>
        <p class="uppercase text-xs tracking-[.3em] text-brand/60 mb-4">{{ $products->total() }} pieces</p>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-x-5 gap-y-10">
            @forelse($products as $product)
                <a href="{{ route('products.show', $product) }}" class="group block">
                    <div class="relative aspect-[3/4] bg-tone-soft overflow-hidden">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-0 left-0 bg-brand text-white text-xs font-bold tracking-widest px-2 py-1">{{ $product->size }}</span>
                        @if($product->stock == 0)
                            <div class="absolute inset-0 bg-white/70 flex items-center justify-center">
                                <span class="uppercase tracking-[.3em] font-bold text-xs border-2 border-brand bg-white px-3 py-1">Sold out</span>
                            </div>
                        @elseif($product->stock <= 5)
                            <span class="absolute bottom-0 right-0 bg-pop text-white text-xs font-bold tracking-widest px-2 py-1">Only {{ $product->stock }} left</span>
                        @endif
                    </div>
                    <div class="mt-3 pt-3 border-t-2 border-dashed border-tone">
                        <p class="text-[11px] uppercase tracking-widest text-tone-deep font-bold">{{ $product->category->name }}</p>
                        <div class="flex justify-between gap-2 mt-1">
                            <h3 class="font-bold uppercase text-sm leading-tight">{{ $product->name }}</h3>
                            <span class="font-bold text-sm whitespace-nowrap">₱{{ number_format($product->price, 2) }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <p class="col-span-full py-16 text-center uppercase tracking-widest text-sm text-brand/60">Nothing on this rack yet</p>
            @endforelse
        </div>
        <div class="mt-10">{{ $products->links() }}</div>
    </section>
</div>
@endsection
