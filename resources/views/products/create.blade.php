@extends('layouts.app')

@section('title', 'Add product')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Add product</h1>
    <p class="page-subtitle">Create a new product item in your inventory catalog.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to inventory</a>
  </div>
</div>

<div class="card card-pad" style="max-inline-size: 720px;">
  <form method="POST" action="{{ route('products.store') }}">
    @csrf
    @include('products.form')
    <div style="display: flex; gap: 10px; margin-block-start: 20px;">
      <button type="submit" class="btn btn-primary">Save product</button>
      <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
