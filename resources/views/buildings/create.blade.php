@extends('layouts.admin')

@section('content')
<div class="container">
  <div class="form-container p-4 bg-white rounded shadow-sm">
    <h2 class="mb-4">Add New Building</h2>
    <form id="multiStepForm" action="{{ route('buildings.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      {{-- STEP 1 --}}
      <div id="step1" class="step active">
        <h4 class="mb-3">1. Building Information</h4>
        <div class="row g-3 mb-4">
          <div class="col-12">
            <label class="form-label">Building Name</label>
            <input type="text" id="bName" name="name" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea id="bDesc" name="description" class="form-control" rows="3"></textarea>
          </div>
          <div class="col-12">
            <label class="form-label">Building Image</label>
            <input type="file" id="bImage" name="image" class="form-control" accept="image/*">
            <img id="newImagePreview" class="img-thumbnail mt-2 fixed-image" style="display: none;">
          </div>
        </div>
        <button type="button" class="btn custom-btn-primary" id="toStep2">Next →</button>
      </div>

      {{-- STEP 2 --}}
      <div id="step2" class="step">
        <h4 class="mb-3">2. Location (Lat / Long)</h4>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label">Latitude</label>
            <input type="text" id="lat" name="lat" class="form-control" required readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label">Longitude</label>
            <input type="text" id="long" name="long" class="form-control" required readonly>
          </div>
          <div class="col-12">
            <div class="map-container">
              <div id="map"></div>
            </div>
          </div>
        </div>
        <button type="button" class="btn custom-btn-secondary" id="backTo1">← Back</button>
        <button type="button" class="btn custom-btn-primary" id="toStep3">Next →</button>
      </div>

      {{-- STEP 3 --}}
      <div id="step3" class="step">
        <h4 class="mb-3">3. Floors</h4>
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label">Number of Floors</label>
            <input type="number" id="floorCount" class="form-control" min="1" step="1" placeholder="e.g. 3" required>
          </div>
          <div class="col-12" id="floorNamesContainer">
            <!-- dynamically generated floor name inputs go here -->
          </div>
        </div>
        <button type="button" class="btn custom-btn-secondary" id="backTo2">← Back</button>
        <button type="submit" class="btn custom-btn-primary">Save Building</button>
      </div>
    </form>
  </div>
</div>

{{-- Maplibre --}}
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.2.0/dist/maplibre-gl.css" />
<script src="https://unpkg.com/maplibre-gl@5.2.0/dist/maplibre-gl.js"></script>

<script>
  // STEP NAVIGATION
  const steps = ['step1','step2','step3'];
  function showStep(i){
    steps.forEach((id,idx)=>{
      document.getElementById(id).classList.toggle('active', idx===i);
    });
  }

  document.getElementById('toStep2').onclick = () => {
    // require name at least
    if (!document.getElementById('bName').value.trim()) {
      return alert('Please enter a building name.');
    }
    showStep(1);
  };
  document.getElementById('backTo1').onclick = () => showStep(0);

  document.getElementById('toStep3').onclick = () => {
    // require lat/long selected
    if (!document.getElementById('lat').value || !document.getElementById('long').value) {
      return alert('Please select the building location on the map.');
    }
    showStep(2);
  };
  document.getElementById('backTo2').onclick = () => showStep(1);

  // IMAGE PREVIEW
  document.getElementById('bImage').addEventListener('change', e => {
    let file = e.target.files[0];
    if (!file) return;
    let reader = new FileReader();
    reader.onload = ev => {
      let img = document.getElementById('newImagePreview');
      img.src = ev.target.result;
      img.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });

  // MAP & LOCATION PICKER
  var map = new maplibregl.Map({
    container: 'map',
    style: 'https://api.maptiler.com/maps/streets/style.json?key=riTOLVig7jevRe1IG9gX',
    center: [123.95946, 8.1618],
    zoom: 17,
    bearing: -31,
  });
  map.addControl(new maplibregl.NavigationControl(), 'top-right');
  map.on('load', () => {
    map.addSource('image-overlay', {
      type: 'image',
      url: '{{ asset("images/map-campus.png") }}',
      coordinates: [
        [123.9576,8.1601],
        [123.96149005536597,8.160045868017036],
        [123.96147322976861,8.163410438740996],
        [123.95762806320442,8.163343006138192]
      ]
    });
    map.addLayer({ id:'image-overlay', type:'raster', source:'image-overlay', paint:{ 'raster-opacity':1 } });
  });
  var marker = new maplibregl.Marker({ draggable:true });
  function placeMarker(lngLat){
    marker.setLngLat(lngLat).addTo(map);
    document.getElementById('lat').value = lngLat.lat;
    document.getElementById('long').value = lngLat.lng;
  }
  map.on('click', e => placeMarker(e.lngLat));
  marker.on('dragend', () => placeMarker(marker.getLngLat()));

  // DYNAMIC FLOOR INPUTS
  document.getElementById('floorCount').addEventListener('input', function(){
    let c = parseInt(this.value,10)||0,
        cont = document.getElementById('floorNamesContainer');
    cont.innerHTML = '';
    for(let i=1;i<=c;i++){
      let div = document.createElement('div');
      div.className = 'mb-3';
      div.innerHTML = `
        <label class="form-label">Floor ${i} Name</label>
        <input type="text" name="floors[]" class="form-control" placeholder="e.g. Ground Floor" required>
      `;
      cont.appendChild(div);
    }
  });
</script>

<style>
  .form-container { max-width:700px; margin:40px auto; }
  /* hide all steps by default */
  .step { display:none; }
  /* only the active one shows */
  .step.active { display:block; }
  .fixed-image { width:200px; height:150px; object-fit:cover; border-radius:5px; }
  .map-container { width:100%; height:300px; border-radius:10px; overflow:hidden; margin-bottom:20px; }
  #map { width:100%; height:100%; }
  .custom-btn-primary { background:#007bff; border:#007bff; color:#fff; }
  .custom-btn-primary:hover { background:#0056b3; }
  .custom-btn-secondary { background:#6c757d; border:#6c757d; color:#fff; }
  .custom-btn-secondary:hover { background:#5a6268; }
</style>
@endsection
