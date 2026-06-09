@extends('layouts.school')

@section('title', 'GPS Tracking Simulator')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- GPS Map Area -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden position-relative" style="height: 600px;">
            <!-- Live telemetry overlay -->
            <div class="position-absolute top-0 start-0 m-3 z-3 bg-dark bg-opacity-75 backdrop-blur text-white px-3 py-2.5 rounded-3 shadow border border-secondary border-opacity-20 d-flex gap-4 align-items-center">
                <div>
                    <span class="badge bg-danger animate-pulse me-1">●</span>
                    <strong class="small text-uppercase tracking-wider">LIVE TELEMETRY</strong>
                </div>
                <div class="border-start border-secondary border-opacity-50 ps-3">
                    <small class="text-muted">LAT/LNG:</small>
                    <span id="telemetry_latlng" class="font-monospace text-warning small">28.6139, 77.2090</span>
                </div>
                <div class="border-start border-secondary border-opacity-50 ps-3">
                    <small class="text-muted">FUEL:</small>
                    <span id="telemetry_fuel" class="font-monospace text-success small">85%</span>
                </div>
                <div class="border-start border-secondary border-opacity-50 ps-3">
                    <small class="text-muted">SPEED:</small>
                    <span id="telemetry_speed" class="font-monospace text-info small">45 km/h</span>
                </div>
            </div>

            <!-- Custom Grid Map Canvas -->
            <canvas id="gpsMapCanvas" class="w-100 h-100 bg-dark" style="display: block; cursor: grab;"></canvas>

            <!-- Map HUD controls -->
            <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3 z-3 bg-white px-4 py-2.5 rounded-pill shadow-lg d-flex gap-3 align-items-center">
                <button class="btn btn-sm btn-outline-secondary rounded-circle py-1" onclick="zoomMap(-0.1)" title="Zoom Out"><i class="bi bi-dash"></i></button>
                <button class="btn btn-sm btn-primary px-3 rounded-pill" id="simPlayPauseBtn" onclick="togglePlay()"><i class="bi bi-pause-fill"></i> Pause</button>
                <button class="btn btn-sm btn-outline-secondary px-3 rounded-pill" onclick="resetSim()"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                <button class="btn btn-sm btn-outline-secondary rounded-circle py-1" onclick="zoomMap(0.1)" title="Zoom In"><i class="bi bi-plus"></i></button>
            </div>
        </div>
    </div>

    <!-- Active Fleet Dashboard Sidebar -->
    <div class="col-lg-4">
        <div class="card-modern d-flex flex-column h-100" style="max-height: 600px;">
            <div class="card-header-modern pb-3 border-bottom mb-3">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-bus-front text-primary me-2"></i>Active Fleet</h5>
                <p class="text-muted small mb-0">Select a vehicle to track on the map</p>
            </div>
            
            <div class="flex-grow-1 overflow-y-auto pe-1" id="fleetList">
                @forelse($vehicles as $index => $v)
                    <div class="vehicle-card p-3 mb-2 rounded-3 border bg-light position-relative" style="cursor: pointer;" onclick="selectVehicle({{ $index }})" id="vehicleCard_{{ $index }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $v->vehicle_no }}</h6>
                                <small class="text-muted">{{ $v->vehicle_model ?? 'Standard Bus' }}</small>
                            </div>
                            <span class="badge bg-success text-white px-2 py-1" id="vehicleStatus_{{ $index }}">In Transit</span>
                        </div>
                        <div class="row g-2 text-muted small mt-2">
                            <div class="col-6">
                                <i class="bi bi-person me-1"></i>Driver: {{ $v->driver ? $v->driver->name : 'Unassigned' }}
                            </div>
                            <div class="col-6">
                                <i class="bi bi-telephone me-1"></i>{{ $v->driver ? $v->driver->phone : '-' }}
                            </div>
                            <div class="col-6 mt-1">
                                <i class="bi bi-people me-1"></i>Passengers: <span id="vehiclePassengers_{{ $index }}">18</span>/52
                            </div>
                            <div class="col-6 mt-1">
                                <i class="bi bi-speedometer2 me-1"></i>Speed: <span id="vehicleSpeedVal_{{ $index }}">45 km/h</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">No active vehicles registered.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .vehicle-card {
        transition: all 0.2s ease-in-out;
    }
    .vehicle-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-color: var(--primary) !important;
    }
    .vehicle-card.active-vehicle {
        border-color: var(--primary) !important;
        background-color: rgba(36, 56, 77, 0.05) !important;
        box-shadow: inset 3px 0 0 var(--primary);
    }
    .animate-pulse {
        animation: pulse-animation 1.5s infinite;
    }
    @keyframes pulse-animation {
        0% { opacity: 0.3; }
        50% { opacity: 1; }
        100% { opacity: 0.3; }
    }
    .backdrop-blur {
        backdrop-filter: blur(8px);
    }
</style>
@endsection

@section('scripts')
<script>
    // 2D City Grid & Bus Path Simulator
    const canvas = document.getElementById('gpsMapCanvas');
    const ctx = canvas.getContext('2d');
    
    let isPlaying = true;
    let scale = 1.0;
    let offset = { x: 0, y: 0 };
    
    // Simulate some realistic routes & points
    const routes = [
        {
            name: "Route A - Dwarka Sector 10 to Campus",
            color: "#3B82F6",
            points: [
                {x: 100, y: 150, name: "Dwarka Sector 10 Metro"},
                {x: 250, y: 150, name: "Sector 6 Market"},
                {x: 350, y: 220, name: "Dwarka Mor Stop"},
                {x: 450, y: 320, name: "Sector 3 Crossing"},
                {x: 550, y: 450, name: "Gurukul School Campus"}
            ]
        },
        {
            name: "Route B - Janakpuri West to Campus",
            color: "#EF4444",
            points: [
                {x: 150, y: 50, name: "Janakpuri West Metro"},
                {x: 300, y: 120, name: "Uttam Nagar East"},
                {x: 400, y: 250, name: "Kiran Garden Stop"},
                {x: 480, y: 380, name: "Matiala Crossing"},
                {x: 550, y: 450, name: "Gurukul School Campus"}
            ]
        },
        {
            name: "Route C - Vikaspuri to Campus",
            color: "#10B981",
            points: [
                {x: 80, y: 380, name: "Vikaspuri Outer Ring Road"},
                {x: 200, y: 380, name: "Hastsal Village"},
                {x: 350, y: 420, name: "Mohan Garden Stop"},
                {x: 480, y: 450, name: "Raja Puri Stop"},
                {x: 550, y: 450, name: "Gurukul School Campus"}
            ]
        }
    ];

    // Vehicles array mapping the DB vehicles
    const vehiclesData = @json($vehicles);
    let vehiclesList = [];

    // Initialize simulation vehicles
    vehiclesData.forEach((v, index) => {
        const routeIdx = index % routes.length;
        const route = routes[routeIdx];
        vehiclesList.push({
            id: index,
            name: v.vehicle_no,
            route: route,
            color: route.color,
            currentSegment: 0,
            progress: Math.random(), // Start at random point along route segment
            speed: 0.005 + (Math.random() * 0.003),
            passengerCount: Math.floor(10 + Math.random() * 30),
            fuel: Math.floor(60 + Math.random() * 35),
            status: "In Transit"
        });
    });

    let selectedVehicleIndex = 0;

    function resizeCanvas() {
        canvas.width = canvas.parentElement.clientWidth;
        canvas.height = canvas.parentElement.clientHeight;
    }
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    // Map Pan / Drag handlers
    let isDragging = false;
    let startPan = { x: 0, y: 0 };

    canvas.addEventListener('mousedown', (e) => {
        isDragging = true;
        canvas.style.cursor = 'grabbing';
        startPan = { x: e.clientX - offset.x, y: e.clientY - offset.y };
    });

    canvas.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        offset.x = e.clientX - startPan.x;
        offset.y = e.clientY - startPan.y;
    });

    canvas.addEventListener('mouseup', () => {
        isDragging = false;
        canvas.style.cursor = 'grab';
    });

    function togglePlay() {
        isPlaying = !isPlaying;
        document.getElementById('simPlayPauseBtn').innerHTML = isPlaying 
            ? '<i class="bi bi-pause-fill"></i> Pause' 
            : '<i class="bi bi-play-fill"></i> Play';
    }

    function resetSim() {
        vehiclesList.forEach(v => {
            v.currentSegment = 0;
            v.progress = 0;
            v.status = "In Transit";
        });
    }

    function zoomMap(val) {
        scale = Math.max(0.5, Math.min(2.5, scale + val));
    }

    function selectVehicle(idx) {
        selectedVehicleIndex = idx;
        document.querySelectorAll('.vehicle-card').forEach(el => el.classList.remove('active-vehicle'));
        const card = document.getElementById(`vehicleCard_${idx}`);
        if (card) card.classList.add('active-vehicle');
    }

    // Main animation loop
    function updateAndDraw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        ctx.save();
        ctx.translate(offset.x + canvas.width/2, offset.y + canvas.height/2);
        ctx.scale(scale, scale);
        // Translate back from center
        ctx.translate(-300, -250);

        // 1. Draw City Grid / Streets background
        ctx.strokeStyle = "#374151";
        ctx.lineWidth = 1;
        for (let i = -200; i < 900; i += 80) {
            ctx.beginPath();
            ctx.moveTo(i, -200);
            ctx.lineTo(i, 800);
            ctx.stroke();

            ctx.beginPath();
            ctx.moveTo(-200, i);
            ctx.lineTo(900, i);
            ctx.stroke();
        }

        // 2. Draw Routes Lines
        routes.forEach(route => {
            ctx.beginPath();
            ctx.strokeStyle = route.color + "55"; // Semi-transparent route path
            ctx.lineWidth = 6;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            
            route.points.forEach((pt, i) => {
                if (i === 0) ctx.moveTo(pt.x, pt.y);
                else ctx.lineTo(pt.x, pt.y);
            });
            ctx.stroke();

            // Draw Stops
            route.points.forEach((pt, i) => {
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, i === route.points.length - 1 ? 8 : 4, 0, Math.PI * 2);
                ctx.fillStyle = i === route.points.length - 1 ? "#EF4444" : "#9CA3AF";
                ctx.fill();
                ctx.strokeStyle = "#ffffff";
                ctx.lineWidth = 1.5;
                ctx.stroke();
            });
        });

        // 3. Update & Draw Vehicles
        vehiclesList.forEach((v, index) => {
            const points = v.route.points;
            let currentPt = points[v.currentSegment];
            let nextPt = points[v.currentSegment + 1];

            if (isPlaying && v.status === "In Transit") {
                v.progress += v.speed;
                if (v.progress >= 1.0) {
                    v.progress = 0;
                    v.currentSegment++;
                    if (v.currentSegment >= points.length - 1) {
                        // Reached campus, pause or start route again
                        v.status = "Stopped";
                        setTimeout(() => {
                            v.currentSegment = 0;
                            v.status = "In Transit";
                            v.passengerCount = Math.floor(10 + Math.random() * 30);
                            v.fuel = Math.max(20, v.fuel - 10);
                        }, 5000);
                    }
                }
            }

            // Calculate exact position
            let x = 300;
            let y = 250;
            if (nextPt) {
                x = currentPt.x + (nextPt.x - currentPt.x) * v.progress;
                y = currentPt.y + (nextPt.y - currentPt.y) * v.progress;
            } else {
                x = currentPt.x;
                y = currentPt.y;
            }

            // Draw Bus Icon/Marker
            ctx.beginPath();
            ctx.arc(x, y, 10, 0, Math.PI * 2);
            ctx.fillStyle = v.color;
            ctx.fill();
            ctx.strokeStyle = "#ffffff";
            ctx.lineWidth = 2;
            ctx.stroke();

            // Highlight selected vehicle
            if (index === selectedVehicleIndex) {
                ctx.beginPath();
                ctx.arc(x, y, 16, 0, Math.PI * 2);
                ctx.strokeStyle = "#ffffff";
                ctx.lineWidth = 1;
                ctx.setLineDash([4, 4]);
                ctx.stroke();
                ctx.setLineDash([]);

                // Update Telemetry Display on HUD
                document.getElementById('telemetry_latlng').textContent = `${(28.6139 + (y - 250)/1000).toFixed(4)}, ${(77.2090 + (x - 300)/1000).toFixed(4)}`;
                document.getElementById('telemetry_fuel').textContent = `${v.fuel}%`;
                
                const speedKmh = v.status === "Stopped" ? 0 : Math.round(v.speed * 8000);
                document.getElementById('telemetry_speed').textContent = `${speedKmh} km/h`;

                // Update sidebar list items
                const statusBadge = document.getElementById(`vehicleStatus_${index}`);
                if (statusBadge) {
                    statusBadge.textContent = v.status;
                    statusBadge.className = v.status === "Stopped" ? "badge bg-danger text-white px-2 py-1" : "badge bg-success text-white px-2 py-1";
                }
                const passengerText = document.getElementById(`vehiclePassengers_${index}`);
                if (passengerText) passengerText.textContent = v.passengerCount;

                const speedText = document.getElementById(`vehicleSpeedVal_${index}`);
                if (speedText) speedText.textContent = `${speedKmh} km/h`;
            }
        });

        ctx.restore();
        requestAnimationFrame(updateAndDraw);
    }

    // Start simulation loop
    selectVehicle(0);
    requestAnimationFrame(updateAndDraw);
</script>
@endsection
