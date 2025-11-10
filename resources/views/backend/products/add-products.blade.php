@extends('layouts.backendlayout')
@section('title', 'Add Product')
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('backend/assets/css/filepond.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/filepond-plugin-image-preview.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/rte_theme_default.css') }}" rel="stylesheet">
    <style>
        #featuredImagePreview img,
        #galleryImagesPreview img {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 2px;
        }

        .filepond--list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            /* ফাঁকা রাখবে */
        }

        .filepond--item {
            width: 200px !important;
            /* preview box width */
        }
    </style>
@endsection
@section('backend')
    <div class="container mt-2">
        <div class="card">
            <form action="{{ route('backend.product.store') }}" method="POST" enctype="multipart/form-data" id="pform">
                    @csrf
                <div class="card-header">
                    <div class="row">
                        <div class="col-lg-6">
                            <h2>Add New Product</h2>
                        </div>
                        <div class="col-lg-6 text-end">
                            <button type="submit" class="btn btn-primary mt-3">Save Product</button>
                        </div>
                    </div>
                </div>
                <div class="card-body" id="productForm">

                    <!-- Name & Slug -->
                    <div class="row">
                        <div class="col-lg-6">
                            <label>Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="productName" class="form-control"
                                value="{{ old('name') }}">
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <label>Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" id="slug" class="form-control" readonly
                                value="{{ old('slug') }}">
                            @error('slug')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Category & Subcategory -->
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Category <span class='text-danger'>*</span></label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <label>Subcategory</label>
                            <select name="subcategory_id" id="subcategory_id" class="form-control">
                                <option value="">Select Subcategory</option>
                            </select>
                            @error('subcategory_id')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Price</label>
                            <input type="number" name="price" step="0.01" class="form-control"
                                value="{{ old('price') }}">
                            @error('price')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-lg-6">
                            <label>Selling Price</label>
                            <input type="number" name="selling_price" step="0.01" class="form-control"
                                value="{{ old('selling_price') }}">
                            @error('selling_price')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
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

                    <!-- Sizes and Colors -->
                    <div class="form-group mt-3">
                        <label><strong>Sizes</strong></label>
                        <select name="sizes[]" id="size-select" class="form-control" multiple>
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}" data-name="{{ $size->name }}">{{ $size->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sizes')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label><strong>Colors</strong></label>
                        <select name="colors[]" id="color-select" class="form-control" multiple>
                            @foreach ($colors as $color)
                                <option value="{{ $color->id }}" data-name="{{ $color->name }}">{{ $color->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('colors')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Images -->
                    <!-- Featured Image -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mt-3">
                                <label>Featured Image</label>
                                <input type="file" name="featured_image" id="featuredImageInput" class="file-pond1"
                                    accept="image/*" value="{{ old('featured_image') }}">
                                <div id="featuredImagePreview" class="mt-2"></div>
                                @error('featured_image')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <!-- Gallery Images -->
                        <div class="col-lg-6">
                            <div class="form-group mt-3">
                                <label>Gallery Images</label>
                                <input type="file" name="gallery_images[]" id="galleryImagesInput" class="file-pond2"
                                    multiple accept="image/*" max="3" value="{{ old('gallery_images') }}">
                                <small class="text-muted">You can upload up to 3 images.</small>
                                <div id="galleryImagesPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                @error('gallery_images')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Variation Section -->
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                        <h4>Variations</h4>
                        <button type="button" id="add-variant-btn" class="btn btn-success btn-sm">Add Variant</button>
                    </div>
                    <div id="variation-container"></div>
            </form>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('backend/assets/js/filepond.js') }}"></script>
    <script src="{{ asset('backend/assets/js/filepond.jquery.js') }}"></script>
    <script src="{{ asset('backend/assets/js/filepond-plugin-image-preview.js') }}"></script>
    <script src="{{ asset('backend/assets/js/rte.js') }}"></script>

    <script>
        FilePond.registerPlugin(FilePondPluginImagePreview);
        
        let editor1 = new RichTextEditor("#descriptionEditor");
        

        // Insert template HTML into editor1 when selected
        $('#templateSelector').on('change', function () {
          const html = $(this).find(':selected').data('html');
        
          if (html && editor1) {
            editor1.insertHTML(html); // insert without replacing
            $(this).val(''); 
            }
        });
        
        $('#pform').on('submit', function () {
            $('#description').val(editor1.getHTML()); // ei line correct
        });

        
  
        $('.file-pond1,.file-pond2').filepond({
            storeAsFile: true,
            allowReorder: true,
            maxFiles: 6,
        });

        $('#size-select, #color-select, #category_id, #subcategory_id').select2();



        $('#category_id').on('change', function() {
            let categoryID = $(this).val();
            if (categoryID) {
                $.get("{{ url('backend/dashboard/products/get-subcategories') }}/" + categoryID, function(data) {
                    $('#subcategory_id').empty().append('<option value="">Select Subcategory</option>');
                    data.forEach(sub => {
                        $('#subcategory_id').append(
                            `<option value="${sub.id}">${sub.name}</option>`);
                    });
                });
            }
        });

        $('#productName').on('input', function() {
            $.get("{{ route('backend.product.slug.generateUnique') }}", {
                name: $(this).val()
            }, function(res) {
                $('#slug').val(res.slug);
            });
        });

        // Generate variations from selected sizes and colors
        function generateVariations() {
            const sizes = $('#size-select').find('option:selected');
            const colors = $('#color-select').find('option:selected');
            const $container = $('#variation-container');
            $container.empty();

            colors.each(function() {
                const colorId = $(this).val(),
                    colorName = $(this).data('name');
                sizes.each(function() {
                    const sizeId = $(this).val(),
                        sizeName = $(this).data('name');
                    const key = `variation_${colorId}_${sizeId}`;
                    const html = createVariantCardHtml(colorId, colorName, sizeId, sizeName, key);
                    $container.append(html);
                });
            });
        }

        // Create variant card HTML snippet
        function createVariantCardHtml(colorId = '', colorName = '', sizeId = '', sizeName = '', id = '') {
            return `
                        <div class="card mb-3 p-3 position-relative" id="${id}">
                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 remove-variant-btn" title="Remove Variant">&times;</button>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>Color</label>
                                    <select name="variations[${id}][color_id]" value='{{ old('variations[${id}][color_id]') }}' class="form-control variant-color-select" required>
                                        <option value="">Select Color</option>
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}" ${colorId == {{ $color->id }} ? 'selected' : ''}>{{ $color->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label>Size</label>
                                    <select name="variations[${id}][size_id]" value='{{ old('variations[${id}][size_id]') }}' class="form-control variant-size-select" required>
                                        <option value="">Select Size</option>
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}" ${sizeId == {{ $size->id }} ? 'selected' : ''}>{{ $size->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Color Image <span class='text-danger'>*</span></label>
                                    <input type="file" name="variations[${id}][color_image]" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-2">
                                    <label>Price</label>
                                    <input type="number" name="variations[${id}][price]" value='{{ old('variations[${id}][price]') }}' class="form-control" step="0.01">
                                </div>
                                <div class="col-md-2">
                                    <label>Selling Price</label>
                                    <input type="number" name="variations[${id}][selling_price]" value='{{ old('variations[${id}][selling_price]') }}' class="form-control" step="0.01">
                                </div>
                                <div class="col-md-2">
                                    <label>Stock <span class='text-danger'>*</span></label>
                                    <input type="number" name="variations[${id}][stock]" class="form-control" value='{{ old('variations[${id}][stock]') }}'>
                                </div>
                                <div class="col-md-2">
                                    <label>SKU</label>
                                    <input type="text" name="variations[${id}][sku]" value='{{ old('variations[${id}][sku]') }}' class="form-control">
                                </div>
                            </div>
                        </div>`;
        }

        // When size or color select changes, regenerate all variants
        $('#size-select, #color-select').on('change', generateVariations);

        // Add new empty variant when clicking "Add Variant"
        $('#add-variant-btn').on('click', function() {
            const uniqueId = 'variant_' + Date.now();
            const newVariantHtml = createVariantCardHtml('', '', '', '', uniqueId);
            $('#variation-container').append(newVariantHtml);
        });

        // Remove variant card on clicking remove button (event delegation)
        $('#variation-container').on('click', '.remove-variant-btn', function() {
            $(this).closest('.card').remove();
        });

        function previewFeaturedImage(input) {
            const preview = $('#featuredImagePreview');
            preview.empty();
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.append(`<img src="${e.target.result}" alt="Featured Image Preview">`);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewGalleryImages(input) {
            const preview = $('#galleryImagesPreview');
            preview.empty();
            if (input.files) {
                if (input.files.length > 4) {
                    alert('You can upload a maximum of 4 images.');
                    input.value = ''; // Clear the input
                    return;
                }
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.append(`<img src="${e.target.result}" alt="Gallery Image Preview">`);
                    }
                    reader.readAsDataURL(file);
                });
            }
        }


        // Bind change events to inputs
        $('#featuredImageInput').on('change', function() {
            previewFeaturedImage(this);
        });

        $('#galleryImagesInput').on('change', function() {
            previewGalleryImages(this);
        });
    </script>
    @include('layouts.sweet_success')
@endpush
