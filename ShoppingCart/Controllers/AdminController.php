<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    protected $productModel;
    protected $orderModel;

    public function __construct(Product $productModel, Order $orderModel)
    {
        $this->productModel = $productModel;
        $this->orderModel = $orderModel;
    }

    // show all products in the admin panel
    public function index()
    {
        $products = $this->productModel->getAll();
        return view('admin.products.index', compact('products'));
    }

    // add a new product
    public function store(Request $request)
    {
        $request->validate([
            'Name' => 'required|string|max:255',
            'Price' => 'required|numeric|min:0',
            'SKU' => 'required|string|max:255',
            'Description' => 'required|string',
            'Stock' => 'required|integer|min:0',
            'Image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $request->file('Image')->store('products', 'public');

        $this->productModel->create(
            $request->only(['Name', 'Price', 'SKU', 'Description', 'Stock']),
            $imagePath
        );

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully.');
    }

    // delete a product
    public function destroy($id)
    {
        $this->productModel->delete($id);
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    // show all orders in the admin panel
    public function ordersIndex()
    {
        $orders = $this->orderModel->getAllForAdmin();
        return view('admin.orders.index', compact('orders'));
    }

    // update the status of an order
    public function updateOrderStatus(Request $request, $id)
    {
        $this->orderModel->updateStatus($id, 'Shipped');
        return redirect()->route('admin.orders.index')->with('success', 'Order status updated to Shipped.');
    }

    // show the edit form for a product
    public function edit($id)
    {
        $product = $this->productModel->findById($id);

        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', 'Product not found.');
        }

        return view('admin.products.edit', compact('product'));
    }

    // update a product
    public function update(Request $request, $id)
    {
        $request->validate([
            'Name' => 'required|string|max:255',
            'Price' => 'required|numeric|min:0',
            'SKU' => 'required|string|max:255',
            'Description' => 'required|string',
            'Stock' => 'required|integer|min:0',
            'Image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = $this->productModel->findById($id);

        $imagePath = $product->ImageURL;
        if ($request->hasFile('Image')) {
            if ($imagePath && Storage::exists('public/' . $imagePath)) {
                Storage::delete('public/' . $imagePath);
            }

            $imagePath = $request->file('Image')->store('products', 'public');
        }

        $this->productModel->update(
            $id,
            $request->only(['Name', 'Price', 'SKU', 'Description', 'Stock']),
            $imagePath
        );

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    // show the create form for a product
    public function create()
    {
        return view('admin.products.form');
    }
}