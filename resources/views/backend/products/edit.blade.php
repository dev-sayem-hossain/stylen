@extends('layouts.backendlayout')
@section('title', 'Edit Product')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
<link href="{{ asset('backend/assets/css/rte_theme_default.css') }}" rel="stylesheet">
@endsection
@section('backend')
<div class="container mt-4">
    <h3>Edit Product - {{ $product->name }}</h3>

    <form method="POST" action="{{ route('backend.product.update', $product->id) }}" enctype="multipart/form-data" id="productForm">
        @csrf
        @method('PATCH')

        <!-- Basic Product Info -->
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="subcategory_id" class="form-label">Subcategory</label>
            <select name="subcategory_id" id="subcategory_id" class="form-select">
                <option value="">-- Select Subcategory --</option>
                @foreach($subcategories as $subcategory)
                <option value="{{ $subcategory->id }}" {{ old('subcategory_id', $product->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                    {{ $subcategory->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="price" class="form-label">Price (৳)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="col-md-6">
                <label for="selling_price" class="form-label">Selling Price (৳)</label>
                <input type="number" name="selling_price" id="selling_price" value="{{ old('selling_price', $product->selling_price) }}" class="form-control" min="0" step="0.01" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <input type="hidden" name="status" value="0">
            <input type="checkbox" name="status" value="1" {{ $product->status ? 'checked' : '' }}>

        </div>



        <div class="form-group mt-3">
            <label>Description</label>
            
            <div class="mb-2">
              <label for="templateSelector" class="form-label">Insert Template</label>
              <select id="templateSelector" class="form-select">
                <option value="">-- Select Template --</option>
<option value="about" data-html="&lt;img width='50%' src=&quot;https://stylen.com.bd/public/download.png&quot; alt=&quot;image&quot;&gt;
&lt;p&gt;&lt;strong&gt;About the Category&lt;/strong&gt;&lt;/p&gt;
&lt;p&gt;Elevate your wardrobe with our Premium Drop-Shoulder T-Shirt — a refined essential designed for comfort, structure,
and street-ready aesthetics. Made from a high-quality Lycra cotton blend (95% Cotton, 5% Spandex), this tee offers
the ideal balance of softness, stretch, and durability. Crafted using 200+ GSM heavyweight fabric, it delivers a
substantial, premium feel that holds its shape and resists wear over time — perfect for those who value both quality
and style.&lt;/p&gt;
&lt;br&gt;&lt;br&gt;
&lt;p&gt;&lt;strong&gt;Product Specifications:&lt;/strong&gt;&lt;/p&gt;
&lt;ul&gt;
    &lt;li&gt;&lt;p&gt;&lt;strong&gt;Premium Lycra Cotton Fabric:&lt;/strong&gt; Crafted with premium cotton that’s lightweight yet durable. (95% Cotton, 5% Spandex)&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;&lt;strong&gt;Lightweight Fabric with 200+ GSM:&lt;/strong&gt; A balance between durability and comfort, ideal for warm weather.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;&lt;strong&gt;Relaxed Drop Shoulder Design:&lt;/strong&gt; A modern drop-shoulder cut for a stylish, laid-back vibe.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;&lt;strong&gt;Soft Ribbed Collar &amp; Cuffs:&lt;/strong&gt; Lycra ribbed details add durability and maintain the perfect fit, ensuring all-day comfort.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;&lt;strong&gt;Breathable and Moisture-Wicking:&lt;/strong&gt; The fabric ensures proper airflow and keeps you cool by absorbing and removing moisture.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;&lt;strong&gt;Skin-Friendly and Comfortable:&lt;/strong&gt; Made with breathable, soft cotton to prevent irritation even after long hours of wear.&lt;/p&gt;&lt;/li&gt;
&lt;/ul&gt;
&lt;br&gt;&lt;br&gt;
&lt;p&gt;&lt;strong&gt;Care Instruction:&lt;/strong&gt;&lt;/p&gt;
&lt;ul&gt;
    &lt;li&gt;&lt;p&gt;Machine Wash Cold&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Do Not Bleach&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Do Not Soak&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Tumble Dry Low&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Wash Separately&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Warm Iron&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Do Not Dry Clean&lt;/p&gt;&lt;/li&gt;
&lt;/ul&gt;
&lt;p&gt;Designed for comfort. Built to last. Styled to stand out. Experience unmatched quality in the simplicity of solids.&lt;/p&gt;">
    Description Template
</option>

              </select>
            </div>


        
            <!-- RTE Editor container -->
            <div id="descriptionEditor"></div>
        
            <!-- Hidden input to submit the editor content -->
            <input type="hidden" name="description" id="description">

        </div>

        <!-- Featured Image -->
        <div class="mb-3">
            <label for="featured_image" class="form-label">Featured Image</label><br>
            @if($product->productImage && $product->productImage->featured_image)
            <img src="{{ asset('storage/' . $product->productImage->featured_image) }}" alt="Featured Image" style="width:120px; height:auto; margin-bottom:10px;">
            @endif
            <input type="file" name="featured_image" id="featured_image" class="file-pond3" accept="image/*">
            <small class="text-muted">Upload to replace existing featured image.</small>
        </div>

        <!-- Gallery Images -->
        <div class="mb-3">
            <label for="gallery_images" class="form-label">Gallery Images</label><br>
            @php
            $galleryImages = $product->productImage->gallery_image;

            if (is_string($galleryImages)) {
            $galleryImages = json_decode($galleryImages, true);
            }
            @endphp

            @if(!empty($galleryImages) && is_array($galleryImages))
            @foreach($galleryImages as $galleryImage)
            <img src="{{ asset('storage/' . $galleryImage) }}" alt="Gallery Image" style="width:80px; height:auto; margin-right:5px; margin-bottom:5px;">
            @endforeach
            @endif
            <input type="file" name="gallery_images[]" id="gallery_images" multiple class="file-pond2" accept="image/*">
            <small class="text-muted">You can upload up to 3 images.</small>
            <small class="text-muted">Upload to add more gallery images.</small>
        </div>

        <hr>

        <!-- Variants Section -->
        <h5>Product Variants</h5>

        <div id="variants-wrapper">
            @foreach(old('variants', $product->productVariants) as $index => $variant)
            <div class="variant-item border rounded p-3 mb-3" data-index="{{ $index }}">
                <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id ?? '' }}">

                <div class="row mb-2">
                    <div class="col-md-3">
                        <label class="form-label">Color</label>
                        <select name="variants[{{ $index }}][color_id]" class="form-select" required>
                            <option value="">-- Select Color --</option>
                            @foreach($colors as $color)
                            <option value="{{ $color->id }}" {{ (old("variants.$index.color_id") ?? $variant->color_id) == $color->id ? 'selected' : '' }}>
                                {{ $color->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Size</label>
                        <select name="variants[{{ $index }}][size_id]" class="form-select" required>
                            <option value="">-- Select Size --</option>
                            @foreach($sizes as $size)
                            <option value="{{ $size->id }}" {{ (old("variants.$index.size_id") ?? $variant->size_id) == $size->id ? 'selected' : '' }}>
                                {{ $size->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Price (৳)</label>
                        <input type="number" name="variants[{{ $index }}][price]" value="{{ old("variants.$index.price") ?? $variant->price }}" class="form-control" min="0" step="0.01">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Selling Price (৳)</label>
                        <input type="number" name="variants[{{ $index }}][selling_price]" value="{{ old("variants.$index.selling_price") ?? $variant->selling_price }}" class="form-control" min="0" step="0.01">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" name="variants[{{ $index }}][stock]" value="{{ old("variants.$index.stock") ?? $variant->stock }}" class="form-control" min="0" required>
                    </div>
                </div>

                <div class="row mb-2 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label">SKU</label>
                        <input type="text" name="variants[{{ $index }}][sku]" value="{{ old("variants.$index.sku") ?? $variant->sku }}" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Variant Color Image</label><br>
                        @if(!empty($variant->color_image))
                        <img src="{{ asset('storage/' . $variant->color_image) }}" alt="Color Image" style="width:70px; height:auto; margin-bottom:5px;">
                        @endif
                        <input type="file" name="variants[{{ $index }}][color_image]" class="file-pond1" accept="image/*">
                        <input type="hidden" name="variants[{{ $index }}][existing_color_image]" value="{{ $variant->color_image ?? '' }}">
                        <small class="text-muted">Upload to replace color image.</small>
                    </div>
                </div>

                <button type="button" class="btn btn-danger btn-sm remove-variant-btn">Remove Variant</button>
            </div>
            @endforeach
        </div>

        <button type="button" id="add-variant-btn" class="btn btn-success">+ Add Variant</button>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('backend.product.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<!-- Hidden template for new variants -->
<div id="variant-template" class="d-none">
    <div class="variant-item border rounded p-3 mb-3" data-index="__INDEX__">
        <input type="hidden" name="variants[__INDEX__][id]" value="">

        <div class="row mb-2">
            <div class="col-md-3">
                <label class="form-label">Color <span class="text-danger">*</span></label>
                <select name="variants[__INDEX__][color_id]" class="form-select" required>
                    <option value="">-- Select Color --</option>
                    @foreach($colors as $color)
                    <option value="{{ $color->id }}">{{ $color->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Size <span class="text-danger">*</span></label>
                <select name="variants[__INDEX__][size_id]" class="form-select" required>
                    <option value="">-- Select Size --</option>
                    @foreach($sizes as $size)
                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Price (৳)</label>
                <input type="number" name="variants[__INDEX__][price]" class="form-control" min="0" step="0.01">
            </div>

            <div class="col-md-2">
                <label class="form-label">Selling Price (৳)</label>
                <input type="number" name="variants[__INDEX__][selling_price]" class="form-control" min="0" step="0.01">
            </div>

            <div class="col-md-2">
                <label class="form-label">Stock <span class="text-danger">*</span></label>
                <input type="number" name="variants[__INDEX__][stock]" class="form-control" min="0" required>
            </div>
        </div>

        <div class="row mb-2 align-items-center">
            <div class="col-md-6">
                <label class="form-label">SKU</label>
                <input type="text" name="variants[__INDEX__][sku]" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Variant Color Image <span class="text-danger">*</span></label><br>
                <input type="file" name="variants[__INDEX__][color_image]" class="form-control" accept="image/*">
                <input type="hidden" name="variants[__INDEX__][existing_color_image]" value="">
                <small class="text-muted">Upload color image.</small>
            </div>
        </div>

        <button type="button" class="btn btn-danger btn-sm remove-variant-btn">Remove Variant</button>
    </div>
</div>

@include('layouts.sweet_success')
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('backend/assets/js/filepond.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond.jquery.js') }}"></script>
<script src="{{ asset('backend/assets/js/filepond-plugin-image-preview.js') }}"></script>
<script src="{{ asset('backend/assets/js/rte.js') }}"></script>
<script>
    $(document).ready(function() {
        FilePond.registerPlugin(FilePondPluginImagePreview);
        let editor1 = new RichTextEditor("#descriptionEditor");
        
        // Set old content (if any)
        var oldHtml = {!! json_encode(old('description', $product->description)) !!};
        editor1.setHTML(oldHtml);
        
        // Sync on submit
        $('#productForm').on('submit', function () {
            let htmlContent = editor1.getHTML();
            $('#description').val(htmlContent);
        });
        
// Insert template HTML into editor1 when selected
$('#templateSelector').on('change', function () {
  const html = $(this).find(':selected').data('html');

  if (html && editor1) {
    editor1.insertHTML(html); // insert without replacing
    $(this).val(''); // reset dropdown after insert
  }
});


        $('.file-pond1,.file-pond2, .file-pond3').filepond({
            storeAsFile: true,
            allowReorder: true,
            maxFiles: 6,
        });

        // Load subcategories via AJAX when category changes
        $('#category_id').on('change', function() {
            let categoryId = $(this).val();

            $.ajax({
                url: `/backend/dashboard/products/get-subcategories/${categoryId}`, // Pass categoryId here
                method: 'GET',
                success: function(data) {
                    // Populate subcategory select here
                }
            });
        });
        $('#category_id').on('change', function() {
            let categoryID = $(this).val();
            $.get("{{ url('backend/dashboard/products/get-subcategories') }}/" + categoryID, function(data) {
                $('#subcategory_id').empty().append('<option value="">Select Subcategory</option>');
                data.forEach(sub => $('#subcategory_id').append(`<option value="${sub.id}">${sub.name}</option>`));
            });
        });


        // Limit the number of gallery images
        $('#gallery_images').on('change', function() {
            if (this.files.length > 4) {
                alert('You can upload a maximum of 4 images.');
                this.value = ''; // Clear the input
            }
        });

        // Dynamic Variant Adding/Removing
        // Dynamic Variant Adding/Removing
        let variantIndex = $('#variants-wrapper .variant-item').length || 0;

        $('#add-variant-btn').click(function() {
            let template = $('#variant-template').html();
            template = template.replace(/__INDEX__/g, variantIndex);
            $('#variants-wrapper').append(template);
            variantIndex++;
        });

        // Remove variant block on click
        $('#variants-wrapper').on('click', '.remove-variant-btn', function() {
            $(this).closest('.variant-item').remove();
        });

        

    });
</script>
@endpush