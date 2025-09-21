<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Order
{
    public function getAllByUserId($userId)
    {
        return DB::table('orders')
            ->where('UserID', $userId)
            ->orderBy('id', 'asc')
            ->get();
    }

    public function findById($id)
    {
        return DB::table('orders')
            ->where('id', $id)
            ->first();
    }

    public function getAllForAdmin()
    {
        return DB::table('orders')
            ->select('id', 'UserID', 'Total', 'Status', 'ShippingInfo')
            ->orderBy('id', 'asc')
            ->get();
    }
    
    public function create($userId, $totalAmount, $shippingInfo)
    {
        return DB::table('orders')->insertGetId([
            'UserID' => $userId,
            'Total' => $totalAmount,
            'Status' => 'Pending',
            'ShippingInfo' => $shippingInfo,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function getItems($orderId)
    {
        return DB::table('order_items')
            ->join('products', 'order_items.ProductID', '=', 'products.ProductID')
            ->where('OrderID', $orderId)
            ->select(
                'order_items.*', 
                'products.Name as ProductName', 
                'products.Price as ProductPrice'
            )
            ->get();
    }

    public function addItem($orderId, $productId, $quantity, $price)
    {
        return DB::table('order_items')->insert([
            'OrderID' => $orderId,
            'ProductID' => $productId,
            'Quantity' => $quantity,
            'Price' => $price,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function updateStatus($id, $status)
    {
        return DB::table('orders')
            ->where('id', $id)
            ->update([
                'Status' => $status,
                'updated_at' => now(),
            ]);
    }
}