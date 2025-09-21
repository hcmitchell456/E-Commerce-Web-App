<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Product
{
    public function getAll()
    {
        return DB::table('products')
            ->orderBy('ProductID', 'asc')
            ->get();
    }

    public function findById($id)
    {
        return DB::table('products')
            ->where('ProductID', $id)
            ->first();
    }

    public function create(array $data, $imagePath)
    {
        return DB::table('products')->insert([
            'Name' => $data['Name'],
            'Price' => $data['Price'],
            'SKU' => $data['SKU'],
            'Description' => $data['Description'],
            'Stock' => $data['Stock'],
            'ImageURL' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function update($id, array $data, $imagePath = null)
    {
        $updateData = [
            'Name' => $data['Name'],
            'Price' => $data['Price'],
            'SKU' => $data['SKU'],
            'Description' => $data['Description'],
            'Stock' => $data['Stock'],
            'updated_at' => now(),
        ];

        if ($imagePath) {
            $updateData['ImageURL'] = $imagePath;
        }

        return DB::table('products')
            ->where('ProductID', $id)
            ->update($updateData);
    }

    public function delete($id)
    {
        return DB::table('products')
            ->where('ProductID', $id)
            ->delete();
    }
}