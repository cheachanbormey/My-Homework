@extends('H7.layouts.app')

@section('content')
<div class="alert alert-success">
    Login ជោគជ័យ! សូមស្វាគមន៍ {{ Auth::user()->name }}
</div>
@endsection
