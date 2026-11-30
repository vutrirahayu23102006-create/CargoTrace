<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Details | CargoTrace</title>

    <style>
        .globe3d-stage {
            position: relative;
            width: 100%;
            height: 360px;
            border-radius: 14px;
            overflow: hidden;
            background: radial-gradient(ellipse at 45% 40%, #1F2D4A 0%, #0F1A2E 60%, #070E1A 100%);
            border: 1px solid #E2E8F0;
        }
        .globe3d-canvas { width: 100%; height: 100%; cursor: grab; touch-action: none; }
        .globe3d-canvas:active { cursor: grabbing; }
        .globe3d-controls {
            position: absolute;
            bottom: 12px; right: 12px;
            z-index: 12;
            display: flex;
            gap: 6px;
        }
        .globe3d-btn {
            width: 32px; height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(15,26,46,0.85);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .globe3d-btn:hover { background: #EA580C; border-color: #EA580C; }
        .globe3d-reset { width: auto; padding: 0 11px; font-size: 11px; font-weight: 700; }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F8FAFC;
            color: #172B4D;
        }

        header {
            background: #FFFFFF;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 12px rgba(23, 43, 77, .06);
        }

        header h2 {
            color: #F97316;
            font-size: 23px;
            font-weight: 800;
        }

        header nav {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        header nav a {
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        header nav a:hover {
            color: #F97316;
        }

        .logout-button {
            background: #FFF0E2;
            color: #EA580C;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 32px auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 28px;
            color: #172B4D;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748B;
            font-size: 14px;
        }

        .back-button {
            background: #F97316;
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back-button:hover,
        .submit-button:hover {
            background: #EA580C;
        }

        .card {
            background: #FFFFFF;
            padding: 25px;
            border: 1px solid #E9EEF5;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(23, 43, 77, .04);
        }

        .card h2 {
            color: #172B4D;
            font-size: 19px;
            margin-bottom: 20px;
            padding-bottom: 13px;
            border-bottom: 2px solid #FFF0E2;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .detail-item label {
            display: block;
            color: #94A3B8;
            font-size: 12px;
            margin-bottom: 7px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .detail-item p {
            font-size: 15px;
            font-weight: 700;
            color: #172B4D;
            overflow-wrap: anywhere;
        }

        .route-box {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
        }

        .route-location {
            background: #FFF7ED;
            border: 1px solid #FFEDD5;
            padding: 22px;
            border-radius: 11px;
        }

        .route-location small {
            color: #EA580C;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .route-location h3 {
            color: #172B4D;
            margin: 9px 0 5px;
            font-size: 19px;
        }

        .route-location p {
            color: #64748B;
            font-size: 14px;
        }

        .route-arrow {
            color: #F97316;
            font-size: 30px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #FFF0E2;
            color: #C2410C;
        }

        .status.OPEN {
            background: #FFF0E2;
            color: #C2410C;
        }

        .status.INVESTIGATING {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .status.RESOLVED {
            background: #DCFCE7;
            color: #15803D;
        }

        .timeline {
            border-left: 3px solid #FDBA74;
            margin-left: 10px;
            padding-left: 25px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 25px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -34px;
            top: 3px;
            width: 14px;
            height: 14px;
            background: #F97316;
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 2px #FDBA74;
        }

        .timeline-item h3 {
            font-size: 15px;
            color: #EA580C;
            margin-bottom: 8px;
        }

        .timeline-item p {
            font-size: 13px;
            color: #64748B;
            margin-bottom: 6px;
            line-height: 1.5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #172B4D;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #F97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, .12);
        }

        .form-group textarea {
            min-height: 95px;
            resize: vertical;
        }

        .submit-button {
            background: #F97316;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .exception {
            border: 1px solid #FED7AA;
            border-left: 4px solid #F97316;
            background: #FFFAF5;
            padding: 18px;
            border-radius: 9px;
            margin-bottom: 15px;
        }

        .exception-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .exception h3 {
            font-size: 15px;
            color: #172B4D;
        }

        .exception p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .exception-form {
            display: flex;
            align-items: end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
            padding-top: 14px;
            border-top: 1px solid #FFEDD5;
        }

        .exception-form .form-group {
            flex: 1;
            min-width: 180px;
            margin: 0;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .empty {
            color: #94A3B8;
            font-size: 14px;
            padding: 10px 0;
        }

        .divider {
            border: none;
            border-top: 1px solid #FFEDD5;
            margin: 22px 0;
        }

        #shipment-route-map {
            width: 100%;
            height: 420px;
            border-radius: 11px;
            overflow: hidden;
            z-index: 1;
        }

        @media (max-width: 750px) {
            .grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .route-box {
                grid-template-columns: 1fr;
            }

            .route-arrow {
                transform: rotate(90deg);
                text-align: center;
            }
        }

        @media (max-width: 520px) {
            .grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                width: 94%;
                margin: 22px auto;
            }

            .card {
                padding: 18px;
            }

            header {
                padding: 17px 4%;
            }

            header nav {
                gap: 12px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            #shipment-route-map {
                height: 320px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>CargoTrace</h2>

    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('shipments.index') }}">Shipments</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>Shipment Details</h1>
            <p>Shipment Number: {{ $shipment->shipment_number }}</p>
        </div>

        <a href="{{ route('shipments.index') }}" class="back-button">
            Back to Shipments
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please check the following errors:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SHIPMENT INFORMATION --}}
    <section class="card">
        <h2>Shipment Information</h2>

        <div class="grid">
            <div class="detail-item">
                <label>Shipment Number</label>
                <p>{{ $shipment->shipment_number }}</p>
            </div>

            <div class="detail-item">
                <label>Current Status</label>
                <p>
                    <span class="status">
                        {{ str_replace('_', ' ', $shipment->status) }}
                    </span>
                </p>
            </div>

            <div class="detail-item">
                <label>Customer</label>
                <p>{{ $shipment->customer->name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Carrier</label>
                <p>{{ $shipment->carrier->name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Cargo Type</label>
                <p>{{ $shipment->cargo_type }}</p>
            </div>

            <div class="detail-item">
                <label>Total Weight</label>
                <p>{{ number_format((float) $shipment->total_weight_kg, 2) }} kg</p>
            </div>

            <div class="detail-item">
                <label>Total Volume</label>
                <p>{{ number_format((float) $shipment->total_volume_m3, 3) }} m³</p>
            </div>

            <div class="detail-item">
                <label>Expected Departure</label>
                <p>
                    {{ $shipment->expected_departure_at
                        ? $shipment->expected_departure_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Expected Arrival</label>
                <p>
                    {{ $shipment->expected_arrival_at
                        ? $shipment->expected_arrival_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Estimated Arrival</label>
                <p>
                    {{ $shipment->estimated_arrival_at
                        ? $shipment->estimated_arrival_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Actual Delivery</label>
                <p>
                    {{ $shipment->actual_delivered_at
                        ? $shipment->actual_delivered_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>
        </div>
    </section>

    {{-- SHIPPING ROUTE --}}
    <section class="card">
        <h2>Shipping Route</h2>

        <div class="route-box">
            <div class="route-location">
                <small>ORIGIN</small>
                <h3>{{ $shipment->origin->city ?? '-' }}</h3>
                <p>{{ $shipment->origin->country ?? '-' }}</p>
            </div>

            <div class="route-arrow">→</div>

            <div class="route-location">
                <small>DESTINATION</small>
                <h3>{{ $shipment->destination->city ?? '-' }}</h3>
                <p>{{ $shipment->destination->country ?? '-' }}</p>
            </div>
        </div>
    </section>

    {{-- ETA & WEATHER ANALYSIS --}}
    <section class="card">
        <h2>ETA &amp; Destination Weather</h2>

        <div class="grid">
            <div class="detail-item">
                <label>ETA Status</label>
                <p>
                    <span class="status {{ $etaAnalysis['is_delayed'] ? 'OPEN' : 'RESOLVED' }}">
                        {{ $etaAnalysis['status'] }}
                    </span>
                </p>
            </div>

            <div class="detail-item">
                <label>Delay Duration / Severity</label>
                <p>
                    {{ $etaAnalysis['delay_hours'] }} hrs ({{ $etaAnalysis['severity'] }})
                </p>
            </div>

            <div class="detail-item">
                <label>Destination Weather (Open-Meteo)</label>
                <p>
                    @if(!empty($destinationWeather))
                        {{ $destinationWeather['temperature'] }}°C &bull;
                        {{ $destinationWeather['condition'] }} &bull;
                        Wind {{ $destinationWeather['windspeed'] }} km/h
                    @else
                        Weather service temporarily unavailable
                    @endif
                </p>
            </div>
        </div>
    </section>

    {{-- SHIPMENT ROUTE MAP --}}
    <section class="card">
        <h2>Shipment Route Map</h2>

        <p style="color:#64748B; font-size:14px; margin-bottom:15px;">
            Map showing the shipment origin, tracking locations, and destination.
        </p>

        @if($mapPoints->count() > 0)
            <div class="globe3d-stage">
                <div id="shipment-route-map" class="globe3d-canvas"></div>
                <div class="globe3d-controls">
                    <button type="button" id="shipZoomIn" class="globe3d-btn" title="Zoom In">+</button>
                    <button type="button" id="shipZoomOut" class="globe3d-btn" title="Zoom Out">&minus;</button>
                    <button type="button" id="shipReset" class="globe3d-btn globe3d-reset" title="Reset View">Reset</button>
                </div>
            </div>

            <p style="color:#94A3B8; font-size:12px; margin-top:12px;">
                Map data is based on saved location coordinates.
                The line connects the recorded locations in sequence.
            </p>
        @else
            <p class="empty">
                Map coordinates are not available for this shipment's locations yet.
            </p>
        @endif
    </section>

    {{-- TRACKING TIMELINE --}}
    <section class="card">
        <h2>Tracking Timeline</h2>

        @if($shipment->trackingEvents->count() > 0)
            <div class="timeline">
                @foreach($shipment->trackingEvents->sortBy('event_time') as $event)
                    <div class="timeline-item">
                        <h3>
                            {{ str_replace('_', ' ', $event->status) }}
                        </h3>

                        <p>
                            <strong>Location:</strong>
                            {{ $event->location->city ?? 'Unknown location' }}
                            @if($event->location)
                                , {{ $event->location->country }}
                            @endif
                        </p>

                        <p>
                            <strong>Date:</strong>
                            {{ $event->event_time
                                ? $event->event_time->format('d M Y, H:i')
                                : '-' }}
                        </p>

                        <p>
                            <strong>Updated by:</strong>
                            {{ $event->creator->name ?? '-' }}
                        </p>

                        @if($event->description)
                            <p>{{ $event->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="empty">No tracking events have been recorded yet.</p>
        @endif
    </section>

    {{-- ADD TRACKING UPDATE --}}
    @if(in_array(auth()->user()->role, ['admin', 'operator']) && $shipment->status !== 'DELIVERED')
        <section class="card">
            <h2>Add Tracking Update</h2>

            <form action="{{ route('shipments.tracking.store', $shipment->id) }}"
                  method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Shipment Status</label>
                        <select name="status" required>
                            <option value="">Select Status</option>
                            @foreach(['BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status') === $status ? 'selected' : '' }}>
                                    {{ str_replace('_', ' ', $status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Current Location</label>
                        <select name="location_id" required>
                            <option value="">Select Location</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}"
                                    {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                    {{ $location->city }}, {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Event Date and Time</label>
                        <input type="datetime-local"
                               name="event_time"
                               value="{{ old('event_time') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"
                                  placeholder="Enter tracking information...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Save Tracking Update
                </button>
            </form>
        </section>
    @endif

    {{-- SHIPMENT EXCEPTIONS --}}
    <section class="card">
        <h2>Shipment Exceptions</h2>

        {{-- REPORT EXCEPTION --}}
        @if(in_array(auth()->user()->role, ['admin', 'operator']))
            <h3 style="font-size:16px; margin-bottom:15px; color:#334155;">
                Report a Shipment Problem
            </h3>

            <form action="{{ route('shipments.exceptions.store', $shipment->id) }}"
                  method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Exception Type</label>
                        <select name="exception_type" required>
                            <option value="">Select Exception Type</option>
                            <option value="CUSTOMS_HOLD">Customs Hold</option>
                            <option value="WEATHER_DELAY">Weather Delay</option>
                            <option value="PORT_CONGESTION">Port Congestion</option>
                            <option value="DAMAGED">Damaged</option>
                            <option value="MISROUTED">Misrouted</option>
                            <option value="DOCUMENTATION_ISSUE">Documentation Issue</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Severity</label>
                        <select name="severity" required>
                            <option value="">Select Severity</option>
                            <option value="LOW">Low</option>
                            <option value="MEDIUM">Medium</option>
                            <option value="HIGH">High</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Description</label>
                        <textarea name="description"
                                  placeholder="Describe the shipment problem..."
                                  required>{{ old('description') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Report Exception
                </button>
            </form>

            <hr class="divider">
        @endif

        {{-- EXCEPTION LIST --}}
        <h3 style="font-size:16px; margin-bottom:15px; color:#334155;">
            Reported Problems
        </h3>

        @if($shipment->exceptions->count() > 0)

            @foreach($shipment->exceptions->sortByDesc('detected_at') as $exception)
                <div class="exception">

                    <div class="exception-top">
                        <h3>
                            {{ str_replace('_', ' ', $exception->exception_type) }}
                        </h3>

                        <span class="status {{ $exception->status }}">
                            {{ $exception->status }}
                        </span>
                    </div>

                    <p>
                        <strong>Severity:</strong>
                        {{ $exception->severity }}
                    </p>

                    <p>
                        <strong>Description:</strong>
                        {{ $exception->description }}
                    </p>

                    <p>
                        <strong>Reported at:</strong>
                        {{ $exception->detected_at
                            ? $exception->detected_at->format('d M Y, H:i')
                            : '-' }}
                    </p>

                    @if($exception->status === 'RESOLVED')
                        <p>
                            <strong>Resolved at:</strong>
                            {{ $exception->resolved_at
                                ? $exception->resolved_at->format('d M Y, H:i')
                                : '-' }}
                        </p>

                        <p>
                            <strong>Resolved by:</strong>
                            {{ $exception->resolver->name ?? '-' }}
                        </p>
                    @endif

                    {{-- UPDATE EXCEPTION STATUS --}}
                    @if(in_array(auth()->user()->role, ['admin', 'operator']))
                        <form action="{{ route('shipments.exceptions.update', $exception->id) }}"
                              method="POST"
                              class="exception-form">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label>Update Exception Status</label>

                                <select name="status" required>
                                    <option value="OPEN"
                                        {{ $exception->status === 'OPEN' ? 'selected' : '' }}>
                                        Open
                                    </option>

                                    <option value="INVESTIGATING"
                                        {{ $exception->status === 'INVESTIGATING' ? 'selected' : '' }}>
                                        Investigating
                                    </option>

                                    <option value="RESOLVED"
                                        {{ $exception->status === 'RESOLVED' ? 'selected' : '' }}>
                                        Resolved
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="submit-button">
                                Update Status
                            </button>
                        </form>
                    @endif

                </div>
            @endforeach

        @else
            <p class="empty">No shipment exceptions reported.</p>
        @endif
    </section>

</main>

<script src="{{ asset('js/i18n.js') }}"></script>
@if($mapPoints->count() > 0)
    <script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
    <script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js"></script>
    <script src="{{ asset('js/globe3d.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            initCargoGlobe3D({
                containerId: 'shipment-route-map',
                points: @json($mapPoints),
                connectSequential: true,
                zoomInId: 'shipZoomIn',
                zoomOutId: 'shipZoomOut',
                resetId: 'shipReset'
            });
        });
    </script>
@endif

</body>
</html>
