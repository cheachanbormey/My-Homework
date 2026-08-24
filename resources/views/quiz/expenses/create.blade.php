@extends('quiz.layouts.master')

@section('title', 'Add Expense')
@section('page_title', 'Add Expense')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('quiz.expenses.index') }}">Expenses</a></li>
  <li class="breadcrumb-item active">Add</li>
@endsection

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card card-danger card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Create New Expense</h3>
      </div>
      <form action="{{ route('quiz.expenses.store') }}" method="POST">
        @csrf
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="name">Expense Name <span class="text-danger">*</span></label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-file-alt"></i></span>
                  </div>
                  <input type="text" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Rent, Food, Transport" required>
                  @if($errors->has('name'))
                    <span class="invalid-feedback">{{ $errors->first('name') }}</span>
                  @endif
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="category_id">Category <span class="text-danger">*</span></label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-tags"></i></span>
                  </div>
                  <select class="form-control custom-select {{ $errors->has('category_id') ? 'is-invalid' : '' }}" id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                      <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                  </select>
                  @if($errors->has('category_id'))
                    <span class="invalid-feedback">{{ $errors->first('category_id') }}</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="amount">Amount ($) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                  </div>
                  <input type="number" class="form-control {{ $errors->has('amount') ? 'is-invalid' : '' }}" id="amount" name="amount" value="{{ old('amount') }}" min="0" step="0.01" placeholder="0.00" required>
                  @if($errors->has('amount'))
                    <span class="invalid-feedback">{{ $errors->first('amount') }}</span>
                  @endif
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="status">Status <span class="text-danger">*</span></label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                  </div>
                  <select class="form-control custom-select {{ $errors->has('status') ? 'is-invalid' : '' }}" id="status" name="status" required>
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                  </select>
                  @if($errors->has('status'))
                    <span class="invalid-feedback">{{ $errors->first('status') }}</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-danger"><i class="fas fa-save"></i> Save</button>
          <a href="{{ route('quiz.expenses.index') }}" class="btn btn-default float-right">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box bg-light">
      <span class="info-box-icon"><i class="fas fa-info-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">About Expenses</span>
        <span class="info-box-number">Expense represents money you spend. Categorize them to track where your money goes.</span>
      </div>
    </div>
  </div>
</div>
@endsection
