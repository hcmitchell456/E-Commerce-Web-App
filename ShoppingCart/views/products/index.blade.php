<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
 
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">
                GuitarFinder
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-white">
                                Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h1 class="text-center"> Our Products</h1>
        <hr class="title-line"> 
        <div class="row g-3 justify-content-center mt-4"> 
            @foreach ($products as $product)
                <div class="col" style="flex: 0 0 calc(20% - 10px); max-width: calc(20% - 10px);">
                    <a href="{{ route('products.show', $product->ProductID) }}" class="card product-listing-card text-decoration-none h-100">
                        <img src="{{ Str::startsWith($product->ImageURL, 'products/') ? asset('storage/' . $product->ImageURL) : asset('images/products/' . $product->ImageURL) }}" 
                             class="card-img-top" 
                             alt="{{ $product->Name }}">
                        <div class="card-body d-flex flex-column"> 
                            <h5 class="card-title text-dark">{{ $product->Name }}</h5>
                            <p class="card-text text-dark">${{ number_format($product->Price, 2) }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>