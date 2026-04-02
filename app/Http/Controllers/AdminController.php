<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Order;
use App\Models\Promo;
use App\Models\SupportMessage;
use App\Models\SupportReply;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * 1. OVERVIEW: High-level platform health
     */
    public function dashboard()
    {
        $stats = [
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'user_count' => User::where('is_admin', false)->count(),
            'total_orders' => Order::count(),
            'vendor_count' => Vendor::count(),
            'active_promos' => Promo::where('is_active', true)->count(),
        ];

        $vendors = Vendor::withCount('orders')->orderBy('orders_count', 'desc')->take(5)->get();
        $recentTransactions = Order::with(['user', 'vendor'])->latest()->take(10)->get();

        $chartData = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->where('payment_status', 'paid')
            ->groupBy('date')->orderBy('date', 'asc')->take(7)->get();

        return view('admin.dashboard', compact('stats', 'vendors', 'recentTransactions', 'chartData'));
    }

    /**
     * 2. VENDOR MANAGEMENT: KYC & Network Growth
     */
    public function vendors(Request $request)
    {
        $query = Vendor::with('owner')->withCount('orders');
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")->orWhere('location_district', 'like', "%{$request->search}%");
        }
        $vendors = $query->latest()->get();
        return view('admin.vendors', compact('vendors'));
    }

    public function storeVendor(Request $request)
    {
        $user = User::create([
            'name' => $request->name . ' Owner',
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        $imagePath = $request->hasFile('image') ? $request->file('image')->store('vendors', 'public') : null;

        Vendor::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'address' => $request->address,
            'location_district' => $request->location_district ?? 'Abuja',
            'lat' => $request->lat,
            'lng' => $request->lng,
            'image' => $imagePath,
            'status' => 'active'
        ]);

        return back()->with('success', 'Vendor Onboarded!');
    }

    public function updateVendor(Request $request, Vendor $vendor)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            if ($vendor->image) Storage::disk('public')->delete($vendor->image);
            $data['image'] = $request->file('image')->store('vendors', 'public');
        }
        $vendor->update($data);
        return back()->with('success', 'Vendor Updated.');
    }

    public function toggleStatus(Vendor $vendor)
    {
        $vendor->update(['status' => $vendor->status === 'active' ? 'suspended' : 'active']);
        return back()->with('success', 'Visibility Updated.');
    }

    public function kycAction(Request $request, Vendor $vendor)
    {
        $vendor->update([
            'kyc_status' => $request->action === 'approve' ? 'approved' : 'rejected',
            'kyc_verified' => $request->action === 'approve'
        ]);
        return back()->with('success', 'KYC Actioned.');
    }

    public function destroyVendor(Vendor $vendor)
    {
        $vendor->owner->delete();
        return back()->with('success', 'Vendor Erased.');
    }

    /**
     * 3. USER MANAGEMENT: Behavior & LTV
     */
    public function users(Request $request)
    {
        $query = User::where('is_admin', false)
            ->withCount('orders')
            ->withSum(['orders' => function($q) {
                $q->where('payment_status', 'paid');
            }], 'total_amount');

        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%");
        }

        $users = $query->latest()->get();
        
        $userStats = [
            'total' => User::where('is_admin', false)->count(),
            'active' => User::where('is_admin', false)->where('status', 'active')->count(),
            'suspended' => User::where('is_admin', false)->where('status', 'suspended')->count(),
        ];

        return view('admin.users', compact('users', 'userStats'));
    }

    public function viewUser(User $user)
    {
        $user->load(['orders.vendor', 'addresses', 'supportMessages', 'notifications']);
        $metrics = [
            'total_spent' => $user->orders->where('payment_status', 'paid')->sum('total_amount'),
            'avg_order' => $user->orders->count() > 0 ? $user->orders->avg('total_amount') : 0,
            'last_active' => $user->orders->first()?->created_at->diffForHumans() ?? 'No Activity',
        ];
        return view('admin.user-detail', compact('user', 'metrics'));
    }

    public function toggleUserStatus(User $user)
    {
        $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active']);
        return back()->with('success', 'Access Toggled.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User Erased.');
    }

    /**
     * 4. SUPPORT GOVERNANCE
     */
    public function support()
    {
        $tickets = SupportMessage::with('user')->latest()->get();
        return view('admin.support', compact('tickets'));
    }

    public function viewTicket(SupportMessage $ticket)
    {
        $ticket->load(['user', 'replies.user']);
        return view('admin.support-chat', compact('ticket'));
    }

    public function sendReply(Request $request, SupportMessage $ticket)
    {
        SupportReply::create(['support_message_id' => $ticket->id, 'user_id' => Auth::id(), 'message' => $request->message]);
        Notification::create(['user_id' => $ticket->user_id, 'title' => 'Concierge Reply', 'message' => 'Admin replied to your ticket.']);
        return back();
    }

    public function resolveSupport(SupportMessage $ticket)
    {
        $ticket->update(['status' => 'handled']);
        return back();
    }

    /**
     * 5. PROMO ENGINE
     */
    public function promos()
    {
        $promos = Promo::latest()->get();
        $promoStats = ['active_count' => $promos->where('is_active', true)->count(), 'total_redemptions' => $promos->sum('used_count'), 'most_popular' => $promos->sortByDesc('used_count')->first()->code ?? 'None'];
        return view('admin.promos', compact('promos', 'promoStats'));
    }

    public function storePromo(Request $request)
    {
        Promo::create(['code' => strtoupper($request->code), 'type' => $request->type, 'value' => $request->value, 'usage_limit' => $request->usage_limit, 'expires_at' => $request->expires_at, 'is_active' => true]);
        return back();
    }

    public function togglePromo(Promo $promo) { $promo->update(['is_active' => !$promo->is_active]); return back(); }
    public function destroyPromo(Promo $promo) { $promo->delete(); return back(); }

    /**
     * 6. TRANSACTIONS AUDIT
     */
    public function transactions(Request $request)
    {
        $status = $request->get('status', 'all');
        $query = Order::with(['user', 'vendor'])->latest();
        if ($status !== 'all') $query->where('status', $status);
        $orders = $query->paginate(15);
        return view('admin.transactions', compact('orders', 'status'));
    }

    public function updateTransaction(Request $request, Order $order)
    {
        $order->update(['status' => $request->order_status, 'payment_status' => $request->payment_status]);
        return back()->with('success', 'Global Override Applied.');
    }
}