<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Campus Map</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <!-- Maplibre CSS -->
  <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.2.0/dist/maplibre-gl.css" />

  <style>
  /* Global Styles */
  body, html {
    margin: 0;
    padding: 0;
    height: 100%;
    background: radial-gradient(circle, rgb(212, 240, 248) 33%, rgb(215, 243, 246) 66%, #F0F8F8 100%);
    font-family: Arial, sans-serif;
  }
  .container-box {
    width: 95%;
    margin: 10px auto;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  /* Header */
  .header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    text-align: center;
  }
  .header img {
    width: 50px;
    height: auto;
  }
  .larger-image {
    width: 200px !important;
  }
  .login-btn {
    padding: 8px 12px;
    font-size: 14px;
    background-color: #4dabf7;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
    white-space: nowrap;
    border: none;
  }
  .login-btn:hover {
    background-color: #339af0;
  }

  /* Route Input Section */
  .route-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: center;
  }
  .route-row {
    display: flex;
    gap: 15px;
    width: 100%;
    max-width: 600px;
  }
  .route-row .form-select {
    flex: 1;
  }
  .route-container button {
    padding: 8px 15px;
    background-color: #51cf66;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
  }
  .route-container button:hover {
    background-color: #40c057;
  }

  /* Map Container */
  .map-container {
    width: 95%;
    height: 70vh;
    margin: auto;
    border-radius: 10px;
    overflow: hidden;
  }
  #map {
    width: 100%;
    height: 100%;
    border-radius: 10px;
  }

  /* Modal Styling */
  .modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0; top: 0;
    width: 100%; height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    align-items: center;
    justify-content: center;
  }
  .modal-content {
    background-color: white;
    width: 100%;
    max-width: 900px;
    height: 600px;          /* fixed height */
    overflow: hidden;       /* prevent modal from growing */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
    position: relative;
  }
  .modal-body {
    display: flex;
    gap: 20px;
    height: calc(100% - 40px);  /* account for padding */
  }

  /* Image side */
  .modal-image {
    flex: 1;
    max-width: 250px;
  }
  .modal-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
  }

  /* Scrollable content side */
  .modal-description {
    flex: 2;
    overflow-y: auto;
    padding-right: 10px;
  }
  .modal-description::-webkit-scrollbar {
    width: 6px;
  }
  .modal-description::-webkit-scrollbar-track {
    background: #f1f1f1;
  }
  .modal-description::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
  }

  .close {
    position: absolute;
    top: 10px; right: 15px;
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
  }
  .close:hover,
  .close:focus {
    color: #333;
    text-decoration: none;
  }

  /* Full-Screen Image Modal */
  .image-modal {
    display: none;
    position: fixed;
    z-index: 2000;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.8);
    align-items: center;
    justify-content: center;
  }
  .full-image {
    max-width: 90%;
    max-height: 90%;
  }
  .close-image {
    position: absolute;
    top: 20px; right: 30px;
    font-size: 40px;
    font-weight: bold;
    color: white;
    cursor: pointer;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .header {
      flex-direction: column;
      align-items: center;
    }
    .login-btn { display: none; }
    .route-row { flex-direction: column; }
    .map-container { height: 50vh; }
    .modal-body { flex-direction: column; }
    .modal-image { max-width: 100%; }
  }
</style>

</head>
<body>

  <!-- Header -->
  <div class="container-box">
    <div class="header">
      <img src="{{ asset('images/download (2).png') }}" alt="Campus Logo">
      <img src="https://fontmeme.com/permalink/250316/b9494b1a39fa673e778d60b535bce34e.png" alt="calligraphy-fonts" border="0" class="larger-image">
      <a href="{{ route('login') }}" class="login-btn">Login</a>
    </div>
  </div>

  <!-- Route Input with Dropdowns -->
  <div class="container-box">
    <div class="route-container">
    <div class="route-row">
        <div class="col">
            <label for="startLocation" class="form-label">Start Location</label>
            <select class="form-select select2" id="startLocation">
            <option selected disabled>Select Building, Room, or Faculty</option>
            @foreach($buildings as $building)
                <option value="{{ $building->name }}">{{ $building->name }}</option>

                @foreach($building->rooms as $room)
                <option value="{{ $building->name }}">&nbsp;&nbsp;› {{ $room->name }}</option>

                @foreach($room->faculties as $faculty)
                    <option value="{{ $building->name }}">&nbsp;&nbsp;&nbsp;&nbsp;• {{ $faculty->name }}</option>
                @endforeach
                @endforeach
            @endforeach
            </select>
        </div>

        <div class="col">
            <label for="destinationLocation" class="form-label">Destination</label>
            <select class="form-select select2" id="destinationLocation">
            <option selected disabled>Select Building, Room, or Faculty</option>
            @foreach($buildings as $building)
                <option value="{{ $building->name }}">{{ $building->name }}</option>

                @foreach($building->rooms as $room)
                <option value="{{ $building->name }}">&nbsp;&nbsp;› {{ $room->name }}</option>

                @foreach($room->faculties as $faculty)
                    <option value="{{ $building->name }}">&nbsp;&nbsp;&nbsp;&nbsp;• {{ $faculty->name }}</option>
                @endforeach
                @endforeach
            @endforeach
            </select>
        </div>
    </div>
      <div class="mt-3 d-flex justify-content-center">
        <button onclick="findRoute()" class="btn custom-btn-success">Find Route</button>
      </div>
      <div id="distanceDisplay"></div>
    </div>
  </div>

  <!-- Map Container -->
  <div class="map-container">
    <div id="map"></div>
  </div>

  <!-- Main Modal for Building Details -->
  <div id="myModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <div class="modal-body">
        <div class="modal-image">
          <img id="buildingImage" src="" alt="Building Image">
        </div>
        <div class="modal-description">
          <h2 id="buildingTitle"></h2>
          <p id="buildingDescription"></p>
          <div id="roomListContainer"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Full-Screen Image Modal -->
  <div id="imageModal" class="image-modal">
    <span class="close-image">&times;</span>
    <img id="fullImage" class="full-image" alt="Full Screen Image">
  </div>

  <!-- Maplibre JS -->
  <script src="https://unpkg.com/maplibre-gl@5.2.0/dist/maplibre-gl.js"></script>
  <!-- Bootstrap 5 Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- jQuery (required by Select2) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


  <script>
    // Global variables to store user location
    let userLat = null;
    let userLng = null;

    // Global marker variables for start and destination
    let startMarker = null;
    let destinationMarker = null;

    $(document).ready(function () {
        $('.select2').select2({
        placeholder: 'Select Building or Room',
        width: '100%'
        });
    });

    // When the building image is clicked, open the full-screen image modal.
    document.getElementById("buildingImage").addEventListener("click", function() {
      var fullImage = document.getElementById("fullImage");
      fullImage.src = this.src;
      document.getElementById("imageModal").style.display = "flex";
    });

    // Close full-screen image modal when the close button is clicked.
    document.querySelector(".close-image").addEventListener("click", function() {
      document.getElementById("imageModal").style.display = "none";
    });

    // Close full-screen image modal when clicking outside the image.
    document.getElementById("imageModal").addEventListener("click", function(e) {
      if (e.target === this) {
        this.style.display = "none";
      }
    });

    const maigoBounds = [
      [123.9560, 8.1585], // Southwest corner (minLng, minLat)
      [123.9630, 8.1650]  // Northeast corner (maxLng, maxLat)
    ];

    // Initialize the map
    var map = new maplibregl.Map({
      container: 'map',
      style: 'https://api.maptiler.com/maps/streets/style.json?key=riTOLVig7jevRe1IG9gX',
      center: [123.95946, 8.1618],
      zoom: 17.5,
      minZoom: 5, // Restrict zooming out
      bearing: -31,
      // maxBounds: maigoBounds
    });

    map.dragRotate.disable();
    map.keyboard.disable();
    map.touchZoomRotate.disableRotation();

    // Create geolocate control instance
    const geolocateControl = new maplibregl.GeolocateControl({
      positionOptions: {
        enableHighAccuracy: true
      },
      trackUserLocation: true,
      fitBoundsOptions: { maxZoom: 17 }
    });

    // Add the geolocate control to the map
    map.addControl(geolocateControl, 'top-right');

    // When the map loads, add the campus overlay and auto-trigger geolocation
    map.on('load', function () {
      map.addSource('image-overlay', {
        type: 'image',
        url: '{{ asset("images/map-campus.png") }}',
        coordinates: [
          [123.9576, 8.1601], // Bottom-left
          [123.96149005536597, 8.160045868017036], // Bottom-right
          [123.96147322976861, 8.163410438740996], // Top-right
          [123.95762806320442, 8.163343006138192]
        ]
      });
      map.addLayer({
        id: 'image-overlay',
        type: 'raster',
        source: 'image-overlay',
        paint: { 'raster-opacity': 1 }
      });

      // Automatically trigger the geolocation after a short delay
      setTimeout(() => {
        geolocateControl.trigger();
      }, 1000);
    });

    // When user location is found, update the Start Location dropdown
    geolocateControl.on('geolocate', function (e) {
      userLat = e.coords.latitude;
      userLng = e.coords.longitude;
      console.log("📍 User location detected:", userLat, userLng);
      map.setZoom(17);

      const startSelect = document.getElementById('startLocation');
      // If "My Current Location" option isn't present, add it
      if (!startSelect.querySelector('option[value="current_location"]')) {
        const option = document.createElement('option');
        option.value = 'current_location';
        option.textContent = '📍 My Current Location';
        option.selected = true;
        startSelect.insertBefore(option, startSelect.firstChild);
      } else {
        startSelect.value = 'current_location';
      }
    });

    // Load building data from the database
    var buildingData = @json($buildings);

    buildingData.forEach(function (building) {
      if (building.coordinate) {
        var marker = new maplibregl.Marker()
          .setLngLat([building.coordinate.long, building.coordinate.lat])
          .addTo(map);

        marker.getElement().addEventListener('click', function () {
          openBuildingModal(building);
        });
      }
    });

    function openBuildingModal(building) {
      // Clear previous room list
      document.getElementById("roomListContainer").innerHTML = "";

      // Set modal content
      document.getElementById("buildingTitle").innerText = building.name;
      document.getElementById("buildingImage").src = building.image ? "/storage/" + building.image : "{{ asset('images/default.png') }}";
      document.getElementById("buildingDescription").innerText = building.description || "No description available.";

      // Build room list HTML
      if (building.rooms && building.rooms.length > 0) {
        let roomList = "<h4>Rooms:</h4><ul>";
        building.rooms.forEach(room => {
          roomList += `<li>${room.name} - ${room.description || 'No description'}</li>`;
        });
        roomList += "</ul>";
        document.getElementById("roomListContainer").innerHTML = roomList;
      } else {
        document.getElementById("roomListContainer").innerHTML = "<h4>Rooms:</h4><p>No rooms available</p>";
      }

      // Show the modal
      document.getElementById("myModal").style.display = "flex";
    }

    // Close building details modal when clicking on the close button
    document.querySelector(".close").onclick = function () {
      document.getElementById("myModal").style.display = "none";
    };

    // Close building details modal when clicking outside the modal content
    window.onclick = function (event) {
      if (event.target == document.getElementById("myModal")) {
        document.getElementById("myModal").style.display = "none";
      }
    };


    // Helper function to calculate Euclidean distance between two coordinates
    function calculateDistance(coord1, coord2) {
      const [lng1, lat1] = coord1;
      const [lng2, lat2] = coord2;
      return Math.sqrt(Math.pow(lng2 - lng1, 2) + Math.pow(lat2 - lat1, 2));
    }

    // Find nearest node in the graph for a given coordinate
    function findNearestNode(graph, targetCoord) {
      let nearestNode = null;
      let minDistance = Infinity;
      for (const node in graph) {
        const distance = calculateDistance(graph[node].coords, targetCoord);
        if (distance < minDistance) {
          minDistance = distance;
          nearestNode = node;
        }
      }
      return nearestNode;
    }

    //weighted graph but using BFS to find nearest node
    var graph = {
      "coordinates1": {
        "coords": [123.95902675514867, 8.16083108439453],
        "neighbors": [
          { node: "coordinates2", weight: 12.12 },
          { node: "coordinates4", weight: 27.96 },
          { node: "cafeteria1", weight: 0 }
        ]
      },
      "coordinates2": {
        "coords": [123.95909137585016, 8.160713152381078],
        "neighbors": [
          { node: "coordinates1", weight: 12.12 },
          { node: "coordinates3", weight: 40.00 }
        ]
      },
      "coordinates3": {
        "coords": [123.95937913762157, 8.16086678062203],
        "neighbors": [
          { node: "coordinates2", weight: 40.00 },
          { node: "coordinates4", weight: 12.12 },
          { node: "coordinates5", weight: 24.73 }
        ]
      },
      "coordinates4": {
        "coords": [123.95931666515997, 8.160972530764752],
        "neighbors": [
          { node: "coordinates3", weight: 12.12 },
          { node: "coordinates1", weight: 27.96 },
          { node: "cafeteria1", weight: 0 }
        ]
      },
      "coordinates5": {
        "coords": [123.9596041829925, 8.160971710422501],
        "neighbors": [
          { node: "coordinates6", weight: 23.09 },
          { node: "coordinates3", weight: 24.73 },
          { node: "coordinates7", weight: 45.65 },
          { node: "guardhouse1", weight: 0 },
          { node: "oldadmin-extend", weight: 0 }
        ]
      },
      "coordinates6": {
        "coords": [123.9595278581196, 8.161116775396437],
        "neighbors": [
          { node: "coordinates5", weight: 23.09 },
          { node: "coordinates28", weight: 29.91 },
          { node: "extended-dental", weight: 0 },
          { node: "medical1", weight: 0 }
        ]
      },
      "coordinates7": {
        "coords": [123.95996879170178, 8.161144155903898],
        "neighbors": [
          { node: "coordinates5", weight: 45.65 },
          { node: "coordinates8", weight: 12.06 },
          { node: "coordinates10", weight: 59.42 },
          { node: "oldadmin-extend", weight: 0 }
        ]
      },
      "coordinates8": {
        "coords": [123.9599183311546, 8.161234402201785],
        "neighbors": [
          { node: "coordinates7", weight: 12.06 },
          { node: "coordinates9", weight: 26.36 },
          { node: "coordinates11", weight: 25.23 },
          { node: "educ2", weight: 0 },
          { node: "ro", weight: 0 },
          { node: "tapadeduc", weight: 0 }
        ]
      },
      "coordinates9": {
        "coords": [123.9598273686862, 8.161395088328547],
        "neighbors": [
          { node: "coordinates12", weight: 55.56 },
          { node: "coordinates8", weight: 26.36 }
        ]
      },
      "coordinates10": {
        "coords": [123.96045323403854, 8.161401221051861],
        "neighbors": [
          { node: "coordinates7", weight: 59.42 },
          { node: "coordinates11", weight: 25.23 }
        ]
      },
      "coordinates11": {
        "coords": [123.96037752185424, 8.16152053490731],
        "neighbors": [
          { node: "coordinates12", weight: 12.11 },
          { node: "coordinates10", weight: 25.23 },
          { node: "coordinates8", weight: 25.23 },
          { node: "educ2", weight: 0 },
          { node: "ro", weight: 0 },
          { node: "tapadeduc", weight: 0 }
        ]
      },
      "coordinates12": {
        "coords": [123.96027349080788, 8.161693414933453],
        "neighbors": [
          { node: "coordinates9", weight: 55.56 },
          { node: "coordinates13", weight: 19.52 },
          { node: "coordinates11", weight: 12.11 },
          { node: "gym1", weight: 0 }
        ]
      },
      "coordinates13": {
        "coords": [123.96017771184228, 8.16189156905196],
        "neighbors": [
          { node: "coordinates12", weight: 19.52 },
          { node: "coordinates14", weight: 24.38 },
          { node: "admin-extended", weight: 0 }
        ]
      },
      "coordinates14": {
        "coords": [123.96000435514452, 8.162199928976293],
        "neighbors": [
          { node: "coordinates13", weight: 24.38 },
          { node: "coordinates15", weight: 58.76 },
          { node: "admin-extended", weight: 0 },
          { node: "hotel1", weight: 0 },
          { node: "shs-extended", weight: 0 }
        ]
      },
      "coordinates15": {
        "coords": [123.95973953995156, 8.162613882819727],
        "neighbors": [
          { node: "coordinates14", weight: 58.76 },
          { node: "coordinates16", weight: 13.07 },
          { node: "shs-extended", weight: 0 }
        ]
      },
      "coordinates16": {
        "coords": [123.95969310490307, 8.162621658221283],
        "neighbors": [
          { node: "coordinates15", weight: 13.07 },
          { node: "coordinates17", weight: 35.27 }
        ]
      },
      "coordinates17": {
        "coords": [123.959426676953, 8.16244688550887],
        "neighbors": [
          { node: "coordinates18", weight: 29.34 },
          { node: "coordinates16", weight: 35.27 },
          { node: "16building", weight: 0 }
        ]
      },
      "coordinates18": {
        "coords": [123.95911628105989, 8.16223389900027],
        "neighbors": [
          { node: "coordinates17", weight: 29.34 },
          { node: "coordinates19", weight: 12.48 }
        ]
      },
      "coordinates19": {
        "coords": [123.95905175877039, 8.16213729518087],
        "neighbors": [
          { node: "coordinates20", weight: 10.88 },
          { node: "coordinates18", weight: 12.48 },
          { node: "dorm1", weight: 0 }
        ]
      },
      "coordinates20": {
        "coords": [123.95902060818707, 8.162040577180676],
        "neighbors": [
          { node: "coordinates19", weight: 10.88 },
          { node: "coordinates21", weight: 27.82 },
          { node: "coordinates28", weight: 83.05 },
          { node: "rep", weight: 0 },
          { node: "mid", weight: 0 },
          { node: "uppermid", weight: 0 }
        ]
      },
      "coordinates21": {
        "coords": [123.95883302945089, 8.161949431384485],
        "neighbors": [
          { node: "coordinates22", weight: 20.36 },
          { node: "coordinates20", weight: 27.82 },
          { node: "coordinates27", weight: 97.80 },
          { node: "isl", weight: 0 },
          { node: "extendeds", weight: 0 }
        ]
      },
      "coordinates22": {
        "coords": [123.95861511347687, 8.161847821259983],
        "neighbors": [
          { node: "coordinates21", weight: 20.36 },
          { node: "coordinates23", weight: 19.75 }
        ]
      },
      "coordinates23": {
        "coords": [123.95849457588287, 8.161776128567311],
        "neighbors": [
          { node: "coordinates24", weight: 29.08 },
          { node: "coordinates22", weight: 19.75 }
        ]
      },
      "coordinates24": {
        "coords": [123.95861015225586, 8.161554523382037],
        "neighbors": [
          { node: "coordinates25", weight: 12.20 },
          { node: "coordinates23", weight: 29.08 },
          { node: "bastabuilding", weight: 0 }
        ]
      },
      "coordinates25": {
        "coords": [123.95874042425567, 8.161314885395385],
        "neighbors": [
          { node: "coordinates24", weight: 12.20 },
          { node: "coordinates26", weight: 44.20 }
        ]
      },
      "coordinates26": {
        "coords": [123.95884401395364, 8.16112947485712],
        "neighbors": [
          { node: "coordinates25", weight: 44.20 },
          { node: "coordinates27", weight: 41.10 }
        ]
      },
      "coordinates27": {
        "coords": [123.95917498725555, 8.1613215281985],
        "neighbors": [
          { node: "coordinates21", weight: 97.80 },
          { node: "coordinates26", weight: 41.10 },
          { node: "coordinates28", weight: 24.76 },
          { node: "extendeds", weight: 0 }
        ]
      },
      "coordinates28": {
        "coords": [123.95936091026613, 8.161411621498289],
        "neighbors": [
          { node: "coordinates27", weight: 24.76 },
          { node: "coordinates6", weight: 29.91 },
          { node: "coordinates20", weight: 83.05 },
          { node: "extended-dental", weight: 0 },
          { node: "mid", weight: 0 },
          { node: "uppermid", weight: 0 }
        ]
      },
      "cafeteria1": {
        "coords": [123.95914324843608, 8.160892113682863],
        "neighbors": [
          { node: "coordinates1", weight: 0.0001 },
          { node: "coordinates4", weight: 0.0002 }
        ]
      },
      "guardhouse1": {
        "coords": [123.95958359232901, 8.160945119611924],
        "neighbors": [
          { node: "coordinates5", weight: 0.0005 }
        ]
      },
      "oldadmin-extend": {
        "coords": [123.95971443907649, 8.161018222532675],
        "neighbors": [
          { node: "coordinates5", weight: 0.0003 },
          { node: "coordinates7", weight: 0.0003 },
          { node: "oldadmin1", weight: 0 }
        ]
      },
      "oldadmin1": {
        "coords": [123.95969904839899, 8.16104982719878],
        "neighbors": [
          { node: "oldadmin-extend", weight: 0 }
        ]
      },
      "extended-dental": {
        "coords": [123.95945637019861, 8.16124099717048],
        "neighbors": [
          { node: "coordinates28", weight: 0 },
          { node: "coordinates6", weight: 0 },
          { node: "dental1", weight: 0 }
        ]
      },
      "dental1": {
        "coords": [123.95952100087356, 8.161277032764872],
        "neighbors": [
          { node: "extended-dental", weight: 0 },
          { node: "tapaddental", weight: 0 }
        ]
      },
      "medical1": {
        "coords": [123.95958566426987, 8.161155581064236],
        "neighbors": [
          { node: "coordinates6", weight: 0 }
        ]
      },
      "educ2": {
        "coords": [123.96017618517561, 8.161391556880929],
        "neighbors": [
          { node: "coordinates8", weight: 0 },
          { node: "coordinates11", weight: 0 }
        ]
      },
      "admin-extended": {
        "coords": [123.96013383525747, 8.161967728003589],
        "neighbors": [
          { node: "coordinates13", weight: 0 },
          { node: "coordinates14", weight: 0 },
          { node: "admin1", weight: 0 }
        ]
      },
      "admin1": {
        "coords": [123.96017300757012, 8.161982232152624],
        "neighbors": [
          { node: "admin-extended", weight: 0 }
        ]
      },
      "gym1": {
        "coords": [123.96030495279177, 8.161715414671463],
        "neighbors": [
          { node: "coordinates12", weight: 0 }
        ]
      },
      "hotel1": {
        "coords": [123.96004986592908, 8.162232800849623],
        "neighbors": [
          { node: "coordinates14", weight: 0 }
        ]
      },
      "shs-extended": {
        "coords": [123.95977639647634, 8.162564886868367],
        "neighbors": [
          { node: "coordinates14", weight: 0 },
          { node: "coordinates15", weight: 0 },
          { node: "shs1", weight: 0 }
        ]
      },
      "shs1": {
        "coords": [123.95982104843858, 8.162593910211768],
        "neighbors": [
          { node: "shs-extended", weight: 0 }
        ]
      },
      "16building": {
        "coords": [123.95938503601934, 8.162523613692215],
        "neighbors": [
          { node: "coordinates17", weight: 0 }
        ]
      },
      "dorm1": {
        "coords": [123.95897995722959, 8.1622419633444],
        "neighbors": [
          { node: "coordinates19", weight: 0 }
        ]
      },
      "rep": {
        "coords": [123.95899258705731, 8.162110686237767],
        "neighbors": [
          { node: "coordinates20", weight: 0 }
        ]
      },
      "isl": {
        "coords": [123.95874798531207, 8.162041637993738],
        "neighbors": [
          { node: "coordinates21", weight: 0 }
        ]
      },
      "tapaddental": {
        "coords": [123.95960124408583, 8.161313448184245],
        "neighbors": [
          { node: "dental1", weight: 0 }
        ]
      },
      "extendeds": {
        "coords": [123.95896053466146, 8.161714082319477],
        "neighbors": [
          { node: "coordinates21", weight: 0 },
          { node: "coordinates27", weight: 0 },
          { node: "bastabuilding", weight: 0 }
        ]
      },
      "bastabuilding": {
        "coords": [123.95886660461554, 8.161678373942749],
        "neighbors": [
          { node: "extendeds", weight: 0 },
          { node: "coordinates24", weight: 0 }
        ]
      },
      "mid": {
        "coords": [123.95933094775046, 8.161440521169538],
        "neighbors": [
          { node: "coordinates20", weight: 0 },
          { node: "coordinates28", weight: 0 },
          { node: "uppermid", weight: 0 }
        ]
      },
      "uppermid": {
        "coords": [123.95923978295565, 8.161639248780077],
        "neighbors": [
          { node: "coordinates20", weight: 0 },
          { node: "coordinates28", weight: 0 },
          { node: "mid", weight: 0 }
        ]
      },
      "ro": {
        "coords": [123.96004582515258, 8.16130415758289],
        "neighbors": [
          { node: "coordinates8", weight: 0 },
          { node: "coordinates11", weight: 0 },
          { node: "tapadeduc", weight: 0 }
        ]
      },
      "tapadeduc": {
        "coords": [123.96031044388667, 8.16148172997606],
        "neighbors": [
          { node: "coordinates8", weight: 0 },
          { node: "coordinates11", weight: 0 },
          { node: "ro", weight: 0 }
        ]
      }
    };

    // Add building nodes to the graph based on buildingData
    buildingData.forEach((building) => {
      const buildingName = building.name;  // Use the building name as the key for the graph
      if (building.coordinate && building.coordinate.long !== undefined && building.coordinate.lat !== undefined) {
        const buildingCoords = [building.coordinate.long, building.coordinate.lat];
        const nearestNode = findNearestNode(graph, buildingCoords);
        // Calculate weight based on distance (if nearest node exists)
        let weight = nearestNode ? calculateDistance(buildingCoords, graph[nearestNode].coords) : 0;
        // Save building information in the graph with proper neighbor object structure
        graph[buildingName] = {
          coords: buildingCoords,
          neighbors: nearestNode ? [{ node: nearestNode, weight: weight }] : [],
        };
        if (nearestNode) {
          graph[nearestNode].neighbors.push({ node: buildingName, weight: weight });
        }
      }
    });

    console.log("Updated Graph with Buildings:", graph);

    function findRoute() {
      let start = document.getElementById('startLocation').value.trim();
      let destination = document.getElementById('destinationLocation').value.trim();

      console.log("Start Location:", start);
      console.log("Destination Location:", destination);
      console.log("Graph Keys:", Object.keys(graph));

      // If the user selected "My Current Location", use the nearest node
      let userPoint = null;

      if (start === 'current_location') {
        if (userLat !== null && userLng !== null) {
          userPoint = [userLng, userLat]; // Save the exact user coordinate
          start = findNearestNode(graph, userPoint); // Find nearest node to route from
        } else {
          alert("User location not available.");
          return;
        }
      }

      if (!graph[start] || !graph[destination]) {
        console.error("Invalid start or destination coordinates.");
        console.log("Graph Contents:", graph);
        console.log("Start Exists in Graph:", graph[start]);
        console.log("Destination Exists in Graph:", graph[destination]);
        alert("Invalid start or destination coordinates.");
        return;
      }

      // Breadth-First Search (BFS) for the shortest path
      let queue = [[start]];
      let visited = new Set();
      let finalPath = [];

      while (queue.length > 0) {
        let path = queue.shift();
        let current = path[path.length - 1];

        if (current === destination) {
          finalPath = path;
          break;
        }

        visited.add(current);

        for (let neighborObj of graph[current].neighbors) {
          // Extract the neighbor from object if needed (or fallback if already a string)
          const neighbor = (typeof neighborObj === 'object' && neighborObj.node) ? neighborObj.node : neighborObj;
          if (!visited.has(neighbor)) {
            queue.push([...path, neighbor]);
          }
        }
      }

      if (finalPath.length === 0) {
        alert("No valid path found.");
        return;
      }

      console.log("🏁 Shortest Route Found:", finalPath);

      let totalDistance = 0;

      for (let i = 0; i < finalPath.length - 1; i++) {
        const current = finalPath[i];
        const next = finalPath[i + 1];
        const neighbor = graph[current].neighbors.find(n => {
          return (typeof n === 'object' && n.node === next) || n === next;
        });

        if (neighbor) {
          totalDistance += typeof neighbor === 'object' ? neighbor.weight : 0;
        }
      }

      console.log("🏁 TATAL:", totalDistance);
      document.getElementById('distanceDisplay').innerText = `Total Distance: ${totalDistance.toFixed(2)}m`;



      let coordinates = finalPath.map(location => {
        if (graph[location] && graph[location].coords) {
          return graph[location].coords;
        } else {
          console.warn(`⚠️ Missing or incorrect coordinates for: ${location}`);
          return null;
        }
      }).filter(coord => coord !== null);

      // Prepend user's real current location as the starting point if available
      if (userPoint) {
        coordinates.unshift(userPoint);
      }

      console.log("📌 Route Coordinates:", coordinates);

      if (coordinates.length < 2) {
        alert("Route cannot be drawn: insufficient valid coordinates.");
        return;
      }

      if (map.getLayer("route")) {
        map.removeLayer("route");
      }
      if (map.getSource("route")) {
        map.removeSource("route");
      }

      map.addSource("route", {
        type: "geojson",
        data: {
          type: "Feature",
          properties: {},
          geometry: {
            type: "LineString",
            coordinates: coordinates
          }
        }
      });

      map.addLayer({
        id: "route",
        type: "line",
        source: "route",
        layout: {
          "line-join": "round",
          "line-cap": "round"
        },
        paint: {
          "line-color": "#ff0000",
          "line-width": 6
        }
      });


      // Create Start Marker
      let startCoords = graph[finalPath[0]].coords;
      if (userPoint) {
        startCoords = userPoint;
      }

      startMarker = new maplibregl.Marker({ color: 'green' })
        .setLngLat(startCoords)
        .setPopup(
          new maplibregl.Popup({ closeOnClick: false })
            .setHTML(`<b>Start Location:</b><br>${document.getElementById('startLocation').value}`)
        )
        .addTo(map);

      startMarker.togglePopup(); // Show the popup
      setTimeout(() => startMarker.getPopup().remove(), 5000); // Remove after 5 seconds
      setTimeout(() => startMarker.remove(), 5000); // Remove after 5 seconds

      // Create Destination Marker
      let destCoords = graph[finalPath[finalPath.length - 1]].coords;
      destinationMarker = new maplibregl.Marker({ color: 'blue' })
        .setLngLat(destCoords)
        .setPopup(
          new maplibregl.Popup({ closeOnClick: false })
            .setHTML(`<b>Destination:</b><br>${document.getElementById('destinationLocation').value}`)
        )
        .addTo(map);

      destinationMarker.togglePopup(); // Show the popup
      setTimeout(() => destinationMarker.getPopup().remove(), 5000); // Remove after 5 seconds
      setTimeout(() => destinationMarker.remove(), 5000); // Remove after 5 seconds

      console.log("✅ Route successfully drawn on the map.");
    }
  </script>
</body>
</html>
