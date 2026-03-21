

@extends('layouts.admin')

@section('content')
<style>
.poc-wrap { max-width: 980px; margin: 0 auto; }
    .poc-title { font-size: 28px; font-weight: 700; color: #0f172a; margin: 0 0 10px; }
    .poc-divider { border-top: 1px solid #dfe3e8; margin-bottom: 18px; }
    .poc-card { background: #fff; border: 1px solid #dfe3e8; border-radius: 14px; overflow: hidden; }
    .poc-head { padding: 14px 18px; border-bottom: 1px solid #e7ebf0; font-size: 16px; color: #334155; display: flex; align-items: center; gap: 12px; }
    .poc-head i { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; background: #0d6efd; color: #fff; border-radius: 8px; }
    .poc-body { padding: 18px; }
    .poc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .poc-label { display: block; font-size: 14px; color: #334155; margin-bottom: 6px; }
    .poc-input, .poc-select { width: 100%; height: 44px; border: 1px solid #d9dee5; border-radius: 10px; padding: 0 12px; font-size: 14px; background: #f3f4f6; }
    .poc-actions { padding-top: 14px; display: flex; gap: 10px; justify-content: flex-end; }
    .poc-btn { height: 44px; border: 0; border-radius: 10px; padding: 0 16px; font-size: 14px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; }
    .poc-btn.cancel { background: #eef2f7; color: #334155; }
    .poc-btn.save { background: #34c759; color: #fff; }
    @media (max-width: 800px) { .poc-grid { grid-template-columns: 1fr; } }
</style>

<div class="poc-wrap">
    <h1 class="poc-title">Add Override</h1>
    <div class="poc-divider"></div>

    <section class="poc-card">
        <div class="poc-head">
            <i class="bi bi-plus-lg"></i>
            <span>CREATE OVERRIDE</span>
        </div>
        <div class="poc-body">
            {{-- UI only form (no controller save) --}}
            <div class="poc-grid">
                <div>
                    <label class="poc-label">Room *</label>
                    <select class="poc-select">
                        <option>Select Room</option>
                        <option>Superior Room</option>
                        <option>Deluxe Room</option>
                    </select>
                </div>
                <div>
                    <label class="poc-label">Date *</label>
                    <input class="poc-input" type="date">
                </div>
                <div>
                    <label class="poc-label">Override Price *</label>
                    <input class="poc-input" type="number" placeholder="Enter override price">
                </div>
                <div>
                    <label class="poc-label">Status *</label>
                    <select class="poc-select">
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="poc-actions">
                <a href="{{ route('pricing.overrides.index') }}" class="poc-btn cancel">Cancel</a>
                <a href="{{ route('pricing.overrides.index') }}" class="poc-btn save">Save Override</a>
            </div>
        </div>
    </section>
</div>
@endsection


