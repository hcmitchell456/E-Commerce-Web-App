<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Admin Product Management</h1>
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">View Orders</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-success">Add New Product</a>
            <a href="{{ route('login') }}" class="btn btn-white">Log Out</a>
        </div>
        <div class="admin-products-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->ProductID }}</td>
                            <td>{{ $product->Name }}</td>
                            <td>
                                <img src="{{ Str::startsWith($product->ImageURL, 'products/') ? asset('storage/' . $product->ImageURL) : asset('images/products/' . $product->ImageURL) }}" 
                                     alt="{{ $product->Name }}">
                            </td>
                            <td>${{ number_format($product->Price, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product->ProductID) }}" class="btn btn-dangerS btn-sm">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product->ProductID) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>