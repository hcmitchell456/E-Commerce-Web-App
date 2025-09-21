<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    protected $productModel;

    public function __construct(Product $productModel)
    {
        $this->productModel = $productModel;
    }

    // lists all products
    public function index()
    {
        $products = $this->productModel->getAll();
        return view('products.index', compact('products'));
    }

    // shows a single product
    public function show($id)
    {
        $product = $this->productModel->findById($id);

        if (!$product) {
            abort(404, 'Product not found.');
        }

        return view('products.show', compact('product'));
    }

    // creates or updates a product
    public function store(Request $request)
    {
        $request->validate([
            'SKU' => 'required|unique:products,SKU,' . $request->input('ProductID') . ',ProductID',
            'Name' => 'required',
            'Price' => 'required|numeric',
            'Stock' => 'required|integer',
        ]);

        if ($request->input('ProductID')) {
            $this->productModel->update(
                $request->input('ProductID'),
                $request->only(['SKU', 'Name', 'Description', 'Price', 'Stock']),
                $request->input('ImageURL')
            );
        } else {
            $this->productModel->create(
                $request->only(['SKU', 'Name', 'Description', 'Price', 'Stock']),
                $request->input('ImageURL')
            );
        }

        return redirect()->route('admin.products.index')->with('success', 'Product saved successfully.');
    }

    // deletes a product
    public function destroy($id)
    {
        $deleted = $this->productModel->delete($id);

        if (!$deleted) {
            abort(404, 'Product not found.');
        }

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}