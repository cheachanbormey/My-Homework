@extends('quiz.layouts.master')

@section('title', 'Expenses')
@section('page_title', 'Expenses')
@section('breadcrumb')
  <li class="breadcrumb-item active">Expenses</li>
@endsection

@section('content')
<div class="card card-outline card-danger">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Expense List</h3>
    <div class="card-tools">
      <a href="{{ route('quiz.expenses.create') }}" class="btn btn-danger btn-sm">
        <i class="fas fa-plus"></i> Add Expense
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
        @forelse($expenses as $expense)
          <tr>
            <td><span class="badge badge-secondary">{{ $expense->id }}</span></td>
            <td class="font-weight-bold">{{ $expense->name }}</td>
            <td><span class="badge badge-light">{{ $expense->category->name }}</span></td>
            <td class="text-right text-danger font-weight-bold">${{ number_format($expense->amount, 2) }}</td>
            <td class="text-center">
              @if($expense->status)
                <span class="badge badge-success"><i class="fas fa-check"></i> Active</span>
              @else
                <span class="badge badge-secondary"><i class="fas fa-times"></i> Inactive</span>
              @endif
            </td>
            <td><small class="text-muted">{{ $expense->created_at->format('d M Y') }}</small></td>
            <td class="text-center">
              <div class="btn-group">
                <a href="{{ route('quiz.expenses.edit', $expense) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                <form action="{{ route('quiz.expenses.destroy', $expense) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
              No expenses found. <a href="{{ route('quiz.expenses.create') }}">Add one</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($expenses->hasPages())
  <div class="card-footer">{{ $expenses->links() }}</div>
  @endif
</div>
@endsection
