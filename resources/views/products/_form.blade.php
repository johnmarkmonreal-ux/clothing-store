{{-- Shared by create + edit. $product is only set when editing. --}}
@php
    $editing = isset($product);
    $in = 'w-full border-b-2 border-brand bg-transparent py-2 focus:outline-none focus:border-pop';
    $lb = 'uppercase text-xs tracking-widest font-bold';
@endphp
<div class="grid sm:grid-cols-2 gap-x-6 gap-y-5">
    <div class="sm:col-span-2">
        <label class="{{ $lb }}">Item Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required autofocus class="{{ $in }}">
    </div>

    <div>
        <label class="{{ $lb }}">Category</label>
        <select name="category_id" class="{{ $in }}">
            <option value="">— choose —</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? session('last_category')) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="{{ $lb }}">…or a new category</label>
        <input type="text" name="new_category" value="{{ old('new_category') }}" placeholder="e.g. T-Shirts" class="{{ $in }}">
    </div>

    <div>
        <label class="{{ $lb }}">Price (₱)</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" required class="{{ $in }}">
    </div>
    <div>
        <label class="{{ $lb }}">Stock</label>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? '') }}" required class="{{ $in }}">
    </div>

    <div class="sm:col-span-2">
        <label class="{{ $lb }}">Size</label>
        <div class="flex flex-wrap gap-2 mt-2">
            @foreach(['XS','S','M','L','XL','XXL','One Size'] as $s)
                <label class="cursor-pointer">
                    <input type="radio" name="size" value="{{ $s }}" required class="peer sr-only" @checked(old('size', $product->size ?? '') == $s)>
                    <span class="block border-2 border-brand px-4 py-1 text-sm font-bold peer-checked:bg-brand peer-checked:text-white hover:bg-tone-soft peer-checked:hover:bg-brand">{{ $s }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="{{ $lb }}">Short note <span class="normal-case tracking-normal font-normal text-brand/60">(optional)</span></label>
        <input type="text" name="description" maxlength="500" value="{{ old('description', $product->description ?? '') }}" class="{{ $in }}">
    </div>

    <div class="sm:col-span-2">
        <label class="{{ $lb }}">Picture {{ $editing ? '(leave empty to keep the current one)' : '' }}</label>
        <div class="flex items-center gap-4 mt-2">
            <img id="preview" src="{{ $editing ? $product->image_url : '' }}" alt=""
                 class="w-24 h-32 object-cover border-2 border-brand bg-tone-soft {{ $editing ? '' : 'hidden' }}">
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }}
                   onchange="const p=document.getElementById('preview'); p.src=URL.createObjectURL(this.files[0]); p.classList.remove('hidden');"
                   class="flex-1 border-2 border-dashed border-tone px-3 py-3 bg-white text-sm">
        </div>
    </div>
</div>
