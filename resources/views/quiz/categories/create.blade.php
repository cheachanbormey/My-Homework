@extends('quiz.layouts.master')

@section('title', 'Add Category')
@section('page_title', 'Add Category')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('quiz.categories.index') }}">Categories</a></li>
  <li class="breadcrumb-item active">Add</li>
@endsection

@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Create New Category</h3>
      </div>
      <form action="{{ route('quiz.categories.store') }}" method="POST">
        @csrf
        <div class="card-body">
          <div class="form-group">
            <label for="name">Category Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-tag"></i></span>
              </div>
              <input type="text" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="name" name="name" value="{{ old('name') }}" placeholder="Enter category name" required>
              @if($errors->has('name'))
                <span class="invalid-feedback">{{ $errors->first('name') }}</span>
              @endif
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
          <a href="{{ route('quiz.categories.index') }}" class="btn btn-default float-right">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <div class="col-md-6">
    <div class="info-box bg-light">
      <span class="info-box-icon"><i class="fas fa-info-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">About Categories</span>
        <span class="info-box-number">Categories help organize your incomes and expenses (e.g. Salary, Food, Transport).</span>
      </div>
    </div>
  </div>
</div>
@endsection
