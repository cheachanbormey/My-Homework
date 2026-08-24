<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Income & Expense') | Quiz</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  @yield('css')
  <style>
    .main-header.navbar { background: linear-gradient(135deg, #667eea, #764ba2) !important; box-shadow: 0 2px 15px rgba(102,126,234,0.3); }
    .main-header.navbar .nav-link { color: rgba(255,255,255,0.85) !important; }
    .main-header.navbar .nav-link:hover { color: #fff !important; }
    .main-sidebar { background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%) !important; }
    .main-sidebar .brand-link { border-bottom: 1px solid rgba(255,255,255,0.1); }
    .main-sidebar .nav-sidebar .nav-link { color: rgba(255,255,255,0.7); border-radius: 8px; margin: 2px 10px; transition: all 0.2s; }
    .main-sidebar .nav-sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,0.1); }
    .main-sidebar .nav-sidebar .nav-link.active { background: linear-gradient(135deg, #667eea, #764ba2) !important; color: #fff; box-shadow: 0 2px 10px rgba(102,126,234,0.4); }
    .main-sidebar .nav-header { color: rgba(255,255,255,0.35); letter-spacing: 1px; }
    .small-box { border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.2s; }
    .small-box:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    .small-box h3 { font-size: 2rem; font-weight: 700; }
    .small-box .icon { opacity: 0.15; }
    .content-wrapper { background: #f4f6f9; }
    .card { border-radius: 12px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
    .card-header { border-radius: 12px 12px 0 0; }
    .page-header { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; padding: 1.5rem 0; margin-bottom: 1.5rem; }
    .page-header h1 { color: #fff; font-weight: 700; }
    .page-header .breadcrumb { background: transparent; }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.7); }
    .page-header .breadcrumb-item.active { color: #fff; }
    .page-header .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.5); }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('quiz.dashboard') }}" class="nav-link">Home</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <span class="nav-link text-muted">
          <i class="fas fa-calendar-alt mr-1"></i> {{ date('l, d M Y') }}
        </span>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('quiz.dashboard') }}" class="brand-link" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
      <img src="https://ui-avatars.com/api/?name=Q&background=667eea&color=fff&bold=true&rounded=true" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9; width:33px; height:33px;">
      <span class="brand-text font-weight-bold" style="color:#fff;">Quiz <small class="d-block" style="font-size:0.6rem; font-weight:300; letter-spacing:0.5px; color:rgba(255,255,255,0.5);">Income & Expense</small></span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="https://ui-avatars.com/api/?name=Admin&background=667eea&color=fff&rounded=true&bold=true" class="elevation-2" alt="User Image" style="width:35px;height:35px;">
        </div>
        <div class="info">
          <a href="#" class="d-block" style="color:#fff;">Admin</a>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('quiz.dashboard') }}" class="nav-link {{ request()->routeIs('quiz.dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-header">MANAGEMENT</li>
          <li class="nav-item">
            <a href="{{ route('quiz.categories.index') }}" class="nav-link {{ request()->routeIs('quiz.categories.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tags"></i>
              <p>Categories</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('quiz.incomes.index') }}" class="nav-link {{ request()->routeIs('quiz.incomes.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-arrow-circle-up text-success"></i>
              <p>Incomes</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('quiz.expenses.index') }}" class="nav-link {{ request()->routeIs('quiz.expenses.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-arrow-circle-down text-danger"></i>
              <p>Expenses</p>
            </a>
          </li>
          <li class="nav-header">OTHERS</li>
          <li class="nav-item">
            <a href="{{ url('/') }}" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>Back to Home</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="page-header">
      <div class="container-fluid">
        <div class="row mb-0">
          <div class="col-sm-6">
            <h1>@yield('page_title', 'Dashboard')</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('quiz.dashboard') }}"><i class="fas fa-home"></i></a></li>
              @yield('breadcrumb')
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            <strong>Please fix the following errors:</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <ul class="mb-0 mt-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </div>
    </section>
  </div>

  <footer class="main-footer" style="background: #fff; border-top: 1px solid #e9ecef;">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 2.0
    </div>
    <strong style="color: #667eea;">&copy; {{ date('Y') }} Income & Expense Management.</strong> All rights reserved.
  </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@yield('js')
</body>
</html>
