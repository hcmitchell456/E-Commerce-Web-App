<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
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
        @if ($welcomeBackMessage)
            <div class="alert alert-info text-center">
                {{ $welcomeBackMessage }}
            </div>
        @endif
        <h1 class="text-center">Your Cart</h1>
        <hr class="title-line">
        @if ($cart && $cartItems->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $item)
                        <tr>
                            <td>
                                <img src="{{ Str::startsWith($item->ProductImageURL, 'products/') ? asset('storage/' . $item->ProductImageURL) : asset('images/products/' . $item->ProductImageURL) }}" 
                                     alt="{{ $item->ProductName }}" 
                                     style="height: 50px; width: 50px; object-fit: cover; margin-right: 10px;">
                                {{ $item->ProductName }}
                            </td>
                            <td>
                                <form action="{{ route('cart.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="ProductID" value="{{ $item->ProductID }}">
                                    <input type="number" name="Quantity" value="{{ $item->Quantity }}" min="1" class="form-control">
                                    <button type="submit" class="btn btn-danger btn-sm mt-2">Update</button>
                                </form>
                            </td>
                            <td>${{ number_format($item->ProductPrice, 2) }}</td>
                            <td>${{ number_format($item->ProductPrice * $item->Quantity, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $item->ProductID) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-end">
                <h4 id="cart-total">Total: ${{ number_format($cartItems->sum(fn($item) => $item->Quantity * $item->ProductPrice), 2) }}</h4>
            </div>
            <div class="text-end mt-3">
                <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
            </div>
        @else
            <p class="text-center">Your cart is empty.</p>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>