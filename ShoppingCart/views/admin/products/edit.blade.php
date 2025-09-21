<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Edit Product</h1>
        <form action="{{ route('admin.products.update', $product->ProductID) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="Name" class="form-label">Product Name</label>
                <input type="text" name="Name" id="Name" class="form-control" value="{{ $product->Name }}" required>
            </div>

            <div class="mb-3">
                <label for="Price" class="form-label">Price</label>
                <input type="number" name="Price" id="Price" class="form-control" value="{{ $product->Price }}" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="SKU" class="form-label">SKU</label>
                <input type="text" name="SKU" id="SKU" class="form-control" value="{{ $product->SKU }}" required>
            </div>

            <div class="mb-3">
                <label for="Description" class="form-label">Description</label>
                <textarea name="Description" id="Description" class="form-control" rows="4" required>{{ $product->Description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="Stock" class="form-label">Stock Quantity</label>
                <input type="number" name="Stock" id="Stock" class="form-control" value="{{ $product->Stock }}" required>
            </div>

            <div class="mb-3">
                <label for="Image" class="form-label">Product Image</label>
                <input type="file" name="Image" id="Image" class="form-control" accept="image/*">
                <small class="text-muted">Leave blank to keep the current image.</small>
                <div class="mt-2">
                    <img src="{{ Str::startsWith($product->ImageURL, 'products/') ? asset('storage/' . $product->ImageURL) : asset('images/products/' . $product->ImageURL) }}" 
                         alt="{{ $product->Name }}" 
                         class="img-fluid" 
                         style="max-width: 200px;">
                </div>
            </div>

            <button type="submit" class="btn btn-danger w-100">Update Product</button>
        </form>
        <div class="mt-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary w-100">Back to Product List</a>
        </div>
    </div>
</body>
</html>