<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Homework 4 - Products</title>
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
    .product-card { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; background: #fff; }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 12px 40px rgba(0,0,0,0.15); }
    .product-card .card-img-top { height: 220px; object-fit: cover; }
    .product-card .card-body { padding: 1.25rem; }
    .product-card .card-title { font-weight: 700; color: #1a1a2e; font-size: 1.1rem; margin-bottom: 0.5rem; }
    .product-card .card-text { color: #6c757d; font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .product-card .price-tag { background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff; padding: 0.4rem 1rem; border-radius: 20px; font-weight: 700; font-size: 0.95rem; display: inline-block; }
    .empty-state { padding: 4rem 2rem; text-align: center; }
    .empty-state i { font-size: 4rem; color: #dee2e6; margin-bottom: 1rem; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="fas fa-store me-2"></i>Product Store
    </a>
    <div class="d-flex align-items-center">
      <a href="#" class="nav-link me-3"><i class="fab fa-telegram me-1"></i>089780795</a>
      <a href="#" class="nav-link"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h2><i class="fas fa-box-open me-2"></i>Our Products</h2>
        <p>Browse our latest collection</p>
      </div>
      <div>
        <a href="/homework41" class="btn btn-light btn-glow me-2"><i class="fas fa-cog me-1"></i>Manage</a>
        <a href="/homework41/create" class="btn btn-warning btn-glow"><i class="fas fa-plus me-1"></i>Add Product</a>
      </div>
    </div>
  </div>
</div>

<div class="container mb-5">
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    @forelse ($products as $product)
    <div class="col">
      <div class="card product-card h-100">
        @php
          $photoSrc = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop';
          if ($product->photo) {
              $photoSrc = str_starts_with($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo);
          }
        @endphp
        <img src="{{ $photoSrc }}" class="card-img-top" alt="{{ $product->name }}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">{{ $product->name }}</h5>
          <p class="card-text flex-grow-1">{{ $product->description }}</p>
          <div class="mt-auto">
            <span class="price-tag">${{ number_format($product->price, 2) }}</span>
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12">
      <div class="empty-state">
        <i class="fas fa-box-open d-block"></i>
        <h5 class="text-muted">No products yet</h5>
        <p class="text-muted mb-3">Start by adding your first product to the store.</p>
        <a href="/homework41/create" class="btn btn-primary btn-glow"><i class="fas fa-plus me-1"></i>Add Your First Product</a>
      </div>
    </div>
    @endforelse
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
