@extends('layouts.template')

@section('title', 'Find Repair Shops')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Find Repair Shops Near You</h4>
                            <p class="text-sm text-secondary mb-0">Search for professional repair services in your area</p>
                        </div>
                        <div class="icon icon-shape bg-gradient-primary shadow-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-map-marker-alt text-white opacity-10" style="position: relative; top: -1px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- LEFT PANEL - Filters & Results -->
        <div class="col-md-4">
            <div class="card h-100" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header p-3 pb-2" style="border-radius: 12px 12px 0 0; background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);">
                    <h6 class="text-white mb-0">Search Filters</h6>
                    <p class="text-white text-sm opacity-8 mb-0">Refine your search results</p>
                </div>
                <div class="card-body p-3">
                    <!-- Search Bar -->
                    <div class="mb-4">
                        <label class="form-label text-sm mb-1">Search shop name...</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-search text-secondary"></i>
                            </span>
                            <input id="searchBox" class="form-control" placeholder="Type shop name here..."
                                   onkeydown="if(event.key === 'Enter') searchShopByName()">
                            <button class="btn bg-gradient-primary mb-0 px-3" onclick="searchShopByName()">
                                Search
                            </button>
                        </div>
                    </div>

                    <!-- Location Input -->
                    <div class="mb-4">
                        <label class="form-label text-sm mb-1">📍 Location</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-map-marker-alt text-secondary"></i>
                            </span>
                            <input id="cityInput" class="form-control" placeholder="e.g. Johor Bahru" value="Johor Bahru">
                            <button class="btn bg-gradient-info mb-0 px-3" onclick="searchCity()">
                                Go
                            </button>
                        </div>
                        <button class="btn btn-outline-primary btn-sm w-100 mt-2" onclick="useMyLocation()">
                            <i class="fas fa-location-arrow me-1"></i> Use My Current Location
                        </button>
                    </div>

                    <!-- Device Type Filter -->
                    <div class="mb-4">
                        <label class="form-label text-sm mb-1">🛠️ Device Type</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="device" id="device-all" value="all" checked>
                            <label class="btn btn-outline-secondary mb-0 px-3" for="device-all">All</label>
                            
                            <input type="radio" class="btn-check" name="device" id="device-phone" value="phone">
                            <label class="btn btn-outline-secondary mb-0 px-3" for="device-phone">Phone</label>
                            
                            <input type="radio" class="btn-check" name="device" id="device-laptop" value="laptop">
                            <label class="btn btn-outline-secondary mb-0 px-3" for="device-laptop">Laptop</label>
                        </div>
                    </div>

                    <!-- Results Section -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">📍 Nearby Shops</h6>
                            <span class="badge bg-gradient-primary rounded-pill" id="shopCount">4 found</span>
                        </div>
                        
                        <div id="shopList" class="list-group" style="max-height: 400px; overflow-y: auto;">
                            <!-- Results will appear here -->
                            <a href="#" class="list-group-item list-group-item-action border-0 mb-2 shop-item">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <span class="font-weight-bold small">1</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 text-sm">Play Gadget Store</h6>
                                        <p class="text-xs text-secondary mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>0.2 km away
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-gradient-info rounded-pill">0.2 km</span>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="#" class="list-group-item list-group-item-action border-0 mb-2 shop-item">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <span class="font-weight-bold small">2</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 text-sm">Kedi Barangan Elektrik Khin Guan Corporation Sdn. Bhd.</h6>
                                        <p class="text-xs text-secondary mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>1.4 km away
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-gradient-info rounded-pill">1.4 km</span>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="#" class="list-group-item list-group-item-action border-0 mb-2 shop-item">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <span class="font-weight-bold small">3</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 text-sm">Kedi Elektrik Ban Huat Electronic Panasonic</h6>
                                        <p class="text-xs text-secondary mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>2.5 km away
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-gradient-info rounded-pill">2.5 km</span>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="#" class="list-group-item list-group-item-action border-0 mb-2 shop-item">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <span class="font-weight-bold small">4</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 text-sm">Guan Seng Electrical Service Co</h6>
                                        <p class="text-xs text-secondary mb-0">
                                            <i class="fas fa-map-marker-alt me-1"></i>3.0 km away
                                        </p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-gradient-info rounded-pill">3.0 km</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL - Map -->
        <div class="col-md-8">
            <div class="card h-100" style="border-radius: 12px; overflow: hidden;">
                <div class="card-body p-0">
                    <div id="map" style="height: 600px;"></div>
                </div>
                <div class="card-footer pt-0" style="border-top: 1px solid rgba(0,0,0,.125);">
                    <p class="text-xs text-secondary mb-0 text-center">
                        <i class="fas fa-info-circle me-1"></i>
                        Click on map markers or shop listings for more details
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let map;
let userLat, userLon;
let shopMarkers = [];
let allShops = [];
let userMarker;

/* -------------------------------------------------
   Initialize Map
------------------------------------------------- */
function initMap() {
    map = L.map('map').setView([1.4927, 103.7414], 13); // Johor Bahru coordinates
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add scale control
    L.control.scale().addTo(map);
}

/* -------------------------------------------------
   Distance calculation (Haversine)
------------------------------------------------- */
function calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;

    const a =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(lat1 * Math.PI / 180) *
        Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) ** 2;

    return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
}

/* -------------------------------------------------
   Overpass query builder
------------------------------------------------- */
function getQuery(type, lat, lon, radius, keyword = null) {
    if (keyword) {
        return `node["name"~"${keyword}", i](around:${radius}, ${lat}, ${lon});`;
    }

    if (type === 'phone') {
        return `node["repair"="phone"](around:${radius}, ${lat}, ${lon});`;
    }

    if (type === 'laptop') {
        return `node["repair"="computer"](around:${radius}, ${lat}, ${lon});`;
    }

    return `
        node["shop"="electronics"](around:${radius}, ${lat}, ${lon});
        node["amenity"="repair"](around:${radius}, ${lat}, ${lon});
    `;
}

/* -------------------------------------------------
   Load shops (nearest logic)
------------------------------------------------- */
async function loadRepairShops(type = 'all') {
    clearMarkers();
    allShops = [];
    
    // Show loading state
    document.getElementById('shopList').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-sm text-muted mt-2">Searching for nearby shops...</p>
        </div>
    `;

    const radii = [3000, 10000, 30000, 100000];
    let foundShops = false;

    for (let radius of radii) {
        const query = `
            [out:json];
            (
                ${getQuery(type, userLat, userLon, radius)}
            );
            out;
        `;

        try {
            const url = "https://overpass-api.de/api/interpreter?data=" + encodeURIComponent(query);
            const res = await fetch(url);
            const data = await res.json();

            if (data.elements.length > 0) {
                allShops = data.elements.map(s => ({
                    id: s.id,
                    name: s.tags.name || "Repair Shop",
                    lat: s.lat,
                    lon: s.lon,
                    phone: s.tags.phone || 'Not available',
                    email: s.tags.email || 'Not available',
                    address: s.tags['addr:full'] || s.tags['addr:street'] || 'Address not specified',
                    distance: calculateDistance(userLat, userLon, s.lat, s.lon)
                }));
                foundShops = true;
                break;
            }
        } catch (error) {
            console.error('Error fetching shops:', error);
        }
    }

    if (!foundShops || !allShops.length) {
        document.getElementById('shopList').innerHTML = `
            <div class="text-center py-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-gradient-warning shadow border-radius-lg mb-3" style="width: 48px; height: 48px;">
                    <i class="fas fa-exclamation text-white"></i>
                </div>
                <h6 class="mb-2">No shops found</h6>
                <p class="text-sm text-muted">Try expanding your search area or changing location</p>
            </div>
        `;
        document.getElementById('shopCount').textContent = '0 found';
        return;
    }

    allShops.sort((a, b) => a.distance - b.distance);
    renderShopList(allShops.slice(0, 5)); // Show top 5
}

/* -------------------------------------------------
   Free text shop search
------------------------------------------------- */
async function searchShopByName() {
    const keyword = document.getElementById('searchBox').value.trim();
    if (!keyword) {
        loadRepairShops();
        return;
    }

    clearMarkers();
    allShops = [];
    
    document.getElementById('shopList').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-sm text-muted mt-2">Searching for "${keyword}"...</p>
        </div>
    `;

    const query = `
        [out:json];
        (
            ${getQuery(null, userLat, userLon, 100000, keyword)}
        );
        out;
    `;

    try {
        const url = "https://overpass-api.de/api/interpreter?data=" + encodeURIComponent(query);
        const res = await fetch(url);
        const data = await res.json();

        if (!data.elements.length) {
            document.getElementById('shopList').innerHTML = `
                <div class="text-center py-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-gradient-warning shadow border-radius-lg mb-3" style="width: 48px; height: 48px;">
                        <i class="fas fa-search text-white"></i>
                    </div>
                    <h6 class="mb-2">No matches found</h6>
                    <p class="text-sm text-muted">No shops found for "${keyword}"</p>
                </div>
            `;
            document.getElementById('shopCount').textContent = '0 found';
            return;
        }

        allShops = data.elements.map(s => ({
            id: s.id,
            name: s.tags.name || "Shop",
            lat: s.lat,
            lon: s.lon,
            phone: s.tags.phone || 'Not available',
            email: s.tags.email || 'Not available',
            address: s.tags['addr:full'] || s.tags['addr:street'] || 'Address not specified',
            distance: calculateDistance(userLat, userLon, s.lat, s.lon)
        }));

        allShops.sort((a, b) => a.distance - b.distance);
        renderShopList(allShops.slice(0, 5));
    } catch (error) {
        console.error('Search error:', error);
    }
}

/* -------------------------------------------------
   City search
------------------------------------------------- */
async function searchCity() {
    const city = document.getElementById("cityInput").value.trim();
    if (!city) return;

    document.getElementById('shopList').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-sm text-muted mt-2">Searching for "${city}"...</p>
        </div>
    `;

    try {
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(city)}`;
        const res = await fetch(url);
        const data = await res.json();

        if (!data.length) {
            alert("City not found. Please try a different location.");
            return;
        }

        userLat = parseFloat(data[0].lat);
        userLon = parseFloat(data[0].lon);

        map.setView([userLat, userLon], 13);
        
        // Update user marker
        if (userMarker) map.removeLayer(userMarker);
        userMarker = L.marker([userLat, userLon], {
            icon: L.divIcon({
                className: 'user-location-marker',
                html: '<div class="user-marker"><i class="fas fa-user"></i></div>',
                iconSize: [30, 30]
            })
        }).addTo(map).bindPopup(`📍 ${data[0].display_name}`).openPopup();

        // Get device type from selected radio
        const deviceType = document.querySelector('input[name="device"]:checked').value;
        loadRepairShops(deviceType);
    } catch (error) {
        console.error('City search error:', error);
        alert("Error searching for city. Please try again.");
    }
}

/* -------------------------------------------------
   Use My Location
------------------------------------------------- */
function useMyLocation() {
    if (!navigator.geolocation) {
        alert("Geolocation is not supported by your browser");
        return;
    }

    document.getElementById('shopList').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-sm text-muted mt-2">Getting your location...</p>
        </div>
    `;

    navigator.geolocation.getCurrentPosition(
        pos => {
            userLat = pos.coords.latitude;
            userLon = pos.coords.longitude;
            map.setView([userLat, userLon], 14);
            
            // Update user marker
            if (userMarker) map.removeLayer(userMarker);
            userMarker = L.marker([userLat, userLon], {
                icon: L.divIcon({
                    className: 'user-location-marker',
                    html: '<div class="user-marker"><i class="fas fa-user"></i></div>',
                    iconSize: [30, 30]
                })
            }).addTo(map).bindPopup("📍 You are here").openPopup();
            
            // Update city input
            document.getElementById('cityInput').value = "Current Location";
            
            const deviceType = document.querySelector('input[name="device"]:checked').value;
            loadRepairShops(deviceType);
        },
        error => {
            alert("Unable to retrieve your location. Using default location.");
            userLat = 1.4927; // Johor Bahru lat
            userLon = 103.7414; // Johor Bahru lon
            loadRepairShops();
        }
    );
}

/* -------------------------------------------------
   Render shop list
------------------------------------------------- */
function renderShopList(shops) {
    const list = document.getElementById('shopList');
    list.innerHTML = '';
    
    if (!shops.length) return;
    
    shops.forEach((shop, index) => {
        const marker = L.marker([shop.lat, shop.lon]).addTo(map)
            .bindPopup(`
                <div class="map-popup">
                    <strong>${shop.name}</strong><br>
                    📍 ${shop.distance.toFixed(1)} km away<br>
                    🏠 ${shop.address}<br>
                    📞 ${shop.phone}<br>
                    ✉️ ${shop.email}
                </div>
            `);

        shopMarkers.push(marker);

        const item = document.createElement('a');
        item.className = 'list-group-item list-group-item-action border-0 mb-2 shop-item';
        item.style.cursor = 'pointer';
        item.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                    <span class="font-weight-bold small">${index + 1}</span>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-0 text-sm">${shop.name}</h6>
                    <p class="text-xs text-secondary mb-0">
                        <i class="fas fa-map-marker-alt me-1"></i>${shop.distance.toFixed(1)} km away
                    </p>
                </div>
                <div class="text-end">
                    <span class="badge bg-gradient-info rounded-pill">${shop.distance.toFixed(1)} km</span>
                </div>
            </div>
        `;

        item.onclick = () => {
            map.setView([shop.lat, shop.lon], 16);
            marker.openPopup();
        };

        list.appendChild(item);
    });
    
    // Update shop count
    document.getElementById('shopCount').textContent = `${shops.length} found`;
}

/* -------------------------------------------------
   Clear markers
------------------------------------------------- */
function clearMarkers() {
    shopMarkers.forEach(m => map.removeLayer(m));
    shopMarkers = [];
}

/* -------------------------------------------------
   Initialize on page load
------------------------------------------------- */
document.addEventListener("DOMContentLoaded", function () {
    initMap();
    
    // Set Johor Bahru as default
    userLat = 1.4927;
    userLon = 103.7414;
    
    // Add initial user marker
    userMarker = L.marker([userLat, userLon], {
        icon: L.divIcon({
            className: 'user-location-marker',
            html: '<div class="user-marker"><i class="fas fa-user"></i></div>',
            iconSize: [30, 30]
        })
    }).addTo(map).bindPopup("Johor Bahru - Default Location");
    
    // Load initial shops
    loadRepairShops();
    
    // Add event listeners
    document.querySelectorAll('input[name="device"]').forEach(radio => {
        radio.addEventListener('change', e => {
            loadRepairShops(e.target.value);
        });
    });
});
</script>

<style>
/* Fix alignment issues */
.input-group {
    display: flex;
    align-items: stretch;
}

.input-group .form-control {
    flex: 1;
    min-height: 45px;
    border-radius: 0.375rem;
}

.input-group-text {
    display: flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    min-height: 45px;
    border-radius: 0.375rem 0 0 0.375rem !important;
}

.input-group .btn {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 45px;
    white-space: nowrap;
    border-radius: 0 0.375rem 0.375rem 0 !important;
}

/* Fix for number circles */
.rounded-circle {
    border-radius: 50% !important;
    width: 32px;
    height: 32px;
    min-width: 32px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Card styling */
.card {
    border: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.card.h-100 {
    height: calc(100% - 1rem);
}

.card-body {
    display: flex;
    flex-direction: column;
}

#shopList {
    flex: 1;
    overflow-y: auto;
}

/* Button group fixes */
.btn-group .btn {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.btn-group .btn-outline-secondary {
    border-color: #dee2e6;
}

.btn-group .btn-check:checked + .btn-outline-secondary {
    background-color: #5e72e4;
    color: white;
    border-color: #5e72e4;
}

/* HOVER EFFECTS - Matching dashboard style */
.shop-item {
    transition: all 0.3s ease-in-out;
    border-radius: 8px !important;
    padding: 12px 16px !important;
    margin-bottom: 8px !important;
    border: 1px solid transparent !important;
}

.shop-item:hover {
    background: linear-gradient(135deg, rgba(94, 114, 228, 0.1) 0%, rgba(130, 94, 228, 0.1) 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(94, 114, 228, 0.15) !important;
    border-color: #5e72e4 !important;
}

.shop-item:active {
    transform: translateY(0);
}

/* Button hover effects */
.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.btn:active {
    transform: translateY(0);
}

/* Form control hover effects */
.form-control:focus {
    border-color: #5e72e4;
    box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
}

/* Badge hover effects */
.badge:hover {
    transform: scale(1.05);
    transition: transform 0.2s;
}

/* User marker styling */
.user-location-marker .user-marker {
    background: #5e72e4;
    color: white;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    border: 2px solid white;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    transition: all 0.3s;
}

.user-location-marker:hover .user-marker {
    transform: scale(1.1);
    box-shadow: 0 0 15px rgba(94, 114, 228, 0.5);
}

.map-popup {
    min-width: 200px;
    font-size: 13px;
    line-height: 1.4;
}

/* Card header hover effect */
.card-header:hover {
    background-color: rgba(0,0,0,0.01);
}

/* Ensure form labels are properly spaced */
.form-label {
    display: block;
    margin-bottom: 0.25rem;
    font-weight: 600;
}

/* Custom scrollbar for shop list */
#shopList::-webkit-scrollbar {
    width: 6px;
}

#shopList::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

#shopList::-webkit-scrollbar-thumb {
    background: #5e72e4;
    border-radius: 10px;
}

#shopList::-webkit-scrollbar-thumb:hover {
    background: #485cc0;
}
</style>
@endsection