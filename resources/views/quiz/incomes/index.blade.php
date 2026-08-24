@extends('quiz.layouts.master')

@section('title', 'Incomes')
@section('page_title', 'Incomes')
@section('breadcrumb')
  <li class="breadcrumb-item active">Incomes</li>
@endsection

@section('content')
<div class="card card-outline card-success">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Income List</h3>
    <div class="card-tools">
      <a href="{{ route('quiz.incomes.create') }}" class="btn btn-success btn-sm">
        <i class="fas fa-plus"></i> Add Income
      </a>
    </div>
  </div>
  <div class="card-body table-responsive p-0">
    <table class="table table-hover text-nowrap">
      <thead>
        <tr>
          <th style="width: 50px;">#</th>
          <th>Name</th>
          <th>Category</th>
          <th class="text-right">Amount</th>
          <th class="text-center">Status</th>
          <th style="width: 120px;">Created</th>
          <th style="width: 110px;" class="text-center">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($incomes as $income)
          <tr>
            <td><span class="badge badge-secondary">{{ $income->id }}</span></td>
            <td class="font-weight-bold">{{ $income->name }}</td>
            <td><span class="badge badge-light">{{ $income->category->name }}</span></td>
            <td class="text-right text-success font-weight-bold">${{ number_format($income->amount, 2) }}</td>
            <td class="text-center">
              @if($income->status)
                <span class="badge badge-success"><i class="fas fa-check"></i> Active</span>
              @else
                <span class="badge badge-secondary"><i class="fas fa-times"></i> Inactive</span>
              @endif
            </td>
            <td><small class="text-muted">{{ $income->created_at->format('d M Y') }}</small></td>
            <td class="text-center">
              <div class="btn-group">
                <a href="{{ route('quiz.incomes.edit', $income) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                <form action="{{ route('quiz.incomes.destroy', $income) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center text-muted py-4">
              <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
              No incomes found. <a href="{{ route('quiz.incomes.create') }}">Add one</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($incomes->hasPages())
  <div class="card-footer">{{ $incomes->links() }}</div>
  @endif
</div>
@endsection
