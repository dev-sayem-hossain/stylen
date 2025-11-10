@forelse($wishlists as $wishlist)
<div class="wishlist-item d-flex align-items-center justify-content-between">
    <div class="row align-items-center">
        <div class="col-5" width="100px" height="100px">
            <img src="{{ asset('storage/' . $wishlist->product->firstImage->featured_image) }}" alt="{{ $wishlist->product->name }}" class="img-fluid">
        </div>
        <div class="col-7">
            <h5>{{ $wishlist->product->name }}</h5>
            <div class="price">
                <span class="new">Tk. {{ $wishlist->product->selling_price }}</span>
                <span class="old">Tk.{{ $wishlist->product->price }}</span>
            </div>
            <button class="add-to-cart-btn" data-product-id="{{ $wishlist->product->id }}">Add To Cart</button>

        </div>
    </div>
    <button class="remove-wishlist-item" data-id="{{ $wishlist->id }}">
        <iconify-icon icon="material-symbols:close"></iconify-icon>
    </button>
</div>
@empty
<h4 class="text-center">Wish List Empty</h4>
@endforelse