@extends('layouts.app')

@section('title', 'Edit product')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Edit product</h1>
    <p class="page-subtitle">Update details and minimum stock alert threshold for {{ $product->name }}.</p>
  </div>
  <div class="page-actions">
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to inventory</a>
  </div>
</div>

<div class="card card-pad" style="max-inline-size: 720px;">
  <form method="POST" action="{{ route('products.update', $product) }}">
    @csrf
    @method('PUT')
    @include('products.form')
    <div style="display: flex; gap: 10px; margin-block-start: 20px;">
      <button type="submit" class="btn btn-primary">Save changes</button>
      <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
@endsection
