
<style>
    #map {
            height: 100vh;
        }

    #map canvas {
        border-radius: 10px;
    }
</style>
<div class="row" >
    <div class="col-lg-12">
        <div class="map-filter title-listing filter-area mb-3">
            <div id="map" class="map_custom w-100 h-500px"></div>
        </div>
    </div>
</div>


<script>
    "use strict";
    mapboxgl.accessToken = "{{get_settings('map_access_token')}}";
    var zoom = {{get_settings('max_zoom_level')}};
    // Sample list of locations
    var locations = <?php echo $locations;?>;
    
    if (locations.length === 0) {
        // If there are no locations, create a blank map container with a default center and zoom level
        var map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/mapbox/streets-v11',
            center: [40.708165, -74.005916], // Default center coordinates
            zoom: 1, // Default zoom level
        });
    } else {
        // Initialize the map
        var map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/mapbox/streets-v11',
            center: locations[0].lngLat,
            zoom: zoom,
        });

        // Create markers for each location
        const markers = [];

        locations.forEach((location, index) => {
            let marker;

            if (location.isPrimary) {
                // Create a red marker for the primary location with a larger size
                marker = new mapboxgl.Marker({
                    color: '#FF0000'
                });
            } else {
                // Create the default marker for other locations
                marker = new mapboxgl.Marker();
            }

            marker.setLngLat(location.lngLat)
                .setPopup(new mapboxgl.Popup({
                        offset: 25
                    })
                    .setHTML(`<h3>${location.name}</h3><p>Latitude: ${location.lngLat[1]}, Longitude: ${location.lngLat[0]}</p>`))
                .addTo(map);

            markers.push(marker);

            marker.getElement().addEventListener('click', () => {
                // Decrease the size of the previously selected marker (red marker)
                markers.forEach((m) => {
                    if (m !== marker) {
                        m._element.classList.remove('selected-marker');
                    }
                });

                // Increase the size of the clicked marker
                marker._element.classList.add('selected-marker');

                // For example, update the selectedMarker variable
                selectedMarker = location;
            });
        });
    }
    
</script>