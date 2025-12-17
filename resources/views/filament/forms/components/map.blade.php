<div
    x-data="{
        map: null,
        marker: null,
        initMap() {
            const initialPosition = {
                lat: parseFloat({{ $lat }}) || 0,
                lng: parseFloat({{ $lng }}) || 0
            };

            // Initialize Google Map
            map = new google.maps.Map($el, {
                center: initialPosition,
                zoom: 10,
            });

            // Add a draggable marker
            marker = new google.maps.Marker({
                position: initialPosition,
                map: map,
                draggable: true,
            });

            // Update coordinates on marker drag
            marker.addListener('dragend', (event) => {
                document.getElementById('data.latitude').value = event.latLng.lat().toFixed(6);
                document.getElementById('data.longitude').value = event.latLng.lng().toFixed(6);
                document.getElementById('data.latitude').dispatchEvent(new Event('input', { bubbles: true }));
                document.getElementById('data.longitude').dispatchEvent(new Event('input', { bubbles: true }));
            });
        }
    }"
    x-init="initMap"
    style="height: 400px; width: 100%;"
></div>

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
