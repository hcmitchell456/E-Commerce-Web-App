<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Cart
{
    public function findByUserId($userId)
    {
        return DB::table('carts')
            ->where('UserID', $userId)
            ->first();
    }

    public function create($userId)
    {
        return DB::table('carts')->insertGetId([
            'UserID' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function getCartItems($cartId)
    {
        return DB::table('cart_items')
            ->join('products', 'cart_items.ProductID', '=', 'products.ProductID')
            ->where('CartID', $cartId)
            ->select(
                'cart_items.*',
                'products.Name as ProductName',
                'products.Price as ProductPrice',
                'products.ImageURL as ProductImageURL'
            )
            ->get();
    }

    public function addItem($cartId, $productId)
    {
        return DB::table('cart_items')->insert([
            'CartID' => $cartId,
            'ProductID' => $productId,
            'Quantity' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function removeItem($productId)
    {
        return DB::table('cart_items')
            ->where('ProductID', $productId)
            ->delete();
    }

    public function updateItemQuantity($productId, $quantity)
    {
        return DB::table('cart_items')
            ->where('ProductID', $productId)
            ->update([
                'Quantity' => $quantity,
                'updated_at' => now(),
            ]);
    }

    public function clearItems($cartId)
    {
        return DB::table('cart_items')
            ->where('CartID', $cartId)
            ->delete();
    }
}