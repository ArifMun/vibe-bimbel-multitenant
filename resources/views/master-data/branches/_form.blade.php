@csrf

<div class="row g-3">
    <div class="col-12 col-md-4">
        <x-form.input name="code" label="Kode Cabang" :value="$branch->code ?? null" placeholder="CBG-001" required />
    </div>
    <div class="col-12 col-md-8">
        <x-form.input name="name" label="Nama Cabang" :value="$branch->name ?? null" placeholder="Cabang Utama" required />
    </div>
    <div class="col-12">
        <x-form.textarea name="address" label="Alamat" :value="$branch->address ?? null" placeholder="Alamat lengkap cabang" rows="3" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="phone" label="Telepon" :value="$branch->phone ?? null" placeholder="0812..." />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="email" label="Email" type="email" :value="$branch->email ?? null" placeholder="cabang@bimbel.test" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="latitude" label="Latitude" type="number" step="0.0000001" :value="$branch->latitude ?? null" placeholder="-6.2000000" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="longitude" label="Longitude" type="number" step="0.0000001" :value="$branch->longitude ?? null" placeholder="106.8166660" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="attendance_radius_meters" label="Radius Presensi (meter)" type="number" min="10" max="1000" step="1" :value="$branch->attendance_radius_meters ?? 100" placeholder="100" required />
    </div>
    <div class="col-12">
        <div class="branch-location-picker">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <div class="fw-semibold">Pilih Titik Lokasi</div>
                    <small class="text-secondary">Klik map untuk menentukan koordinat cabang.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-light btn-sm" type="button" id="useCurrentLocation">
                        <i class="bi bi-geo-alt me-1"></i> Lokasi Saya
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" type="button" id="clearBranchLocation">
                        <i class="bi bi-x-lg me-1"></i> Reset Titik
                    </button>
                </div>
            </div>
            <div id="branchLocationMap" class="branch-location-map" data-latitude="{{ old('latitude', $branch->latitude ?? '') }}" data-longitude="{{ old('longitude', $branch->longitude ?? '') }}"></div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                <span class="badge text-bg-light border" id="branchLocationStatus">Titik lokasi belum dipilih</span>
                <span class="badge text-bg-info" id="branchRadiusStatus">Radius {{ old('attendance_radius_meters', $branch->attendance_radius_meters ?? 100) }} m</span>
                <small class="text-secondary">Koordinat dapat disesuaikan lagi melalui input latitude dan longitude.</small>
            </div>
        </div>
    </div>
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">
        <div class="form-check form-switch">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                @checked(old('is_active', $branch->is_active ?? true))
            >
            <label class="form-check-label" for="is_active">Cabang aktif</label>
        </div>
        @error('is_active')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button class="btn btn-primary" type="submit">
        <i class="bi bi-save me-1"></i> Simpan
    </button>
    <a class="btn btn-light" href="{{ route('master-data.branches.index') }}">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapElement = document.getElementById('branchLocationMap');
                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');
                const radiusInput = document.getElementById('attendance_radius_meters');
                const statusElement = document.getElementById('branchLocationStatus');
                const radiusStatusElement = document.getElementById('branchRadiusStatus');
                const useCurrentLocationButton = document.getElementById('useCurrentLocation');
                const clearLocationButton = document.getElementById('clearBranchLocation');

                if (!mapElement || !latitudeInput || !longitudeInput || typeof L === 'undefined') {
                    if (statusElement) {
                        statusElement.textContent = 'Map belum dapat dimuat';
                    }

                    return;
                }

                const defaultPosition = [-6.2000000, 106.8166660];
                const initialLatitude = parseFloat(mapElement.dataset.latitude || latitudeInput.value);
                const initialLongitude = parseFloat(mapElement.dataset.longitude || longitudeInput.value);
                const hasInitialPosition = Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude);
                const initialPosition = hasInitialPosition ? [initialLatitude, initialLongitude] : defaultPosition;
                const map = L.map(mapElement, {
                    scrollWheelZoom: false,
                }).setView(initialPosition, hasInitialPosition ? 16 : 12);
                let marker = null;
                let radiusCircle = null;

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19,
                }).addTo(map);

                const branchPinIcon = L.divIcon({
                    className: 'branch-map-pin',
                    html: '<span class="branch-map-pin-shape"><span class="branch-map-pin-dot"></span></span>',
                    iconAnchor: [18, 42],
                    iconSize: [36, 42],
                    popupAnchor: [0, -38],
                });

                const updateStatus = (lat, lng) => {
                    statusElement.textContent = `Lat ${lat.toFixed(7)}, Lng ${lng.toFixed(7)}`;
                };

                const updateRadiusStatus = () => {
                    if (!radiusInput || !radiusStatusElement) {
                        return;
                    }

                    const radius = parseInt(radiusInput.value || '100', 10);
                    radiusStatusElement.textContent = `Radius ${Number.isFinite(radius) ? radius : 100} m`;
                };

                const currentRadius = () => {
                    const radius = parseInt(radiusInput?.value || '100', 10);

                    return Number.isFinite(radius) ? radius : 100;
                };

                const syncRadiusCircle = (lat, lng) => {
                    const radius = currentRadius();

                    if (!radiusCircle) {
                        radiusCircle = L.circle([lat, lng], {
                            className: 'branch-radius-circle',
                            color: '#635bff',
                            fillColor: '#635bff',
                            fillOpacity: 0.14,
                            opacity: 0.72,
                            radius,
                            weight: 2,
                        }).addTo(map);
                    } else {
                        radiusCircle.setLatLng([lat, lng]);
                        radiusCircle.setRadius(radius);
                    }
                };

                const setLocation = (lat, lng, zoom = 16) => {
                    latitudeInput.value = lat.toFixed(7);
                    longitudeInput.value = lng.toFixed(7);

                    if (!marker) {
                        marker = L.marker([lat, lng], {
                            draggable: true,
                            icon: branchPinIcon,
                        })
                            .addTo(map)
                            .bindPopup('Lokasi cabang');
                        marker.on('dragend', () => {
                            const position = marker.getLatLng();
                            setLocation(position.lat, position.lng, map.getZoom());
                        });
                    } else {
                        marker.setLatLng([lat, lng]);
                    }

                    syncRadiusCircle(lat, lng);
                    map.setView([lat, lng], zoom);
                    updateStatus(lat, lng);
                };

                const clearLocation = () => {
                    latitudeInput.value = '';
                    longitudeInput.value = '';

                    if (marker) {
                        marker.remove();
                        marker = null;
                    }

                    if (radiusCircle) {
                        radiusCircle.remove();
                        radiusCircle = null;
                    }

                    map.setView(defaultPosition, 12);
                    statusElement.textContent = 'Titik lokasi belum dipilih';
                };

                if (hasInitialPosition) {
                    setLocation(initialLatitude, initialLongitude, 16);
                }

                map.on('click', (event) => {
                    setLocation(event.latlng.lat, event.latlng.lng, map.getZoom());
                });

                latitudeInput.addEventListener('change', () => {
                    const lat = parseFloat(latitudeInput.value);
                    const lng = parseFloat(longitudeInput.value);

                    if (Number.isFinite(lat) && Number.isFinite(lng)) {
                        setLocation(lat, lng, map.getZoom());
                    }
                });

                longitudeInput.addEventListener('change', () => {
                    const lat = parseFloat(latitudeInput.value);
                    const lng = parseFloat(longitudeInput.value);

                    if (Number.isFinite(lat) && Number.isFinite(lng)) {
                        setLocation(lat, lng, map.getZoom());
                    }
                });

                useCurrentLocationButton?.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        statusElement.textContent = 'Browser tidak mendukung geolocation';

                        return;
                    }

                    statusElement.textContent = 'Mengambil lokasi...';
                    navigator.geolocation.getCurrentPosition(
                        (position) => setLocation(position.coords.latitude, position.coords.longitude, 17),
                        () => {
                            statusElement.textContent = 'Lokasi tidak dapat diambil';
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                        },
                    );
                });

                clearLocationButton?.addEventListener('click', clearLocation);
                radiusInput?.addEventListener('input', () => {
                    updateRadiusStatus();

                    if (marker && radiusCircle) {
                        radiusCircle.setRadius(currentRadius());
                    }
                });

                updateRadiusStatus();
                setTimeout(() => map.invalidateSize(), 120);
            });
        </script>
    @endpush
@endonce
