<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\Promo; // Added Promo model
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    private function getVendor() { return Vendor::where('user_id', Auth::id())->firstOrFail(); }

    /**
     * CUSTOMER: Dashboard Home (Fetching Real Promos & Vendors)
     */
    public function customerDashboard(Request $request)
    {
        $vendorCheck = Vendor::where('user_id', Auth::id())->first();
        if ($vendorCheck) return redirect()->route('vendor.dashboard');

        // 1. Fetch Active Promos
        $promos = Promo::where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->get();

        // 2. Proximity Fetching
        $userLat = $request->get('lat', 9.0765); 
        $userLng = $request->get('lng', 7.3986);
        $radius = 50; 

        $vendors = Vendor::query()
            ->with(['services.items'])
            ->select('vendors.*')
            ->selectRaw('(6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance', [$userLat, $userLng, $userLat])
            ->having('distance', '<=', $radius)
            ->orderBy('distance');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")->orWhere('location_district', 'like', "%{$search}%");
        }

        if ($request->has('category')) {
            $query->whereHas('services', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->category}%");
            });
        }

        $vendors = $vendors->get(); 
        
        return view('dashboard', compact('vendors', 'promos'));
    }

    public function explore(Request $request)
    {
        $userLat = $request->get('lat', 9.0765);
        $userLng = $request->get('lng', 7.3986);
        $vendors = Vendor::query()
            ->with(['services.items'])
            ->select('vendors.*')
            ->selectRaw('(6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance', [$userLat, $userLng, $userLat])
            ->orderBy('distance')
            ->get();
        return view('vendor.explore', compact('vendors'));
    }

    public function showStore($id) {
        $vendor = Vendor::with(['services.items'])->findOrFail($id);
        return view('store-details', compact('vendor'));
    }

    public function dashboard() {
        $vendor = $this->getVendor();
        $orders = Order::where('vendor_id', $vendor->id)->with('user')->latest()->get();
        $services = Service::where('vendor_id', $vendor->id)->get();
        $stats = [
            'revenue' => $orders->where('payment_status', 'paid')->sum('total_amount'),
            'total_orders' => $orders->count(),
            'new_customers' => $orders->unique('user_id')->count(),
            'pending_pickups' => $orders->where('status', 'pending')->count(),
        ];
        $pipeline = ['pending' => $orders->where('status', 'pending'), 'picked_up' => $orders->where('status', 'picked_up'), 'cleaning' => $orders->where('status', 'cleaning'), 'out_for_delivery' => $orders->where('status', 'out_for_delivery')];
        return view('vendor.dashboard', compact('vendor', 'stats', 'pipeline', 'services'));
    }

    public function orders(Request $request) {
        $vendor = $this->getVendor();
        $status = $request->get('status', 'all');
        $query = Order::where('vendor_id', $vendor->id)->with('user')->latest();
        if ($status !== 'all') $query->where('status', $status);
        $orders = $query->get();
        return view('vendor.orders', compact('vendor', 'orders', 'status'));
    }

    public function settings() {
        $vendor = $this->getVendor();
        $services = Service::where('vendor_id', $vendor->id)->with('items')->get();
        return view('vendor.settings', compact('vendor', 'services'));
    }

    public function financials() {
        $vendor = $this->getVendor();
        $allOrders = Order::where('vendor_id', $vendor->id)->with('user')->latest()->get();
        $paid = $allOrders->where('payment_status', 'paid');
        return view('vendor.financials', ['vendor' => $vendor, 'orders' => $allOrders, 'totalRevenue' => $paid->sum('total_amount'), 'platformFee' => $paid->sum('total_amount') * 0.1, 'netEarning' => $paid->sum('total_amount') * 0.9]);
    }

    public function updateSettings(Request $request) {
        $vendor = $this->getVendor();
        $data = $request->all();
        if ($request->hasFile('image')) {
            if ($vendor->image) Storage::disk('public')->delete($vendor->image);
            $data['image'] = $request->file('image')->store('vendors', 'public');
        }
        $vendor->update($data);
        return back();
    }

    public function storeService(Request $request) {
        $vendor = $this->getVendor();
        $service = Service::updateOrCreate(['id' => $request->service_id], ['vendor_id' => $vendor->id, 'name' => $request->service_name, 'price' => 0, 'icon' => 'water-outline']);
        $service->items()->delete();
        foreach ($request->items as $item) { ServiceItem::create(['service_id' => $service->id, 'clothing_type' => $item['type'], 'price_colored' => $item['colored'] ?? 0, 'price_white' => $item['white'] ?? 0]); }
        return back();
    }

    public function deleteService(Service $service) { $service->delete(); return back(); }

    public function updateStatus(Order $order) {
        $statusMap = ['pending' => 'picked_up', 'picked_up' => 'cleaning', 'cleaning' => 'out_for_delivery', 'out_for_delivery' => 'delivered'];
        if (isset($statusMap[$order->status])) {
            $order->update(['status' => $statusMap[$order->status]]);
            Notification::create(['user_id' => $order->user_id, 'title' => 'Fresh Update', 'message' => 'Your order is now ' . $order->status, 'type' => 'success']);
        }
        return back();
    }
}