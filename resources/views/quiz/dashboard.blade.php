@extends('quiz.layouts.master')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box" style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff;">
      <div class="inner">
        <h3 style="color:#fff">{{ $totalCategories }}</h3>
        <p>Categories</p>
      </div>
      <div class="icon">
        <i class="fas fa-tags"></i>
      </div>
      <a href="{{ route('quiz.categories.index') }}" class="small-box-footer" style="color:rgba(255,255,255,0.8)">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box" style="background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff;">
      <div class="inner">
        <h3 style="color:#fff">${{ number_format($totalIncome, 2) }}</h3>
        <p>Total Income</p>
      </div>
      <div class="icon">
        <i class="fas fa-arrow-circle-up"></i>
      </div>
      <a href="{{ route('quiz.incomes.index') }}" class="small-box-footer" style="color:rgba(255,255,255,0.8)">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box" style="background: linear-gradient(135deg, #eb3349, #f45c43); color: #fff;">
      <div class="inner">
        <h3 style="color:#fff">${{ number_format($totalExpense, 2) }}</h3>
        <p>Total Expense</p>
      </div>
      <div class="icon">
        <i class="fas fa-arrow-circle-down"></i>
      </div>
      <a href="{{ route('quiz.expenses.index') }}" class="small-box-footer" style="color:rgba(255,255,255,0.8)">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box" style="background: linear-gradient(135deg, {{ $balance >= 0 ? '#f7971e, #ffd200' : '#eb3349, #f45c43' }}); color: #fff;">
      <div class="inner">
        <h3 style="color:#fff">${{ number_format($balance, 2) }}</h3>
        <p>Balance</p>
      </div>
      <div class="icon">
        <i class="fas fa-balance-scale"></i>
      </div>
      <a href="#" class="small-box-footer" style="color:rgba(255,255,255,0.8)">&nbsp;</a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card card-outline card-success" style="border-top: 3px solid #11998e;">
      <div class="card-header" style="background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff;">
        <h3 class="card-title" style="color: #fff;"><i class="fas fa-arrow-circle-up mr-1"></i> Recent Incomes</h3>
        <div class="card-tools">
          <span class="badge badge-success">{{ $recentIncomes->count() }}</span>
        </div>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Name</th>
              <th>Category</th>
              <th class="text-right">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentIncomes as $income)
              <tr>
                <td>{{ $income->name }}</td>
                <td><span class="badge badge-light">{{ $income->category->name }}</span></td>
                <td class="text-right text-success font-weight-bold">${{ number_format($income->amount, 2) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center text-muted py-4">
                  <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                  No incomes yet.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($recentIncomes->count() > 0)
      <div class="card-footer text-center">
        <a href="{{ route('quiz.incomes.index') }}" class="btn btn-outline-success btn-sm">
          View All <i class="fas fa-arrow-circle-right ml-1"></i>
        </a>
      </div>
      @endif
    </div>
  </div>

  <div class="col-md-6">
    <div class="card card-outline card-danger" style="border-top: 3px solid #eb3349;">
      <div class="card-header" style="background: linear-gradient(135deg, #eb3349, #f45c43); color: #fff;">
        <h3 class="card-title" style="color: #fff;"><i class="fas fa-arrow-circle-down mr-1"></i> Recent Expenses</h3>
        <div class="card-tools">
          <span class="badge badge-danger">{{ $recentExpenses->count() }}</span>
        </div>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Name</th>
              <th>Category</th>
              <th class="text-right">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentExpenses as $expense)
              <tr>
                <td>{{ $expense->name }}</td>
                <td><span class="badge badge-light">{{ $expense->category->name }}</span></td>
                <td class="text-right text-danger font-weight-bold">${{ number_format($expense->amount, 2) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center text-muted py-4">
                  <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                  No expenses yet.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($recentExpenses->count() > 0)
      <div class="card-footer text-center">
        <a href="{{ route('quiz.expenses.index') }}" class="btn btn-outline-danger btn-sm">
          View All <i class="fas fa-arrow-circle-right ml-1"></i>
        </a>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection
