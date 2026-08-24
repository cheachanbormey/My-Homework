@extends('quiz.layouts.master')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('quiz.categories.index') }}">Categories</a></li>
  <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card card-warning card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Edit Category: {{ $category->name }}</h3>
      </div>
      <form action="{{ route('quiz.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
          <div class="form-group">
            <label for="name">Category Name <span class="text-danger">*</span></label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-tag"></i></span>
              </div>
              <input type="text" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="name" name="name" value="{{ old('name', $category->name) }}" required>
              @if($errors->has('name'))
                <span class="invalid-feedback">{{ $errors->first('name') }}</span>
              @endif
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
          <a href="{{ route('quiz.categories.index') }}" class="btn btn-default float-right">Cancel</a>
        </div>
      </form>
    </div>
  </div>
  <div class="col-md-6">
    <div class="info-box bg-light">
      <span class="info-box-icon"><i class="fas fa-info-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Category Info</span>
        <span class="info-box-number">
          Incomes: <span class="badge badge-success">{{ $category->incomes_count }}</span>
          Expenses: <span class="badge badge-danger">{{ $category->expenses_count }}</span>
        </span>
      </div>
    </div>
  </div>
</div>
@endsection
