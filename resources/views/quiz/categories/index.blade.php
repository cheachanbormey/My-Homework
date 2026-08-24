@extends('quiz.layouts.master')

@section('title', 'Categories')
@section('page_title', 'Categories')
@section('breadcrumb')
  <li class="breadcrumb-item active">Categories</li>
@endsection

@section('content')
<div class="card card-outline card-info">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Category List</h3>
    <div class="card-tools">
      <a href="{{ route('quiz.categories.create') }}" class="btn btn-info btn-sm">
        <i class="fas fa-plus"></i> Add Category
      </a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
      <thead>
        <tr>
          <th style="width: 50px;">#</th>
          <th>Name</th>
          <th class="text-center">Incomes</th>
          <th class="text-center">Expenses</th>
          <th style="width: 120px;">Created</th>
          <th style="width: 110px;" class="text-center">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $category)
          <tr>
            <td><span class="badge badge-secondary">{{ $category->id }}</span></td>
            <td class="font-weight-bold">{{ $category->name }}</td>
            <td class="text-center"><span class="badge badge-success">{{ $category->incomes_count }}</span></td>
            <td class="text-center"><span class="badge badge-danger">{{ $category->expenses_count }}</span></td>
            <td><small class="text-muted">{{ $category->created_at->format('d M Y') }}</small></td>
            <td class="text-center">
              <div class="btn-group">
                <a href="{{ route('quiz.categories.edit', $category) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                <form action="{{ route('quiz.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4">
              <i class="fas fa-tags fa-2x mb-2 d-block"></i>
              No categories found. <a href="{{ route('quiz.categories.create') }}">Create one</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($categories->hasPages())
  <div class="card-footer">{{ $categories->links() }}</div>
  @endif
</div>
@endsection
