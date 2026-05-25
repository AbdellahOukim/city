@php
    $cartProduct = [
        'id' => $product->id,
        'name' => $product->name,
        'sku' => $product->sku,
        'price' => (float) $product->price,
        'image' => $product->imageUrl(),
        'spec' => $product->short_description,
    ];
    $isNew = strtolower($product->tag ?? '') === 'nouveau';
@endphp
<article class="card" onclick="window.location='{{ route('products.show', $product) }}'">
    <div class="card-media">
        @if($product->tag)
            <span class="badge {{ $isNew ? 'new' : '' }}">{{ $product->tag }}</span>
        @endif
        <button class="fav" aria-label="Favori" onclick="event.stopPropagation();this.classList.toggle('on')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 1 0-7.8 7.8l8.8 8.8 8.8-8.8a5.5 5.5 0 0 0 0-7.8Z"/></svg>
        </button>
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
    </div>
    <div class="card-meta">
        <span>{{ $product->sku }}</span>
        <span>{{ $product->category?->name }}</span>
    </div>
    <div class="card-title">{{ $product->name }}</div>
    <div class="card-spec">{{ $product->short_description }}</div>
    <div class="card-foot">
        <div class="price">
            <span class="amt">${{ number_format((float) $product->price, 0) }}</span>
            @if($product->old_price)
                <span class="old">${{ number_format((float) $product->old_price, 0) }}</span>
            @endif
        </div>
        <button class="add" aria-label="Ajouter au panier" onclick="event.stopPropagation();addProductToCart(@js($cartProduct))">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        </button>
    </div>
</article>
