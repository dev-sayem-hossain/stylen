<div class="row">
    @php $isFirst = true; @endphp

    @foreach($products as $product)
            @php
                $galleryImages = $product->productImage ? json_decode($product->productImage->gallery_image, true) : [];
                $firstGalleryImage = count($galleryImages) > 0
                    ? asset('storage/' . $galleryImages[0])
                    : asset('storage/' . $product->productImage->featured_image);

                $featuredImage = $product->productImage
                    ? asset('storage/' . $product->productImage->featured_image)
                    : asset('images/default-product.png');
            @endphp

            <div class="col-lg-4 col-6">
                <div class="product mb-4">
                    <div class="product_image">
                        <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                            <img src="{{ $featuredImage }}" alt="{{ $product->slug }}" width="400" height="500"
                                class="img-fluid" loading="{{ $isFirst ? 'eager' : 'lazy' }}"
                                fetchpriority="{{ $isFirst ? 'high' : 'auto' }}" decoding="async">
                        </a>

                        <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                            <img src="{{ $firstGalleryImage }}" alt="{{ $product->slug }}" width="400" height="500"
                                class="img-fluid" loading="lazy" decoding="async">
                        </a>
                    </div>

                    @php
                        $validCssColors = [
                            'black', 'white', 'red', 'green', 'blue', 'yellow', 'pink', 'gray',
                            'purple', 'orange', 'brown', 'cyan', 'magenta', 'lime', 'teal', 'navy',
                            'maroon', 'olive'
                        ];

                        // Manual fallback map for uncommon colors
                        $approximateColorMap = [
                            'bottle green' => 'green',
                            'sky blue' => 'cyan',
                            'off white' => 'white',
                            'cream' => 'beige',
                            'charcoal' => 'gray',
                            'peach' => 'orange',
                            'wine' => 'maroon',
                            'mint' => 'lime',
                            'lavender' => 'purple',
                            'sea green' => 'teal',
                            'baby pink' => 'pink',
                            'ash' => 'gray',
                            'naviblue' => 'navy',
                            'coffee' => 'brown',
                            'sea blue' => 'blue',
                        ];

                        $uniqueColors = $product->productVariants
                            ->pluck('color')
                            ->unique()
                            ->filter()
                            ->map(function ($color) use ($validCssColors, $approximateColorMap) {
                                $name = strtolower(trim($color->name));

                                $css = '#ccc'; // default fallback
                                if (in_array($name, $validCssColors)) {
                                    $css = $name;
                                } elseif (isset($approximateColorMap[$name])) {
                                    $css = $approximateColorMap[$name];
                                }

                                return [
                                    'name' => $name,
                                    'css' => $css,
                                ];
                            })
                            ->values();
                    @endphp

                    <div class="product_details">
                        <h4>{{ Str::limit($product->name, 23)}}</h4>
                        <p>TK. {{ $product->selling_price }} <span>TK. {{ $product->price }}</span></p>
                        <div class="colors-container d-flex justify-content-start mb-2">
                            @if(count($uniqueColors) > 1)
                            @foreach($uniqueColors as $color)
                                <div class="color ms-2" title="{{ ucfirst($color['name']) }}"
                                    style="background:{{ $color['css'] }}; width: 20px; height: 20px; border-radius: 50%; border: 1px solid #ddd;">
                                </div>
                            @endforeach
                            @endif

                </div>
                <div class="button d-lg-flex justify-content-center">
                    <a href="{{ route('product.details', $product->slug) }}" class="open_quick_view"
                        style="color: #fff; background: #BB9B82;">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        </div>

        @php $isFirst = false; @endphp
    @endforeach
</div>