<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Midnight Denim Co.')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: {
            colors: {
                brand: { DEFAULT: '#222222', dark: '#151515', deep: '#0b0b0b', light: '#d6d6d6' },
                tone: { DEFAULT: '#5b86b5', soft: '#e4edf6', deep: '#2d5a8c' },
                pop: { DEFAULT: '#ff7a59', soft: '#ffe1d9', deep: '#d9482b' },
                paper: '#f6f6f3'
            },
            fontFamily: { display: ['"Playfair Display"', 'serif'], body: ['"DM Sans"', 'system-ui', 'sans-serif'] }
        } } }
    </script>
    <style>
        /* subtle denim weave */
        body { background-color: #f6f6f3;
               background-image: repeating-linear-gradient(0deg, rgba(45,90,140,.04) 0 1px, transparent 1px 4px),
                                 repeating-linear-gradient(90deg, rgba(45,90,140,.04) 0 1px, transparent 1px 4px); }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .marquee { display: inline-block; white-space: nowrap; animation: marquee 30s linear infinite; }
    </style>
</head>
<body class="font-body text-brand min-h-screen">
    {{-- scrolling announcement bar --}}
    <div class="bg-brand text-white text-xs uppercase tracking-[.25em] py-2 overflow-hidden">
        <div class="marquee">
            <span>Everyday essentials &nbsp;✕&nbsp; Black &nbsp;✕&nbsp; Denim Blue &nbsp;✕&nbsp; Crisp Whites &nbsp;✕&nbsp; Easy Neutrals &nbsp;✕&nbsp; A Pop of Color &nbsp;✕&nbsp; </span>
            <span>Everyday essentials &nbsp;✕&nbsp; Black &nbsp;✕&nbsp; Denim Blue &nbsp;✕&nbsp; Crisp Whites &nbsp;✕&nbsp; Easy Neutrals &nbsp;✕&nbsp; A Pop of Color &nbsp;✕&nbsp; </span>
        </div>
    </div>

    {{-- centered wordmark header --}}
    <header class="text-center pt-8 pb-4">
        <a href="{{ route('products.index') }}" class="font-display font-black text-4xl sm:text-5xl tracking-tight">
            Midnight <span class="italic text-tone-deep">Denim</span> Co.
        </a>
        <p class="text-[11px] uppercase tracking-[.4em] text-brand/60 mt-1">Everyday clothing &middot; Est. daily</p>
        <nav class="mt-5 border-y-2 border-brand flex justify-center gap-8 py-3 text-sm uppercase tracking-[.2em] font-bold">
            <a href="{{ route('products.index') }}" class="hover:text-pop-deep">Shop</a>
            <a href="{{ route('products.create') }}" class="hover:text-pop-deep">Add Item</a>
            <a href="{{ route('products.manage') }}" class="hover:text-pop-deep">Manage</a>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 px-4 py-3 bg-brand text-white font-bold text-sm uppercase tracking-widest">✓ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-6 px-4 py-3 border-2 border-pop bg-pop-soft text-pop-deep text-sm">
                <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-tone-deep text-white mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8 flex flex-wrap justify-between gap-4 text-xs uppercase tracking-[.25em]">
            <span class="font-display italic normal-case tracking-normal text-xl">Midnight Denim Co.</span>
            <span>Dress it up &middot; Keep it low-key &middot; Make it yours</span>
        </div>
    </footer>
</body>
</html>
