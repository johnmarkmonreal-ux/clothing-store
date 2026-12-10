@extends('layouts.app')
@section('title', 'Manage Items')

@section('content')
<div class="flex justify-between items-end mb-4">
    <h1 class="font-display font-black italic text-4xl">Manage Items</h1>
    <a href="{{ route('products.create') }}" class="bg-brand hover:bg-pop text-white uppercase tracking-widest text-xs font-bold px-5 py-3">+ Add Item</a>
</div>

<div class="bg-white border-2 border-brand overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-brand text-white uppercase tracking-widest text-xs">
            <tr>
                <th class="p-3">Picture</th><th class="p-3">Name</th><th class="p-3">Category</th>
                <th class="p-3">Price</th><th class="p-3">Stock</th><th class="p-3">Size</th><th class="p-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-brand/10">
            @forelse($products as $product)
                <tr class="hover:bg-tone-soft">
                    <td class="p-3"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-12 h-16 object-cover border border-brand"></td>
                    <td class="p-3 font-bold uppercase">{{ $product->name }}</td>
                    <td class="p-3">{{ $product->category->name }}</td>
                    <td class="p-3">₱{{ number_format($product->price, 2) }}</td>
                    <td class="p-3">{{ $product->stock }}</td>
                    <td class="p-3"><span class="bg-brand text-white text-xs font-bold px-2 py-1">{{ $product->size }}</span></td>
                    <td class="p-3 text-right whitespace-nowrap uppercase text-xs tracking-widest font-bold">
                        <a href="{{ route('products.edit', $product) }}" class="text-tone-deep hover:underline">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline ml-4" onsubmit="return confirm('Delete this item?')">
                            @csrf @method('DELETE')
                            <button class="text-pop-deep hover:underline uppercase tracking-widest font-bold">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-10 text-center uppercase tracking-widest text-xs text-brand/60">No items uploaded yet</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
