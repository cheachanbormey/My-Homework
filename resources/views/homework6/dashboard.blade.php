@extends('homework6.layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <h2 class="text-success">Login ជោគជ័យ!</h2>
        <p class="lead mt-3">
            គណនីដែលកំពុងប្រើប្រាស់៖ <span class="badge bg-primary fs-6">{{ Session::get('username') }}</span>
        </p>
    </div>
</div>
@endsection