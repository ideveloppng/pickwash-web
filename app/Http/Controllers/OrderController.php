<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vendor;
use App\Models\Notification;
use App\Models\SupportMessage;
use App\Models\SupportReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    public function myOrders() {
        $activeOrders = Order::where('user_id', Auth::id())->whereNotIn('status', ['delivered', 'cancelled'])->with('vendor')->latest()->get();
        $historyOrders = Order::where('user_id', Auth::id())->where('status', 'delivered')->with('vendor')->latest()->get();
        return view('orders.index', compact('activeOrders', 'historyOrders'));
    }

    public function trackOrder(Order $order) {
        if ($order->user_id !== Auth::id()) abort(403);
        $order->load('vendor');
        return view('orders.track', compact('order'));
    }

    public function notifications() {
        $notifications = Auth::user()->notifications;
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        return view('notifications.index', compact('notifications'));
    }

    public function support() {
        $myTickets = SupportMessage::where('user_id', Auth::id())->latest()->get();
        return view('support', compact('myTickets'));
    }

    public function storeSupport(Request $request) {
        $request->validate(['subject' => 'required|string', 'message' => 'required|string']);
        SupportMessage::create(['user_id' => Auth::id(), 'subject' => $request->subject, 'message' => $request->message, 'status' => 'open']);
        return back()->with('success', 'Ticket sent to Abuja Concierge.');
    }

    public function viewTicket(SupportMessage $ticket) {
        if ($ticket->user_id !== Auth::id()) abort(403);
        $ticket->load('replies.user');
        return view('orders.support-chat', compact('ticket'));
    }

    public function sendReply(Request $request, SupportMessage $ticket) {
        if ($ticket->user_id !== Auth::id()) abort(403);
        $request->validate(['message' => 'required|string']);
        SupportReply::create(['support_message_id' => $ticket->id, 'user_id' => Auth::id(), 'message' => $request->message]);
        return back();
    }

    public function userResolveSupport(SupportMessage $ticket) {
        if ($ticket->user_id !== Auth::id()) abort(403);
        $ticket->update(['status' => 'resolved']);
        return back()->with('success', 'Concierge loop closed.');
    }

    public function showSchedule(Request $request) {
        if (!$request->has('vendor_id')) return redirect()->route('dashboard');
        $vendor = Vendor::findOrFail($request->vendor_id);
        $items = json_decode($request->items, true);
        $total = $request->total;
        return view('schedule', compact('vendor', 'items', 'total'));
    }

    public function processOrder(Request $request) {
        $order = Order::create([
            'user_id' => Auth::id(),
            'vendor_id' => $request->vendor_id,
            'items' => json_decode($request->items, true),
            'subtotal' => $request->subtotal,
            'service_fee' => 500,
            'total_amount' => ($request->subtotal + 500) - ($request->discount ?? 0),
            'pickup_date' => $request->pickup_date,
            'pickup_time' => $request->pickup_time,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'pending'
        ]);
        return redirect()->route('payment', $order->id);
    }

    public function showPayment(Order $order) {
        if ($order->user_id !== Auth::id()) abort(403);
        $order->load('vendor');
        return view('payment', compact('order'));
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
            if ($response->successful()) {
                $order->update(['payment_method' => 'paystack', 'reference' => $response->json()['data']['reference']]);
                return redirect($response->json()['data']['authorization_url']);
            }
        }
        $order->update(['payment_method' => $method, 'payment_status' => 'pending_verification']);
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

    public function showSuccess(Order $order) {
        if ($order->user_id !== Auth::id()) abort(403);
        $order->load('vendor');
        return view('order-success', compact('order'));
    }

    public function viewReceipt(Order $order) {
        if (Auth::user()->is_admin || Auth::id() === $order->user_id || (Auth::user()->vendor && Auth::user()->vendor->id === $order->vendor_id)) {
            $order->load(['user', 'vendor']);
            return view('receipt', compact('order'));
        }
        abort(403);
    }
}