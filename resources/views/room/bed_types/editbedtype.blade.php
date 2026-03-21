@extends('layouts.admin')

@section('content')
<style>
.card{max-width:720px}
.card-body{padding:18px 22px}
.section-title{font-size:13px;font-weight:600;color:#6b7280}

.icon-box-preview{width:60px;height:60px;border:1px solid #e5e7eb;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:28px;background:white}

.form-label{font-size:13px;margin-bottom:6px}
.form-control{background:#eef1f5;border:none;height:38px;font-size:14px}
.form-control:focus{background:#eef1f5;box-shadow:none}

.btn-submit{background:#22c55e;border:none;padding:6px 20px;font-size:14px}
.btn-submit:hover{background:#16a34a}
</style>

<h2 class="fw-bold mb-4">Edit Bed Type</h2>

<div class="card border-0 shadow-sm">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="section-title">BED TYPE DETAILS</div>
</div>

<form>

<div class="mb-4">
<label class="form-label">Icon</label>
<div class="icon-box-preview">
<i id="bedIcon" class="bi {{ $bed['icon'] }}"></i>
</div>
</div>

<div class="mb-3">
<label class="form-label">Bed Type Name</label>
<input type="text" id="titleInput" class="form-control" placeholder="Enter Bed Type">
</div>

<div class="mb-4">
<label class="form-label">Serial Number</label>
<input type="number" class="form-control" value="{{ $bed['serial'] }}">
</div>

<button class="btn btn-submit text-white">Submit</button>

</form>
</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){

const bedData = @json($bed);
const input=document.getElementById('titleInput');
const icon=document.getElementById('bedIcon');

const iconMap={
'single':'bi-person',
'double':'bi-people',
'triple':'bi-people-fill',
'queen':'bi-moon-stars',
'king':'bi-bed-fill',
'bed':'bi-bed-fill'
};

function detectIcon(text){
text=text.toLowerCase();
for(let key in iconMap){
if(text.includes(key)){
icon.className='bi '+iconMap[key];
return;
}}
}

input.value=typeof bedData.title === 'object'
    ? (bedData.title.en || Object.values(bedData.title)[0] || '')
    : (bedData.title || '');
detectIcon(input.value);

input.addEventListener('input',function(){
detectIcon(this.value);
});

});
</script>

@endsection


