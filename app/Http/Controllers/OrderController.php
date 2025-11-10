<?php

namespace App\Http\Controllers;

use PDF;
use App\Models\Size;

use App\Models\Color;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Mail\OrderInvoiceMail;
use Illuminate\Support\Facades\Mail;
use App\Services\PathaoCourierService;
use App\Services\SteadfastCourierService;
use ShahariarAhmad\CourierFraudCheckerBd\Services\PathaoService;
use ShahariarAhmad\CourierFraudCheckerBd\Services\SteadfastService;
use Illuminate\Support\Facades\Cache;

class OrderController extends Controller
{
    public function downloadInvoice($orderId)
    {
        $order = Order::with('items.variant.color', 'items.variant.size')->findOrFail($orderId);
    
        // Send email with PDF invoice
        // Mail::to($order->email)->send(new OrderInvoiceMail($order));
    
        // Generate PDF for download
        $pdf = PDF::loadView('invoices.invoice', compact('order'));
        return $pdf->download('invoice-'.$order->invoice_no.'.pdf');
    }
    
    
public function show($orderId)
{
    $order = Order::with([
        'items.variant.color',
        'items.variant.size',
    ])->findOrFail($orderId);

    return view('frontend.orders-show', compact('order' ));
}


public function index(Request $request)
{
    $query = Order::query();

    // Search by invoice_no, name, or phone
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('invoice_no', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // Filter by payment status if provided
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    // Filter by delivery status if provided
    if ($request->filled('delivery_status')) {
        $query->where('delivery_status', $request->delivery_status);
    }

    // Order by creation date desc and paginate
    $orders = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

    return view('backend.orders.index', compact('orders'));
}

// View single order details with relations loaded
public function view(Order $order)
{
    // ✅ Eager load necessary relationships to reduce queries
    $order->loadMissing('items.product', 'items.variant');

    // ✅ Phone for fraud check
    $phone = $order->phone;

    // ✅ Use cache to avoid repeated external API calls (Pathao & Steadfast)
    $cacheKey = 'fraud_check_' . md5($phone);
    $fraudData = Cache::remember($cacheKey, now()->addMinutes(3), function () use ($phone) {
        return [
            'pathao' => app(PathaoService::class)->pathao($phone),
            'steadfast' => app(SteadfastService::class)->steadfast($phone),
        ];
    });

    return view('backend.orders.show', [
        'order' => $order,
        'pathao' => $fraudData['pathao'],
        'steadfast' => $fraudData['steadfast'],
    ]);
}


// Send order to courier serviceuse App\Models\Order;


public function sendToCourier(Request $request, SteadfastCourierService $steadfast, PathaoCourierService $pathao)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'courier' => 'required|in:pathao,steadfast',
    ]);

    $order = Order::findOrFail($request->order_id);
    $codAmount = ($order->payment_status === 'paid') ? 0 : $order->total;

    if ($request->courier === 'steadfast') {
        $orderData = [
            'invoice' => $order->invoice_no ?? 'INV-' . $order->id,
            'recipient_name' => $order->name,
            'recipient_phone' => $order->phone,
            'recipient_address' => $order->address,
            'cod_amount' => $codAmount,
            'note' => $order->note ?? '',
        ];

        $response = $steadfast->placeOrder($orderData);

        if ((!empty($response['status']) && $response['status'] === 'success') ||
            (!empty($response['success']) && $response['success'] === true)) {

            $order->tracking_number = $response['tracking_number'] ?? null;
            $order->courier_status = 'booked';
            $order->delivery_status = 'requested';
            $order->courier = 'steadfast';
            $order->save();

            return redirect()->back()->with('success', 'Order successfully sent to Steadfast courier.');
        } else {
            return redirect()->back()->with('error', 'Steadfast API error: ' . ($response['message'] ?? 'Unknown error'));
        }
    }

    if ($request->courier === 'pathao') {
        $cityId = 1; // example
        $zoneId = 1; // example
        $storeId = config('services.pathao.store_id');
    
        $orderData = [
            "store_id" => $storeId,
            "merchant_order_id" => $order->invoice_no ?? 'INV-' . $order->id,
            "recipient_name" => $order->name,
            "recipient_phone" => $order->phone,
            "recipient_address" => $order->address,
            "recipient_city" => $cityId,
            "recipient_zone" => $zoneId,
            "recipient_area" => null,
            "delivery_type" => 48,
            "item_type" => 2,
            "special_instruction" => $order->note ?? '',
            "item_quantity" => 1,
            "item_weight" => "0.5",
            "item_description" => "Products from invoice #" . $order->invoice_no,
            "amount_to_collect" => (int) round($codAmount),
        ];
    
        // Pass $order->user or fallback user info as second parameter
        $response = $pathao->placeOrder($orderData, $order->user ?? auth()->user());
    
        if (!empty($response['code']) && $response['code'] == 200) {
            $order->tracking_number = $response['data']['consignment_id'] ?? null;
            $order->courier_status = 'booked';
            $order->delivery_status = 'requested';
            $order->courier = 'pathao';
            $order->save();
    
            return redirect()->back()->with('success', 'Order successfully sent to Pathao courier.');
        } else {
            return redirect()->back()->with('error', 'Pathao API error: ' . ($response['message'] ?? 'Unknown error'));
        }
    }
    

    return redirect()->back()->with('error', 'Invalid courier selected.');
}



public function pending(Request $request)
{
    $query = Order::where('delivery_status', 'pending');

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('invoice_no', 'like', '%' . $request->search . '%')
              ->orWhere('name', 'like', '%' . $request->search . '%')
              ->orWhere('phone', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    $orders = $query->orderBy('created_at', 'desc')->paginate(15);

    return view('backend.orders.pending', compact('orders'));
}

public function updateDeliveryStatus(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'delivery_status' => 'required|in:pending,processing,delivered,cancelled',
    ]);

    $order = Order::findOrFail($request->order_id);
    $order->delivery_status = $request->delivery_status;
    $order->save();

    return back()->with('success', 'Delivery status updated successfully.');
}

public function processing(Request $request)
{
    $orders = Order::where('delivery_status', 'processing')
        ->when($request->search, function ($query) use ($request) {
            $query->where('invoice_no', 'like', "%{$request->search}%")
                  ->orWhere('name', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
        })
        ->latest()
        ->paginate(20);

    return view('backend.orders.processing-orders', compact('orders'));
}
public function completed(Request $request)
{
    $query = Order::where('delivery_status', 'delivered');

    // Search by invoice, name, or phone
    if ($request->has('search') && $request->search != '') {
        $query->where(function ($q) use ($request) {
            $q->where('invoice_no', 'like', '%' . $request->search . '%')
              ->orWhere('name', 'like', '%' . $request->search . '%')
              ->orWhere('phone', 'like', '%' . $request->search . '%');
        });
    }

    // Filter by payment status
    if ($request->has('payment_status') && $request->payment_status != '') {
        $query->where('payment_status', $request->payment_status);
    }

    $orders = $query->latest()->paginate(15);

    return view('backend.orders.completed-orders', compact('orders'));

}
function edit($id){
    $order = Order::findOrFail($id);
    $products = Product::with(['firstImage', 'variants.color', 'variants.size'])->where('status', true)->get();
    $colors = Color::all();
    $sizes = Size::all();  
    return view('backend.orders.edit', compact('order', 'products', 'colors', 'sizes'));
}

public function update(Request $request, $id)
{
    $order = Order::findOrFail($id);

    // Update basic fields
    $order->update([
        'phone' => $request->phone,
        'address' => $request->address,
        'payment_status' => $request->payment_status,
        'delivery_status' => $request->delivery_status,
        'notes' => $request->notes,
    ]);

    // Track total
    $newSubtotal = 0;

    // Update existing items
    if ($request->has('items')) {
        foreach ($request->items as $itemId => $data) {
            if (isset($data['keep']) && $data['keep'] == 0) {
                OrderItem::where('id', $itemId)->delete();
                continue;
            }

            $item = OrderItem::find($itemId);
            if ($item) {
                $item->update([
                    'quantity' => $data['quantity'],
                    'price' => $data['price'],
                    'selling_price' => $data['price'],
                    'color' => $data['color'] ?? null,
                    'size' => $data['size'] ?? null,
                ]);
                $newSubtotal += $data['quantity'] * $data['price'];
            }
        }
    }

    // Add new items
    if ($request->has('new_items')) {
        foreach ($request->new_items as $data) {
            $product = Product::find($data['product_id']);
            if ($product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $data['product_id'],
                    'product_name' => $product->name,
                    'quantity' => $data['quantity'],
                    'price' => $data['price'],
                    'selling_price' => $data['price'],
                    'color' => $data['color'] ?? null,
                    'size' => $data['size'] ?? null,
                ]);
                $newSubtotal += $data['quantity'] * $data['price'];
            }
        }
    }

    $deliveryCharge = $order->shipping_charge ?? 0;
    $order->update([
        'subtotal' => $newSubtotal,
        'total' => $newSubtotal + $deliveryCharge,
    ]);

    return redirect()->route('admin.orders.index')->with('success', 'Order updated successfully!');
}

public function destroy(Order $order)
{
    $order->delete();
    return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
}




}
