@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <!-- Dashboard Header -->
    <div class="dashboard-header mb-4 p-4 rounded shadow-sm">
        <h2 class="mb-1">Welcome to the Admin Panel</h2>
        <p>Select an option from the sidebar to manage buildings, floors, or rooms.</p>
        <hr>
    </div>

    <!-- SECTION 1: Statistics Cards -->
    <div class="row">
        <div class="col-md-4">
            <div class="card stat-card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-building"></i> Total Buildings</h5>
                    <p class="card-text display-6">{{ $totalBuildings }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-chalkboard-teacher"></i> Total Faculties</h5>
                    <p class="card-text display-6">{{ $totalFaculties }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-door-open"></i> Total Rooms</h5>
                    <p class="card-text display-6">{{ $totalRooms }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 2: Campus Map -->
    <div class="card mt-4 map-card">
        <div class="card-body">
            <h5 class="card-title">Campus Map</h5>
            <div id="map" style="height: 400px;"></div>
        </div>
    </div>

    <!-- SECTION 3: Recent Logs -->
    <div class="card mt-4 content-card">
        <div class="card-body">
            <h5 class="card-title">Recent Logs</h5>
            <ul class="list-group" style="max-height: 400px; overflow-y: auto;">
                @forelse($logs as $log)
                    <li class="list-group-item">
                        <strong>{{ $log->created_at->format('Y-m-d H:i:s') }}</strong><br>
                        {{ $log->message }}
                    </li>
                @empty
                    <li class="list-group-item">No logs found.</li>
                @endforelse
            </ul>
        </div>
    </div>

</div>

<!-- Modal for Building Details -->
<div id="buildingModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="modal-body">
            <div class="modal-image">
                <img id="modalBuildingImage" src="" alt="Building Image">
            </div>
            <div class="modal-description">
                <h2 id="modalBuildingTitle"></h2>
                <p id="modalBuildingDescription"></p>
                <div id="modalRoomList"></div>
            </div>
        </div>
    </div>
</div>

<!-- Maplibre CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.2.0/dist/maplibre-gl.css" />
<script src="https://unpkg.com/maplibre-gl@5.2.0/dist/maplibre-gl.js"></script>

<script>
  // Initialize Maplibre map
  var map = new maplibregl.Map({
      container: 'map',
      style: 'https://api.maptiler.com/maps/streets/style.json?key=riTOLVig7jevRe1IG9gX',
      center: [123.95946, 8.1618],
      zoom: 17,
      bearing: -31,
  });
  map.addControl(new maplibregl.NavigationControl(), 'top-right');

  // Add campus overlay image
  map.on('load', function () {
      map.addSource('campus-overlay', {
          type: 'image',
          url: '{{ asset("images/map-campus.png") }}',
          coordinates: [
              [123.9576, 8.1601],
              [123.9615, 8.1601],
              [123.9615, 8.1636],
              [123.9576, 8.1636]
          ]
      });
      map.addLayer({
          id: 'campus-overlay-layer',
          type: 'raster',
          source: 'campus-overlay',
          paint: { 'raster-opacity': 1 }
      });
  });

  // Load building data from backend
  var buildingData = @json($buildings);

  // Add markers for each building that has coordinate data
  buildingData.forEach(function(building) {
      if (building.coordinate) {
          var marker = new maplibregl.Marker()
            .setLngLat([building.coordinate.long, building.coordinate.lat])
            .addTo(map);

          // Attach click event to open modal
          marker.getElement().addEventListener('click', function() {
              openBuildingModal(building);
          });
      }
  });

  // Modal functionality
  var modal = document.getElementById("buildingModal");
  var closeModal = document.querySelector(".modal .close");
  closeModal.onclick = function() {
      modal.style.display = "none";
  };
  window.onclick = function(event) {
      if (event.target == modal) {
          modal.style.display = "none";
      }
  };

  // Function to open the building modal and populate data
  function openBuildingModal(building) {
      document.getElementById("modalBuildingTitle").innerText = building.name;
      document.getElementById("modalBuildingDescription").innerText = building.description || "No description available.";

      // Set building image or use default image if not available
      var imagePath = building.image ? "/storage/" + building.image : "{{ asset('images/default.png') }}";
      document.getElementById("modalBuildingImage").src = imagePath;

      // Build room list if available
      var roomListHTML = "";
      if (building.rooms && building.rooms.length > 0) {
          roomListHTML += "<h4>Rooms:</h4><ul>";
          building.rooms.forEach(function(room) {
              roomListHTML += "<li>" + room.name + " - " + (room.description ? room.description : "No description") + "</li>";
          });
          roomListHTML += "</ul>";
      } else {
          roomListHTML = "<p>No rooms available.</p>";
      }
      document.getElementById("modalRoomList").innerHTML = roomListHTML;

      // Show the modal
      modal.style.display = "flex";
  }
</script>

<style>
    /* Dashboard Header Styling */
    .dashboard-header {
    }
    .dashboard-header h2,
    .dashboard-header p {
        margin: 0;
    }
    .dashboard-header hr {
        border-top: 1px solid rgba(255, 255, 255, 0.4);
    }

    /* Statistics Cards */
    .stat-card {
        border: none;
    }

    /* Map & Content Cards */
    .map-card,
    .content-card {
        background: white;
        border: none;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        align-items: center;
        justify-content: center;
    }
    .modal-content {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        width: 80%;
        max-width: 600px;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        position: relative;
    }
    .modal .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
    }
    .modal .modal-body {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    .modal .modal-image {
        flex: 1;
        max-width: 250px;
    }
    .modal .modal-image img {
        width: 100%;
        height: auto;
        border-radius: 5px;
    }
    .modal .modal-description {
        flex: 2;
    }
</style>
@endsection
