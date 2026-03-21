@extends('layouts.admin')

@section('title', 'Inventory Ingredients')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
@php
    $ingredients = collect($ingredients ?? []);
    $categories = collect($categories ?? []);
@endphp

<div class="inventory-page">
    <nav class="inventory-tabs">
        <a href="{{ route('admin.inventory.overview') }}" class="inventory-tab">Overview</a>
        <a href="{{ route('admin.inventory.menu') }}" class="inventory-tab">Menu Items</a>
        <a href="{{ route('admin.inventory.ingredients') }}" class="inventory-tab active">Ingredients</a>
        <a href="{{ route('admin.inventory.movements') }}" class="inventory-tab">Movements</a>
        <a href="{{ route('admin.inventory.orders') }}" class="inventory-tab">Orders</a>
        <a href="{{ route('admin.inventory.waste') }}" class="inventory-tab">Waste</a>
        <a href="{{ route('admin.inventory.alerts') }}" class="inventory-tab">Alerts</a>
    </nav>

    <section class="inventory-block">
        <h3><i class="bi bi-funnel"></i>Inventory Items</h3>
        <div class="inventory-filter-row">
            <div class="inventory-search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control" placeholder="Search items by name, SKU, or barcode...">
            </div>
            <a href="{{ route('admin.inventory.overview') }}" class="btn btn-success">
                <i class="bi bi-plus me-1"></i> Add Item
            </a>
        </div>

        <div class="inventory-chip-row">
            <a href="{{ route('admin.inventory.ingredients', ['category' => 'all']) }}"
               class="category-btn {{ request('category') == 'all' || !request('category') ? 'active' : '' }}">
                All
            </a>
            @foreach($categories as $cat)
                @php $catName = data_get($cat, 'name', $cat); @endphp
                <a href="{{ route('admin.inventory.ingredients', ['category' => $catName]) }}"
                   class="category-btn {{ request('category') == $catName ? 'active' : '' }}">
                    {{ $catName }}
                </a>
            @endforeach
        </div>
    </section>

    <div class="inventory-ingredient-grid">
        @forelse($ingredients as $ingredient)
            @php
                $stock = (float) data_get($ingredient, 'stock', data_get($ingredient, 'current_stock', 0));
                $reorderPoint = (float) data_get($ingredient, 'reorder_point', 0);
                $cost = (float) data_get($ingredient, 'cost', data_get($ingredient, 'cost_per_unit', 0));
                $low = $stock <= $reorderPoint;
                $value = $stock * $cost;
            @endphp
            <article class="inventory-ingredient-card">
                <div class="inventory-ingredient-top">
                    <div>
                        <h4>{{ data_get($ingredient, 'name') }}</h4>
                        <p>{{ data_get($ingredient, 'category', '-') }} &bull; {{ data_get($ingredient, 'unit', '-') }}</p>
                    </div>
                    <div class="inventory-card-actions">
                        <button class="icon-btn"
                                type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#stockModal{{ $ingredient->id }}">
                            <i class="bi bi-arrow-up-right"></i>
                        </button>
                        <button class="icon-btn"
                                type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $ingredient->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="icon-btn"
                                type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $ingredient->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="inventory-metric-line"><span>Current Stock:</span><strong>{{ rtrim(rtrim(number_format($stock, 2), '0'), '.') }} {{ data_get($ingredient, 'unit', '') }}</strong></div>
                <div class="inventory-metric-line"><span>Reorder Point:</span><strong>{{ rtrim(rtrim(number_format($reorderPoint, 2), '0'), '.') }} {{ data_get($ingredient, 'unit', '') }}</strong></div>
                <div class="inventory-metric-line"><span>Cost per Unit:</span><strong>${{ number_format($cost, 2) }}</strong></div>

                <div class="inventory-ingredient-footer">
                    <span class="inventory-availability {{ $low ? 'low' : 'ok' }}">{{ $low ? 'Low Stock' : 'In Stock' }}</span>
                    <strong>${{ number_format($value, 2) }}</strong>
                </div>
            </article>
        @empty
            <section class="inventory-block"><p class="inventory-empty-small">No inventory items found.</p></section>
        @endforelse
    </div>
</div>

@foreach($ingredients as $ingredient)
    @php
        $ingredientStock = (float) data_get($ingredient, 'stock', data_get($ingredient, 'current_stock', 0));
        $ingredientCost = (float) data_get($ingredient, 'cost', data_get($ingredient, 'cost_per_unit', 0));
    @endphp

    <div class="modal fade" id="editModal{{ $ingredient->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5>Edit Ingredient</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <form action="{{ route('admin.ingredients.update',$ingredient->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label>Name</label>
                  <input type="text" name="name"
                         value="{{ $ingredient->name }}"
                         class="form-control">
                </div>

                <div class="col-md-6">
                  <label>Current Stock</label>
                  <input type="number" step="0.01"
                         name="stock"
                         value="{{ $ingredientStock }}"
                         class="form-control">
                </div>

                <div class="col-md-6">
                  <label>Reorder Point</label>
                  <input type="number" step="0.01"
                         name="reorder_point"
                         value="{{ data_get($ingredient, 'reorder_point', 0) }}"
                         class="form-control">
                </div>

                <div class="col-md-6">
                  <label>Cost per Unit</label>
                  <input type="number" step="0.01"
                         name="cost"
                         value="{{ $ingredientCost }}"
                         class="form-control">
                </div>

              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-success">Update Ingredient</button>
            </div>
          </form>

        </div>
      </div>
    </div>

    <div class="modal fade" id="stockModal{{ $ingredient->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5>Record Stock Movement</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <form action="{{ route('admin.ingredients.movement',$ingredient->id) }}"
                method="POST">
            @csrf

            <div class="modal-body">

              <label>Movement Type</label>
              <select name="type" class="form-select mb-3">
                <option value="purchase">Purchase</option>
                <option value="waste">Waste</option>
              </select>

              <label>Quantity</label>
              <input type="number" step="0.01"
                     name="quantity"
                     class="form-control mb-3">

              <label>Unit Cost</label>
              <input type="number" step="0.01"
                     name="unit_cost"
                     class="form-control mb-3">

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-success">Record Movement</button>
            </div>

          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="deleteModal{{ $ingredient->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center p-4">

          <h5>Delete Ingredient?</h5>
          <p class="text-muted">
            This action cannot be undone.
          </p>

          <form action="{{ route('admin.ingredients.destroy',$ingredient->id) }}"
                method="POST">
            @csrf
            @method('DELETE')

            <button class="btn btn-danger w-100 mb-2">
              Yes, Delete
            </button>
            <button type="button"
                    class="btn btn-light w-100"
                    data-bs-dismiss="modal">
              Cancel
            </button>
          </form>

        </div>
      </div>
    </div>
@endforeach
@endsection

