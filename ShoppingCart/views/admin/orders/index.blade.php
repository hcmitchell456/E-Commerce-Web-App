<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Admin Orders</h1>
        <div class="mb-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Product Management</a>
        </div>

        <!-- Pending Orders -->
        <h2 class="mt-4">Pending Orders</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders->where('Status', 'Pending') as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->UserID }}</td>
                        <td>${{ number_format($order->Total, 2) }}</td>
                        <td>{{ $order->Status }}</td>
                        <td>
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-danger btn-sm">Mark as Shipped</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        
        <hr class="my-4">

        <!-- Shipped Orders -->
        <h2 class="mt-4">Shipped Orders</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders->where('Status', 'Shipped') as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->UserID }}</td>
                        <td>${{ number_format($order->Total, 2) }}</td>
                        <td>{{ $order->Status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>