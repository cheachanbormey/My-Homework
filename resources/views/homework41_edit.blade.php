<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body { background: #f0f2f5; min-height: 100vh; }
    .navbar-custom { background: linear-gradient(135deg, #1e3c72, #2a5298); box-shadow: 0 2px 15px rgba(0,0,0,0.15); }
    .navbar-custom .navbar-brand { color: #fff; font-weight: 700; letter-spacing: 1px; }
    .navbar-custom .nav-link { color: rgba(255,255,255,0.85); transition: color 0.2s; }
    .navbar-custom .nav-link:hover { color: #fff; }
    .page-header { background: linear-gradient(135deg, #f093fb, #f5576c); color: #fff; padding: 2rem 0; margin-bottom: 2rem; }
    .page-header h2 { font-weight: 700; margin: 0; }
    .page-header p { opacity: 0.85; margin: 0; }
    .btn-glow { box-shadow: 0 4px 15px rgba(0,0,0,0.15); transition: all 0.3s ease; }
    .btn-glow:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }
    .form-card { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); background: #fff; }
    .form-card .card-header { background: linear-gradient(135deg, #f093fb, #f5576c); color: #fff; font-weight: 700; border: none; padding: 1.25rem 1.5rem; }
    .form-card .card-body { padding: 2rem; }
    .form-label { font-weight: 600; color: #495057; font-size: 0.9rem; margin-bottom: 0.4rem; }
    .form-control { border-radius: 10px; border: 2px solid #e9ecef; padding: 0.6rem 1rem; transition: all 0.2s; }
    .form-control:focus { border-color: #f5576c; box-shadow: 0 0 0 0.2rem rgba(245,87,108,0.15); }
    .current-photo { border-radius: 12px; border: 3px solid #e9ecef; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .btn-submit { background: linear-gradient(135deg, #f093fb, #f5576c); border: none; border-radius: 10px; padding: 0.6rem 2rem; font-weight: 600; }
    .btn-submit:hover { background: linear-gradient(135deg, #e07bea, #e04559); transform: translateY(-1px); }
    .btn-back { border-radius: 10px; font-weight: 600; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="fas fa-cog me-2"></i>Admin Page
    </a>
    <div class="d-flex align-items-center">
      <a href="/homework4" class="nav-link me-3"><i class="fas fa-store me-1"></i>Store</a>
      <a href="/homework41" class="nav-link"><i class="fas fa-boxes me-1"></i>Products</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h2><i class="fas fa-edit me-2"></i>Edit Product</h2>
        <p>Update product information</p>
      </div>
      <a href="/homework41" class="btn btn-light btn-glow"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
    </div>
  </div>
</div>

<div class="container mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="form-card card">
        <div class="card-header">
          <i class="fas fa-box me-2"></i>Product Details
        </div>
        <div class="card-body">
          <form action="/homework41/{{ $product->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-camera me-1"></i>Photo (Upload)</label>
              <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
              @if ($product->photo)
                <div class="mt-2">
                  <img src="{{ str_starts_with($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo) }}" width="120" height="80" class="current-photo" style="object-fit:cover;">
                  <small class="text-muted ms-2">Current photo</small>
                </div>
              @endif
              @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-link me-1"></i>Photo (URL)</label>
              <input type="url" name="photo_url" class="form-control @error('photo_url') is-invalid @enderror" value="{{ old('photo_url', str_starts_with($product->photo ?? '', 'http') ? $product->photo : '') }}" placeholder="https://example.com/image.jpg">
              @error('photo_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-tag me-1"></i>Name</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" placeholder="Enter product name" required>
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-dollar-sign me-1"></i>Price</label>
              <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" placeholder="0.00" required>
              @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
              <label class="form-label"><i class="fas fa-align-left me-1"></i>Description</label>
              <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
              @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-submit text-white"><i class="fas fa-save me-1"></i>Update Product</button>
              <a href="/homework41" class="btn btn-outline-secondary btn-back"><i class="fas fa-times me-1"></i>Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
