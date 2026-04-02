<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vendor;
use App\Models\Notification;
use App\Models\SupportMessage;
use App\Models\SupportReply;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function showSchedule(Request $request) {
        if (!$request->has('vendor_id')) return redirect()->route('dashboard');
        $vendor = Vendor::findOrFail($request->vendor_id);
        $items = json_decode($request->items, true);
        $total = (float) $request->total;
        $distance = (float) $request->get('distance', 0);
        return view('schedule', compact('vendor', 'items', 'total', 'distance'));
    }

    public function processOrder(Request $request) {
        $vendor = Vendor::findOrFail($request->vendor_id);
        $distance = (float) $request->distance;
        $deliveryFee = $vendor->delivery_base_fee + ($distance * $vendor->delivery_fee_per_km);
        $subtotal = (float) $request->subtotal;
        $discount = (float) ($request->discount ?? 0);
        $expressAmount = ($request->is_express === 'true') ? (float) $request->express_amount : 0;
        
        $order = Order::create([
            'user_id' => Auth::id(),
            'vendor_id' => $vendor->id,
            'items' => json_decode($request->items, true),
            'subtotal' => $subtotal,
            'service_fee' => $deliveryFee,
            'is_express' => ($request->is_express === 'true'),
            'express_amount' => $expressAmount,
            'total_amount' => ($subtotal + $deliveryFee + $expressAmount) - $discount,
            'pickup_date' => $request->pickup_date,
            'pickup_time' => $request->pickup_time,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'pending'
        ]);
        return redirect()->route('payment', $order->id);
    }

    public function completePayment(Request $request, Order $order) {
        if ($order->user_id !== Auth::id()) abort(403);
        $method = $request->payment_method;
        if ($method === 'paystack') {
            $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))->post("https://api.paystack.co/transaction/initialize", [
                'email' => Auth::user()->email,
                'amount' => $order->total_amount * 100,
                'reference' => 'PW-' . time() . '-' . $order->id,
                'callback_url' => route('payment.callback'),
                'metadata' => ['order_id' => $order->id]
            ]);
            if ($response->successful()) return redirect($response->json()['data']['authorization_url']);
        }
        $order->update(['payment_method' => $method, 'payment_status' => 'pending_verification']);
        if ($request->hasFile('proof')) $order->update(['proof_of_payment' => $request->file('proof')->store('proofs', 'public')]);
        return redirect()->route('order-success', $order->id);
    }

    public function handleGatewayCallback(Request $request) {
        $reference = $request->get('reference');
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))->get("https://api.paystack.co/transaction/verify/" . $reference);
        if ($response->successful() && $response->json()['data']['status'] === 'success') {
            $order = Order::findOrFail($response->json()['data']['metadata']['order_id']);
            $order->update(['payment_status' => 'paid']);
            return redirect()->route('order-success', $order->id);
        }
        return redirect()->route('dashboard');
    }

    public function showPayment(Order $order) { $order->load('vendor'); return view('payment', compact('order')); }
    public function showSuccess(Order $order) { $order->load('vendor'); return view('order-success', compact('order')); }
    public function myOrders() { $active = Order::where('user_id', Auth::id())->whereNotIn('status', ['delivered', 'cancelled'])->with('vendor')->latest()->get(); $history = Order::where('user_id', Auth::id())->where('status', 'delivered')->with(['vendor', 'review'])->latest()->get(); return view('orders.index', ['activeOrders' => $active, 'historyOrders' => $history]); }
    public function trackOrder(Order $order) { $order->load('vendor'); return view('orders.track', compact('order')); }
    public function notifications() { $notifications = Auth::user()->notifications; Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]); return view('notifications.index', compact('notifications')); }
    public function support() { $myTickets = \App\Models\SupportMessage::where('user_id', Auth::id())->latest()->get(); return view('support', compact('myTickets')); }
    public function storeSupport(Request $request) { \App\Models\SupportMessage::create(['user_id' => Auth::id(), 'subject' => $request->subject, 'message' => $request->message, 'status' => 'open']); return back()->with('success', 'Sent!'); }
    public function viewTicket(\App\Models\SupportMessage $t) { $t->load('replies.user'); return view('orders.support-chat', ['ticket' => $t]); }
    public function sendReply(Request $request, \App\Models\SupportMessage $t) { \App\Models\SupportReply::create(['support_message_id' => $t->id, 'user_id' => Auth::id(), 'message' => $request->message]); return back(); }
    public function userResolveSupport(\App\Models\SupportMessage $t) { $t->update(['status' => 'resolved']); return back(); }
    public function viewReceipt(Order $order) { $order->load(['user', 'vendor']); return view('receipt', compact('order')); }
    public function rateOrder(Order $order) { return view('orders.rate', compact('order')); }
    public function storeReview(Request $request, Order $order) { Review::create(['order_id' => $order->id, 'vendor_id' => $order->vendor_id, 'user_id' => Auth::id(), 'rating' => $request->rating, 'comment' => $request->comment]); $v = Vendor::find($order->vendor_id); $v->update(['rating' => round(Review::where('vendor_id', $v->id)->avg('rating'), 1)]); return redirect()->route('customer.orders'); }
}