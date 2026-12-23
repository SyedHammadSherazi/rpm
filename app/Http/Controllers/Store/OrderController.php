<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\StoreSettings;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Customer's order page, reached through the private token in the URL. */
    public function show(Request $request, Order $order): View
    {
        $this->authorizeBuyer($request, $order);

        return view('store.order', [
            'order' => $order->load('items'),
        ]);
    }

    public function invoice(Request $request, Order $order): View
    {
        $this->authorizeBuyer($request, $order);

        return view('invoices.order', [
            'order' => $order->load('items'),
            'site' => StoreSettings::all(),
        ]);
    }

    private function authorizeBuyer(Request $request, Order $order): void
    {
        $user = $request->user();

        abort_unless($user && ($user->is_admin || $order->user_id === $user->id), 403, 'This order belongs to another customer.');
    }
}
