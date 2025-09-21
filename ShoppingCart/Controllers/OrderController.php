<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    protected $orderModel;
    protected $cartModel;

    public function __construct(Order $orderModel, Cart $cartModel)
    {
        $this->orderModel = $orderModel;
        $this->cartModel = $cartModel;
    }

    // shows the checkout page
    public function checkout()
    {
        $userId = session('user_id');

        if (!$userId) {
            return redirect()->route('login')->withErrors(['login' => 'Please log in to proceed to checkout.']);
        }

        $cart = $this->cartModel->findByUserId($userId);

        if ($cart) {
            $cartItems = $this->cartModel->getCartItems($cart->id);
        } else {
            $cartItems = collect();
        }

        return view('checkout', compact('cart', 'cartItems'));
    }

    // creates an order from the cart
    public function store(Request $request)
    {
        $request->validate([
            'ShippingInfo' => 'required',
        ]);

        $userId = session('user_id');

        if (!$userId) {
            return redirect()->route('login')->withErrors(['login' => 'Please log in to place an order.']);
        }

        $cart = $this->cartModel->findByUserId($userId);

        if (!$cart) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $cartItems = $this->cartModel->getCartItems($cart->id);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $totalAmount = $cartItems->sum(fn($item) => $item->ProductPrice * $item->Quantity);

        $orderID = $this->orderModel->create($userId, $totalAmount, $request->ShippingInfo);

        foreach ($cartItems as $item) {
            $this->orderModel->addItem(
                $orderID,
                $item->ProductID,
                $item->Quantity,
                $item->ProductPrice
            );
        }

        $this->cartModel->clearItems($cart->id);

        return redirect()->route('orders.index')->with('success', 'Order placed successfully.');
    }

    // List all orders
    public function index()
    {
        $userId = session('user_id');

        if (!$userId) {
            return redirect()->route('login')->withErrors(['login' => 'Please log in to view your orders.']);
        }

        $orders = $this->orderModel->getAllByUserId($userId);

        foreach ($orders as $order) {
            $order->items = $this->orderModel->getItems($order->id);
        }

        return view('orders.index', compact('orders'));
    }
}