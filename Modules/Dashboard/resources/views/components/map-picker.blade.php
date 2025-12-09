@props([
    'name' => 'map_location',
    'label' => __('Map Location'),
    'initialLat' => null,
    'initialLng' => null,
])
<div class="mb-3">
    <label class="form-label">{{ $label }}</label>
    <div class="row g-2">
        <div class="col-md-8">
            <div id="location-map-{{ $name }}" style="width: 100%; height: 320px; border-radius: 8px; overflow: hidden;"></div>
        </div>
        <div class="col-md-4">
            <div class="mb-2">
                <input type="text" id="lat_{{ $name }}" class="form-control" placeholder="{{ __('Latitude') }}" value="{{ $initialLat }}" readonly>
            </div>
            <div class="mb-2">
                <input type="text" id="lng_{{ $name }}" class="form-control" placeholder="{{ __('Longitude') }}" value="{{ $initialLng }}" readonly>
            </div>
            <input type="hidden" name="{{ $name }}" id="hidden_{{ $name }}" value="{{ $initialLat && $initialLng ? ($initialLat . ',' . $initialLng) : '' }}">
            <div class="invalid-feedback" data-error-for="{{ $name }}"></div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-control-geocoder@2.4.0/dist/Control.Geocoder.css" crossorigin="anonymous">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet-control-geocoder@2.4.0/dist/Control.Geocoder.js" crossorigin="anonymous"></script>
<script>
$(function(){
    if (!window.L) { return; }
    var mapId = 'location-map-{{ $name }}';
    var latId = '#lat_{{ $name }}';
    var lngId = '#lng_{{ $name }}';
    var hiddenId = '#hidden_{{ $name }}';
    var defaultLat = {{ $initialLat !== null ? $initialLat : 24.7136 }};
    var defaultLng = {{ $initialLng !== null ? $initialLng : 46.6753 }};
    var container = document.getElementById(mapId);
    if (!container || container._leaflet_id) { return; }
    var map = L.map(mapId).setView([defaultLat, defaultLng], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
    var marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);
    function updateFields(latlng){
        $(latId).val(latlng.lat.toFixed(6));
        $(lngId).val(latlng.lng.toFixed(6));
        $(hiddenId).val(latlng.lat.toFixed(6)+','+latlng.lng.toFixed(6));
        var $latPlain = $('#latitude');
        var $lngPlain = $('#longitude');
        if ($latPlain.length) { $latPlain.val(latlng.lat.toFixed(6)); }
        if ($lngPlain.length) { $lngPlain.val(latlng.lng.toFixed(6)); }
    }
    updateFields(marker.getLatLng());
    map.on('click', function(e){
        marker.setLatLng(e.latlng);
        updateFields(e.latlng);
    });
    marker.on('dragend', function(e){
        updateFields(marker.getLatLng());
    });
    setTimeout(function(){ map.invalidateSize(); }, 100);
    $(window).on('resize', function(){ map.invalidateSize(); });

    if (L.Control && L.Control.geocoder) {
        L.Control.geocoder({ defaultMarkGeocode: false })
            .on('markgeocode', function(e) {
                var latlng = e.geocode.center;
                map.setView(latlng, 16);
                marker.setLatLng(latlng);
                updateFields(latlng);
            })
            .addTo(map);
    }
});
</script>
@endpush
