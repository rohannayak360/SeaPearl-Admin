@extends('layouts.admin')

@section('content')
<style>
.card { max-width: 720px; }
    .card-body { padding: 18px 22px; }
    .section-title { font-size: 13px; font-weight: 600; color: #6b7280; }
    .icon-box-preview { width: 60px; height: 60px; border: 1px solid #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 28px; background: white; }
    .form-label { font-size: 13px; margin-bottom: 6px; }
    .form-control { background: #eef1f5; border: none; height: 38px; font-size: 14px; }
    .form-control:focus { background: #eef1f5; box-shadow: none; }
    .btn-submit { background: #22c55e; border: none; padding: 6px 20px; font-size: 14px; }
    .btn-submit:hover { background: #16a34a; }
</style>


<!-- stylelint-disable -->
<!-- stylelint-enable -->


<h2 class="fw-bold mb-4">Edit Amenity</h2>

<div class="card border-0 shadow-sm">
<div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="section-title">AMENITY DETAILS</div>
    </div>

    <form>

        <!-- ICON -->
        <div class="mb-4">
            <label class="form-label">Icon</label>
            <div class="icon-box-preview">
                <i id="amenityIcon" class="bi {{ $amenity['icon'] }}"></i>
            </div>
        </div>

        <!-- TITLE -->
        <div class="mb-3">
            <label class="form-label">Amenity Title</label>
            <input type="text" id="titleInput" class="form-control" placeholder="Enter Title">
        </div>

        <!-- SERIAL -->
        <div class="mb-4">
            <label class="form-label">Amenity Serial Number</label>
            <input type="number" class="form-control" value="{{ $amenity['serial'] }}" placeholder="Enter Serial Number">
        </div>

        <button class="btn btn-submit text-white">Submit</button>
    </form>

</div>
</div>

<script id="amenityDataJson" type="application/json">
@json($amenity)
</script>

<script>
document.addEventListener("DOMContentLoaded", function(){

    const amenityData = JSON.parse(document.getElementById('amenityDataJson').textContent);
    const titleInput = document.getElementById('titleInput');
    const iconEl = document.getElementById('amenityIcon');

    /* ICON SMART MAP */
    const iconMap = {
        'bed':'bi-house-door',
        'king':'bi-house-door',
        'breakfast':'bi-cup-hot',
        'coffee':'bi-cup-hot',
        'tea':'bi-cup-hot',
        'service':'bi-bell',
        'bathtub':'bi-droplet',
        'bath':'bi-droplet',
        'wifi':'bi-wifi',
        'wi fi':'bi-wifi',
        'television':'bi-tv',
        'tv':'bi-tv',
        'telephone':'bi-telephone',
        'phone':'bi-telephone',
        'air':'bi-snow',
        'locker':'bi-safe',
        'safe':'bi-safe',
        'minibar':'bi-cup-straw',
        'desk':'bi-table'
    };

    function detectIcon(text){
        text = text.toLowerCase();
        for (let key in iconMap){
            if(text.includes(key)){
                iconEl.className = 'bi ' + iconMap[key];
                return;
            }
        }
    }

    /* initial load */
    titleInput.value = typeof amenityData.title === 'object'
        ? (amenityData.title.en || Object.values(amenityData.title)[0] || '')
        : (amenityData.title || '');
    detectIcon(titleInput.value);

    /* live typing */
    titleInput.addEventListener('input', function(){
        detectIcon(this.value);
    });

});
</script>

@endsection


