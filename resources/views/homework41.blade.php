<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body { background: #f0f2f5; min-height: 100vh; }
    .navbar-custom { background: linear-gradient(135deg, #1e3c72, #2a5298); box-shadow: 0 2px 15px rgba(0,0,0,0.15); }
    .navbar-custom .navbar-brand { color: #fff; font-weight: 700; letter-spacing: 1px; }
    .navbar-custom .nav-link { color: rgba(255,255,255,0.85); transition: color 0.2s; }
    .navbar-custom .nav-link:hover { color: #fff; }
    .page-header { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; padding: 2rem 0; margin-bottom: 2rem; }
    .page-header h2 { font-weight: 700; margin: 0; }
    .page-header p { opacity: 0.85; margin: 0; }
    .btn-glow { box-shadow: 0 4px 15px rgba(0,0,0,0.15); transition: all 0.3s ease; }
    .btn-glow:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }
    .table-card { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); background: #fff; }
    .table-card thead { background: linear-gradient(135deg, #1e3c72, #2a5298); }
    .table-card thead th { color: #fff; font-weight: 600; border: none; padding: 1rem 0.75rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .table-card tbody td { padding: 0.85rem 0.75rem; vertical-align: middle; border-color: #f0f2f5; }
    .table-card tbody tr:hover { background: #f8f9ff; }
    .table-card tbody tr:last-child td { border-bottom: none; }
    .product-thumb { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 2px solid #e9ecef; }
    .btn-action { border-radius: 8px; font-size: 0.8rem; padding: 0.35rem 0.75rem; font-weight: 500; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="fas fa-cog me-2"></i>Admin Page
    </a>
    <div class="d-flex align-items-center">
      <a href="#" class="nav-link me-3"><i class="fab fa-telegram me-1"></i>089780795</a>
      <a href="#" class="nav-link"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h2><i class="fas fa-boxes me-2"></i>Products Management</h2>
        <p>Create, edit, and manage your products</p>
      </div>
      <div>
        <a href="/homework4" class="btn btn-light btn-glow me-2"><i class="fas fa-store me-1"></i>View Store</a>
        <a href="/homework41/create" class="btn btn-warning btn-glow"><i class="fas fa-plus me-1"></i>Create Product</a>
      </div>
    </div>
  </div>
</div>

<div class="container mb-5">
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0" style="border-radius:12px;background:#d4edda;">
      <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="table-card">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th style="width:60px;">ID</th>
            <th style="width:70px;">Photo</th>
            <th>Name</th>
            <th>Price</th>
            <th>Description</th>
            <th style="width:160px;" class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($products as $product)
          <tr>
            <td><span class="badge bg-secondary" style="border-radius:8px;">#{{ $product->id }}</span></td>
            <td>
              @if ($product->photo)
                <img src="{{ str_starts_with($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo) }}" class="product-thumb" alt="{{ $product->name }}">
              @else
                <div class="product-thumb d-flex align-items-center justify-content-center bg-light">
                  <i class="fas fa-image text-muted"></i>
                </div>
              @endif
            </td>
            <td class="fw-semibold">{{ $product->name }}</td>
            <td><span class="text-success fw-bold">${{ number_format($product->price, 2) }}</span></td>
            <td class="text-muted" style="max-width:250px;">{{ Str::limit($product->description, 60) }}</td>
            <td class="text-center">
              <a href="/homework41/{{ $product->id }}/edit" class="btn btn-outline-primary btn-action me-1">
                <i class="fas fa-edit me-1"></i>Edit
              </a>
              <button type="button" class="btn btn-outline-danger btn-action">
                <i class="fas fa-trash me-1"></i>Delete
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-5">
              <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
              <h5 class="text-muted">No products found</h5>
              <a href="/homework41/create" class="btn btn-primary btn-glow mt-2"><i class="fas fa-plus me-1"></i>Create Your First Product</a>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
