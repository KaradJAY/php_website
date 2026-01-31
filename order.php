<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-4">
        <h2 class="mb-4">My Orders</h2>

        <!-- Order 1 -->
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Order #12345</h5>
                <span class="badge bg-success">Delivered</span>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <img src="78.jpg" alt="Product" class="img-fluid rounded">
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Product Name:</strong> Stylish Sneakers</p>
                        <p class="mb-1"><strong>Quantity:</strong> 3</p>
                        <p class="mb-0"><strong>Total Price:</strong> $120</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-primary btn-sm">View Details</button>
                        <button class="btn btn-outline-secondary btn-sm">Download Invoice</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order 2 -->
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Order #12346</h5>
                <span class="badge bg-warning text-dark">Processing</span>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <img src="79.jpg" alt="Product" class="img-fluid rounded">
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Product Name:</strong> Classic Leather Jacket</p>
                        <p class="mb-1"><strong>Quantity:</strong> 1</p>
                        <p class="mb-0"><strong>Total Price:</strong> $199</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-primary btn-sm">View Details</button>
                        <button class="btn btn-outline-secondary btn-sm">Download Invoice</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order 3 -->
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Order #12347</h5>
                <span class="badge bg-danger">Cancelled</span>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <img src="backg.jpg" alt="Product" class="img-fluid rounded">
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Product Name:</strong> Smart Watch</p>
                        <p class="mb-1"><strong>Quantity:</strong> 2</p>
                        <p class="mb-0"><strong>Total Price:</strong> $250</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-danger btn-sm">Reorder</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
