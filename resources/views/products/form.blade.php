<div class="form-row-2">
  <div class="form-group">
    <label class="form-label" for="name">Product name *</label>
    <input id="name" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
  </div>
  <div class="form-group">
    <label class="form-label" for="sku">SKU</label>
    <input id="sku" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. CEM-001">
  </div>
</div>

<div class="form-row-2">
  <div class="form-group">
    <label class="form-label" for="category_id">Category</label>
    <select id="category_id" name="category_id" class="form-select">
      <option value="">Uncategorized</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="form-group">
    <label class="form-label" for="unit">Unit *</label>
    <input id="unit" name="unit" class="form-control" value="{{ old('unit', $product->unit ?? 'piece') }}" required>
  </div>
</div>

<div class="form-group" style="max-inline-size: 280px;">
  <label class="form-label" for="minimum_stock">Minimum stock alert *</label>
  <input id="minimum_stock" type="number" step="0.01" min="0" name="minimum_stock" class="form-control tabular-nums" value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}" required>
</div>

<p class="cell-sub" style="margin-block-start: 8px;">Add opening inventory using Stock in to preserve transaction history.</p>
