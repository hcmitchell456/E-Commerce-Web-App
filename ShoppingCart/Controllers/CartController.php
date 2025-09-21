<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Routing\Controller;

class CartController extends Controller
{
    protected $cartModel;

    public function __construct(Cart $cartModel)
    {
        $this->cartModel = $cartModel;
    }

    // shows the cart page
    public function index()
    {
        $userId = session('user_id'); // get the current user id from the session

        $cart = $this->cartModel->findByUserId($userId);

        if ($cart) {
            $cartItems = $this->cartModel->getCartItems($cart->id);
        } else {
            $cartItems = collect();
        }

        $welcomeBackMessage = null;
        if (!Cookie::has('welcome_back')) {
            Cookie::queue('welcome_back', true, 60 * 24 * 7); // cookie expires in 7 days
            $welcomeBackMessage = 'Welcome back to our store!';
        } else {
            $welcomeBackMessage = 'Welcome back!';
        }

        return view('cart.index', compact('cart', 'cartItems', 'welcomeBackMessage'));
    }

    // adds a product to the cart
    public function add(Request $request)
    {
        $request->validate([
            'ProductID' => 'required|integer|exists:products,ProductID',
        ]);

        $userId = session('user_id');

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please log in to add items to your cart.');
        }

        $cart = $this->cartModel->findByUserId($userId);
        
        if (!$cart) {
            $cartID = $this->cartModel->create($userId);
        } else {
            $cartID = $cart->id;
        }

        $this->cartModel->addItem($cartID, $request->ProductID);

        return redirect()->route('products.index')->with('success', 'Product added to cart successfully!');
    }

    // removes a product from the cart
    public function remove($productId)
    {
        $this->cartModel->removeItem($productId);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    // updates the quantity of a product in the cart
    public function update(Request $request)
    {
        $request->validate([
            'ProductID' => 'required|integer',
            'Quantity' => 'required|integer|min:1',
        ]);

        $this->cartModel->updateItemQuantity($request->ProductID, $request->Quantity);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }
}