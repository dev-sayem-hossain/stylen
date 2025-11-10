<?php

namespace App\Http\Controllers\Backend;

use App\Models\Size;
use App\Models\Color;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->with(['category', 'subcategory', 'productVariants', 'productImage'])->paginate(10);
        return view('backend.products.products', compact('products'));
    }

    public function addProduct()
    {
        $categories = Category::where('status', '=', true)->get();
        $colors = Color::where('status', '=', true)->get();
        $sizes = Size::where('status', '=', true)->get();
        return view('backend.products.add-products', compact('categories', 'sizes', 'colors'));
    }
    // Ajax to get subcategories based on category
    public function getSubcategories($id)
    {
        $subcategories = SubCategory::where('category_id', $id)->select('id', 'name')->get();
        return response()->json($subcategories);
    }


    // Ajax to check if slug exists
    public function checkSlug(Request $request)
    {
        $slug = $request->slug;
        $exists = Product::where('slug', $slug)->exists();
        return response()->json(['exists' => $exists]);
    }

    // Ajax to generate unique slug based on product name
    public function generateUniqueSlug(Request $request)
    {
        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        return response()->json(['slug' => $slug]);
    }

    // Store product    
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:products,slug',
            'category_id' => 'required',
            'subcategory_id' => 'nullable',
            'featured_image' => 'required|image|mimes:webp',
            'gallery_images.*' => 'nullable|image|mimes:webp',
            'color_image.*' => 'required|image|mimes:webp',
        ]);
        // Create the product
        $product = Product::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id ?? null,
            'price' => $request->price,
            'selling_price' => $request->selling_price,
            'description' => $request->description,
        ]);

        // Upload featured image
        $featuredImagePath = $request->file('featured_image')->store('products/featured', 'public');

        // Upload gallery images
        $galleryImages = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $path = $image->store('products/gallery', 'public');
                $galleryImages[] = $path;
            }
        }

        // Save product image
        ProductImage::create([
            'product_id' => $product->id,
            'featured_image' => $featuredImagePath,
            'gallery_image' => json_encode($galleryImages),
        ]);

        // Handle product variants
        if ($request->has('variations')) {
            foreach ($request->variations as $variantData) {
                if (
                    !is_array($variantData) ||
                    !isset($variantData['color_id']) ||
                    !isset($variantData['size_id'])
                ) {
                    continue;
                }

                $variant = new ProductVariant();
                $variant->product_id = $product->id;
                $variant->color_id = (int) $variantData['color_id'];
                $variant->size_id = (int) $variantData['size_id'];
                $variant->price = $variantData['price'] ?? $request->price; 
                $variant->selling_price = $variantData['selling_price'] ?? $request->selling_price; 
                $variant->stock = $variantData['stock'];
                $variant->sku = $variantData['sku'];

                // Handle color image upload
                if (isset($variantData['color_image']) && $variantData['color_image'] instanceof UploadedFile) {
                    $colorImagePath = $variantData['color_image']->store('products/variant_colors', 'public');
                    $variant->color_image = $colorImagePath;
                }

                $variant->save();
            }
        }

        return redirect()->route('backend.product.index')->with('success', 'Product created successfully!');
    }




    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = !$product->status;
        $product->save();

        return redirect()->back()->with('success', 'Product status updated!');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'subcategory', 'productVariants', 'productImage', 'gallery_image'])->findOrFail($id);
        return view('backend.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::with(['category', 'subcategory', 'productImages', 'productVariants'])->findOrFail($id);
        $categories = Category::where('status', '=', true)->get();
        $subcategories = Subcategory::where('category_id', $product->category_id)->get();
        $colors = Color::where('status', '=', true)->get();
        ;   // Make sure you have this model
        $sizes = Size::where('status', '=', true)->get();

        return view('backend.products.edit', compact('product', 'categories', 'subcategories', 'colors', 'sizes'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::with('productImage', 'productVariants')->findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'price' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric',
            'status' => 'required|boolean',
            'featured_image' => 'nullable|image|mimes:webp',
            'gallery_images.*' => 'nullable|image|mimes:webp',
        ]);
    
        $validated['slug'] = Str::slug($validated['name']);
    
        $product->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'],
            'price' => $validated['price'],
            'selling_price' => $validated['selling_price'],
            'status' => $validated['status'],
            'description' => $request->description,
        ]);
    
        // Featured Image
        if ($request->hasFile('featured_image')) {
            if ($product->productImage && $product->productImage->featured_image) {
                Storage::disk('public')->delete($product->productImage->featured_image);
            }
    
            $featuredPath = $request->file('featured_image')->store('products/featured', 'public');
    
            $productImage = $product->productImage ?? new ProductImage(['product_id' => $product->id]);
            $productImage->featured_image = $featuredPath;
            $productImage->save();
        }
    
        // Gallery Images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $path = $image->store('products/gallery', 'public');
                $galleryPaths[] = $path;
            }
    
            $productImage = $product->productImage ?? new ProductImage(['product_id' => $product->id]);
            $existingGallery = json_decode($productImage->gallery_image ?? '[]', true);
            $productImage->gallery_image = json_encode(array_merge($existingGallery, $galleryPaths));
            $productImage->save();
        }
    
        // === Handle product variants ===
        $variantData = $request->input('variants', []);
        $existingIds = [];
    
        foreach ($variantData as $index => $variant) {
            if (
                !isset($variant['color_id']) ||
                !isset($variant['size_id']) ||
                !isset($variant['stock'])
            ) {
                continue;
            }
    
            $variantImage = $request->file("variants.$index.color_image");
    
            if (!empty($variant['id'])) {
                $variantModel = ProductVariant::find($variant['id']);
                if ($variantModel) {
                    $variantModel->update([
                        'color_id' => $variant['color_id'],
                        'size_id' => $variant['size_id'],
                        'price' => $variant['price'] ?? $request->price,
                        'selling_price' => $variant['selling_price'] ?? $request->price,
                        'stock' => $variant['stock'],
                        'sku' => $variant['sku'],
                    ]);
    
                    if ($variantImage instanceof UploadedFile) {
                        if ($variantModel->color_image) {
                            Storage::disk('public')->delete($variantModel->color_image);
                        }
                        $colorImagePath = $variantImage->store('products/variant_colors', 'public');
                        $variantModel->color_image = $colorImagePath;
                        $variantModel->save();
                    }
    
                    $existingIds[] = $variantModel->id;
                }
            } else {
                $newVariant = new ProductVariant([
                    'product_id' => $product->id,
                    'color_id' => $variant['color_id'],
                    'size_id' => $variant['size_id'],
                    'price' => $variant['price'],
                    'selling_price' => $variant['selling_price'],
                    'stock' => $variant['stock'],
                    'sku' => $variant['sku'],
                ]);
    
                if ($variantImage instanceof UploadedFile) {
                    $newVariant->color_image = $variantImage->store('products/variant_colors', 'public');
                }
    
                $newVariant->save();
                $existingIds[] = $newVariant->id;
            }
        }
    
        $product->productVariants()->whereNotIn('id', $existingIds)->get()->each(function ($v) {
            if ($v->color_image) {
                Storage::disk('public')->delete($v->color_image);
            }
            $v->delete();
        });
    
        return redirect()->route('backend.product.index')->with('success', 'Product updated successfully.');
    }
    

    //Search 
    public function searchRedirect(Request $request)
    {
        $query = $request->q;
        $category = Category::where('name', 'like', "%$query%")->first();
        if ($category) {
            return redirect()->route('productByCategory', ['slug' => $category->slug]);
        }
        return redirect()->route('shop', ['search' => $query]);
    }

    //Search Suggetion
    public function searchSuggestions(Request $request)
    {
        $query = $request->q;

        // Get matching products
        $products = Product::where('status', true)->with('firstImage')
            ->where('name', 'like', "%$query%")
            ->select('id', 'name', 'slug')
            ->take(5)
            ->get()
            ->map(function ($product) {
                return [
                    'type' => 'product',
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'featured_image' => $product->firstImage?->featured_image ?? 'default.jpg',
                ];
            });

        // Get matching categories
        $categories = Category::where('status', true)->where('name', 'like', "%$query%")
            ->select('name', 'slug')
            ->take(5)
            ->get()
            ->map(function ($category) {
                return [
                    'type' => 'category',
                    'name' => $category->name,
                    'slug' => $category->slug,
                ];
            });

        // Merge and return both
        $results = $categories->concat($products);

        return response()->json($results);
    }
}