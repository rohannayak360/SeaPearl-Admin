@extends('layouts.admin')

@section('content')
<style>
.card{max-width:720px}
.card-body{padding:18px 22px}
.section-title{font-size:13px;font-weight:600;color:#6b7280}

.form-label{font-size:13px;margin-bottom:6px}
.form-control{background:#eef1f5;border:none;height:38px;font-size:14px}
.form-control:focus{background:#eef1f5;box-shadow:none}

.btn-submit{background:#22c55e;border:none;padding:6px 20px;font-size:14px}
.btn-submit:hover{background:#16a34a}
</style>

<h2 class="fw-bold mb-4">Edit Coupon</h2>

<div class="card border-0 shadow-sm">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="section-title">COUPON DETAILS</div>
</div>

<form>

<!-- NAME -->
<div class="mb-3">
<label class="form-label">Coupon Name</label>
<input type="text" id="nameInput" class="form-control">
</div>

<!-- CODE -->
<div class="mb-3">
<label class="form-label">Coupon Code</label>
<input type="text" class="form-control" value="{{ $coupon['code'] }}">
</div>

<!-- STATUS -->
<div class="mb-4">
<label class="form-label">Status</label>
<select class="form-control">
    <option {{ $coupon['status']=='active'?'selected':'' }}>Active</option>
    <option {{ $coupon['status']=='expired'?'selected':'' }}>Expired</option>
</select>
</div>

<button class="btn btn-submit text-white">Submit</button>

</form>
</div>
</div>

<script id="couponDataJson" type="application/json">
@json($coupon)
</script>

<script>
document.addEventListener("DOMContentLoaded", function(){
const couponData = JSON.parse(document.getElementById('couponDataJson').textContent);
const input=document.getElementById('nameInput');

input.value=typeof couponData.name === 'object'
    ? (couponData.name.en || Object.values(couponData.name)[0] || '')
    : (couponData.name || '');

});
</script>

@endsection


