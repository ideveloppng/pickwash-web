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
    public function dashboard() {
        $stats = [
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'user_count' => User::where('is_admin', false)->count(),
            'total_orders' => Order::count(),
            'vendor_count' => Vendor::count(),
            'active_promos' => Promo::where('is_active', true)->count(),
        ];
        $vendors = Vendor::withCount('orders')->orderBy('orders_count', 'desc')->take(5)->get();
        $recentTransactions = Order::with(['user', 'vendor'])->latest()->take(10)->get();
        return view('admin.dashboard', compact('stats', 'vendors', 'recentTransactions'));
    }

    public function support() {
        $tickets = SupportMessage::with('user')->latest()->get();
        return view('admin.support', compact('tickets'));
    }

    public function viewTicket(SupportMessage $ticket) {
        $ticket->load(['user', 'replies.user']);
        return view('admin.support-chat', compact('ticket'));
    }

    public function sendReply(Request $request, SupportMessage $ticket) {
        $request->validate(['message' => 'required|string']);
        SupportReply::create(['support_message_id' => $ticket->id, 'user_id' => Auth::id(), 'message' => $request->message]);
        Notification::create(['user_id' => $ticket->user_id, 'title' => 'Concierge Reply', 'message' => 'An admin has replied to your support ticket.']);
        return back();
    }

    public function resolveSupport(SupportMessage $ticket) {
        $ticket->update(['status' => 'handled']);
        return back()->with('success', 'Marked as handled.');
    }

    public function vendors(Request $request) {
        $query = Vendor::with('owner')->withCount('orders');
        if ($request->has('search')) $query->where('name', 'like', "%{$request->search}%");
        $vendors = $query->latest()->get();
        return view('admin.vendors', compact('vendors'));
    }

    public function users(Request $request) {
        $query = User::where('is_admin', false)->withCount('orders')->withSum(['orders' => function($q) { $q->where('payment_status', 'paid'); }], 'total_amount');
        if ($request->has('search')) $query->where('name', 'like', "%{$request->search}%");
        $users = $query->latest()->get();
        $userStats = ['total' => $users->count(), 'active' => $users->where('status', 'active')->count(), 'suspended' => $users->where('status', 'suspended')->count()];
        return view('admin.users', compact('users', 'userStats'));
    }

    public function transactions(Request $request) {
        $status = $request->get('status', 'all');
        $query = Order::with(['user', 'vendor'])->latest();
        if ($status !== 'all') $query->where('status', $status);
        $orders = $query->paginate(15);
        return view('admin.transactions', compact('orders', 'status'));
    }

    public function updateTransaction(Request $request, Order $order) {
        $order->update(['status' => $request->order_status, 'payment_status' => $request->payment_status]);
        return back()->with('success', 'Global override applied.');
    }

    public function promos() {
        $promos = Promo::latest()->get();
        $promoStats = ['active_count' => $promos->where('is_active', true)->count(), 'total_redemptions' => $promos->sum('used_count'), 'most_popular' => $promos->sortByDesc('used_count')->first()->code ?? 'None'];
        return view('admin.promos', compact('promos', 'promoStats'));
    }

    public function storePromo(Request $request) {
        $request->validate(['code' => 'required|unique:promos', 'value' => 'required|numeric', 'type' => 'required']);
        Promo::create(['code' => strtoupper($request->code), 'type' => $request->type, 'value' => $request->value, 'usage_limit' => $request->usage_limit, 'expires_at' => $request->expires_at, 'is_active' => true]);
        return back();
    }

    public function togglePromo(Promo $promo) { $promo->update(['is_active' => !$promo->is_active]); return back(); }
    public function destroyPromo(Promo $promo) { $promo->delete(); return back(); }

    public function storeVendor(Request $request) {
        $user = User::create(['name' => $request->name . ' Owner', 'email' => $request->email, 'phone' => $request->phone, 'password' => Hash::make($request->password)]);
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('vendors', 'public') : null;
        Vendor::create(['user_id' => $user->id, 'name' => $request->name, 'slug' => Str::slug($request->name), 'address' => $request->address, 'lat' => $request->lat, 'lng' => $request->lng, 'image' => $imagePath, 'status' => 'active']);
        return back();
    }

    public function updateVendor(Request $request, Vendor $vendor) {
        $data = $request->all();
        if ($request->hasFile('image')) {
            if ($vendor->image) Storage::disk('public')->delete($vendor->image);
            $data['image'] = $request->file('image')->store('vendors', 'public');
        }
        $vendor->update($data);
        return back();
    }

    public function toggleStatus(Vendor $vendor) { $vendor->update(['status' => $vendor->status === 'active' ? 'suspended' : 'active']); return back(); }
    public function kycAction(Request $request, Vendor $vendor) { $vendor->update(['kyc_status' => $request->action === 'approve' ? 'approved' : 'rejected', 'kyc_verified' => $request->action === 'approve']); return back(); }
    public function destroyVendor(Vendor $vendor) { if ($vendor->image) Storage::disk('public')->delete($vendor->image); $vendor->owner->delete(); return back(); }
    public function toggleUserStatus(User $user) { $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active']); return back(); }
    public function destroyUser(User $user) { $user->delete(); return back(); }
    public function updateCommission(Request $request, Vendor $vendor) { $vendor->update(['commission_rate' => $request->rate]); return back(); }
}