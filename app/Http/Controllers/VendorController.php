<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Order;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\Promo;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    /**
     * Helper: Get the vendor belonging to the logged-in user
     */
    private function getVendor()
    {
        return Vendor::where('user_id', Auth::id())->firstOrFail();
    }

    /* -------------------------------------------------------------------------- */
    /*                          CUSTOMER FACING METHODS                           */
    /* -------------------------------------------------------------------------- */

    /**
     * CUSTOMER: Dashboard Home
     * Features: Proximity Filter (Haversine), Active Promos, Category Filters
     */
    public function customerDashboard(Request $request)
    {
        // Safety: If an owner accidentally hits the customer dashboard, send them home
        $vendorCheck = Vendor::where('user_id', Auth::id())->first();
        if ($vendorCheck) return redirect()->route('vendor.dashboard');

        // 1. Fetch Active & Valid Promos
        $promos = Promo::where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->latest()->get();

        // 2. Proximity Logic (Default to Abuja Center if no GPS provided)
        $userLat = $request->get('lat', 9.0765); 
        $userLng = $request->get('lng', 7.3986);
        $radius = 50; // 50km radius for Abuja region

        $query = Vendor::query()
            ->with(['services.items'])
            ->select('vendors.*')
            ->selectRaw('(6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat)))) AS distance', [$userLat, $userLng, $userLat])
            ->having('distance', '<=', $radius)
            ->orderBy('distance');

        // 3. Filter by Search
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")->orWhere('location_district', 'like', "%{$search}%");
        }

        // 4. Filter by Category
        if ($request->has('category')) {
            $query->whereHas('services', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->category}%");
            });
        }

        $vendors = $query->get(); 
        return view('dashboard', compact('vendors', 'promos'));
    }

    /**
     * CUSTOMER: Explore All Page
     */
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

    /**
     * CUSTOMER: Store Details View
     */
    public function showStore($id)
    {
        $vendor = Vendor::with(['services.items'])->findOrFail($id);
        return view('store-details', compact('vendor'));
    }


    /* -------------------------------------------------------------------------- */
    /*                            VENDOR PORTAL METHODS                           */
    /* -------------------------------------------------------------------------- */

    /**
     * VENDOR: Dashboard Overview
     */
    public function dashboard()
    {
        $vendor = $this->getVendor();
        $orders = Order::where('vendor_id', $vendor->id)->with('user')->latest()->get();
        $services = Service::where('vendor_id', $vendor->id)->get();

        $stats = [
            'revenue' => $orders->where('payment_status', 'paid')->sum('total_amount'),
            'total_orders' => $orders->count(),
            'new_customers' => $orders->unique('user_id')->count(),
            'pending_pickups' => $orders->where('status', 'pending')->count(),
        ];

        $pipeline = [
            'pending' => $orders->where('status', 'pending'),
            'picked_up' => $orders->where('status', 'picked_up'),
            'cleaning' => $orders->where('status', 'cleaning'),
            'out_for_delivery' => $orders->where('status', 'out_for_delivery'),
        ];

        return view('vendor.dashboard', compact('vendor', 'stats', 'pipeline', 'services'));
    }

    /**
     * VENDOR: Order History Table
     */
    public function orders(Request $request)
    {
        $vendor = $this->getVendor();
        $status = $request->get('status', 'all');
        
        $query = Order::where('vendor_id', $vendor->id)->with('user')->latest();
        if ($status !== 'all') $query->where('status', $status);
        
        $orders = $query->get();
        return view('vendor.orders', compact('vendor', 'orders', 'status'));
    }

    /**
     * VENDOR: Financials & Payouts
     */
    public function financials()
    {
        $vendor = $this->getVendor();
        $orders = Order::where('vendor_id', $vendor->id)->with('user')->latest()->get();
        
        $paid = $orders->where('payment_status', 'paid');
        $totalRevenue = $paid->sum('total_amount');
        $platformFee = $totalRevenue * 0.10; // 10% Platform Fee
        $netEarning = $totalRevenue - $platformFee;

        return view('vendor.financials', compact('vendor', 'orders', 'totalRevenue', 'platformFee', 'netEarning'));
    }

    /**
     * VENDOR: Settings Page
     */
    public function settings()
    {
        $vendor = $this->getVendor();
        $services = Service::where('vendor_id', $vendor->id)->with('items')->get();
        return view('vendor.settings', compact('vendor', 'services'));
    }


    /* -------------------------------------------------------------------------- */
    /*                               ACTIONS & CRUD                               */
    /* -------------------------------------------------------------------------- */

    /**
     * ACTION: Update Store Profile, Delivery & Express
     */
    public function updateSettings(Request $request)
    {
        $vendor = $this->getVendor();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'delivery_base_fee' => 'required|numeric',
            'delivery_fee_per_km' => 'required|numeric',
            'express_fee' => 'required|numeric',
        ]);

        $data = $request->only(['name', 'address', 'lat', 'lng', 'delivery_base_fee', 'delivery_fee_per_km', 'express_fee']);
        
        // Handle Boolean Checkbox for Express
        $data['offers_express'] = $request->has('offers_express');

        // Handle Store Image
        if ($request->hasFile('image')) {
            if ($vendor->image) Storage::disk('public')->delete($vendor->image);
            $data['image'] = $request->file('image')->store('vendors', 'public');
        }

        // Update Slug if name changed
        if ($vendor->name !== $request->name) {
            $data['slug'] = Str::slug($request->name);
        }

        $vendor->update($data);

        return back()->with('success', 'Store configuration updated successfully!');
    }

    /**
     * ACTION: Upload KYC Documents
     */
    public function uploadKyc(Request $request)
    {
        $vendor = $this->getVendor();
        $request->validate(['kyc_document' => 'required|file|mimes:pdf,jpg,png|max:4096']);

        if ($request->hasFile('kyc_document')) {
            if ($vendor->kyc_document) Storage::disk('public')->delete($vendor->kyc_document);
            $path = $request->file('kyc_document')->store('kyc', 'public');
            $vendor->update(['kyc_document' => $path, 'kyc_status' => 'pending']);
        }

        return back()->with('success', 'KYC Documents submitted for Abuja review.');
    }

    /**
     * ACTION: Save/Update Service Pricing Matrix
     */
    public function storeService(Request $request)
    {
        $vendor = $this->getVendor();
        
        $service = Service::updateOrCreate(
            ['id' => $request->service_id],
            ['vendor_id' => $vendor->id, 'name' => $request->service_name, 'price' => 0, 'icon' => 'shirt-outline']
        );

        // Delete old items to rebuild matrix (Prevents duplicates)
        $service->items()->delete();

        foreach ($request->items as $item) {
            if(!empty($item['type'])) {
                ServiceItem::create([
                    'service_id' => $service->id,
                    'clothing_type' => $item['type'],
                    'price_colored' => $item['colored'] ?? 0,
                    'price_white' => $item['white'] ?? 0
                ]);
            }
        }
        return back()->with('success', 'Pricing Matrix saved.');
    }

    /**
     * ACTION: Delete Service Category
     */
    public function deleteService(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Category removed.');
    }

    /**
     * ACTION: Update Order Status & Notify Customer
     */
    public function updateStatus(Order $order)
    {
        $statusMap = [
            'pending' => 'picked_up',
            'picked_up' => 'cleaning',
            'cleaning' => 'out_for_delivery',
            'out_for_delivery' => 'delivered'
        ];

        if (isset($statusMap[$order->status])) {
            $newStatus = $statusMap[$order->status];
            $order->update(['status' => $newStatus]);

            // Notify Customer of the Abuja job progress
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Fresh Update: ' . ucfirst(str_replace('_', ' ', $newStatus)),
                'message' => 'Your laundry at ' . $order->vendor->name . ' is now ' . str_replace('_', ' ', $newStatus) . '.',
                'type' => 'success'
            ]);
        }
        return back();
    }
}