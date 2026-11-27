
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Details | CargoTrace</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #26364a;
        }

        header {
            background: #10243e;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 22px;
        }

        header nav {
            display: flex;
            gap: 18px;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        header a:hover {
            color: #22c7b8;
        }

        .logout-button {
            background: #22c7b8;
            color: #10243e;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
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
            color: #10243e;
            font-size: 27px;
        }

        .back-button {
            background: #10243e;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(16, 36, 62, 0.06);
        }

        .card h2 {
            color: #10243e;
            font-size: 19px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9eef4;
            padding-bottom: 12px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .detail-item {
            margin-bottom: 8px;
        }

        .detail-item label {
            display: block;
            color: #8290a2;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-item p {
            font-size: 15px;
            font-weight: bold;
            color: #26364a;
            overflow-wrap: anywhere;
        }

        .route-box {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
        }

        .route-location {
            background: #f4f8fb;
            padding: 20px;
            border-radius: 9px;
        }

        .route-location small {
            color: #8290a2;
        }

        .route-location h3 {
            color: #10243e;
            margin-top: 8px;
        }

        .route-arrow {
            color: #22b8aa;
            font-size: 28px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #e1f6f3;
            color: #087e72;
        }

        .status.OPEN {
            background: #fff0e2;
            color: #b96a17;
        }

        .status.INVESTIGATING {
            background: #e7efff;
            color: #315eaa;
        }

        .status.RESOLVED {
            background: #e1f6e9;
            color: #21834b;
        }

        .timeline {
            border-left: 3px solid #22c7b8;
            margin-left: 10px;
            padding-left: 25px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 25px;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -34px;
            top: 3px;
            width: 14px;
            height: 14px;
            background: #22c7b8;
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 2px #22c7b8;
        }

        .timeline-item h3 {
            font-size: 15px;
            color: #10243e;
            margin-bottom: 6px;
        }

        .timeline-item p {
            font-size: 13px;
            color: #68778a;
            margin-bottom: 5px;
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
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
            color: #34465d;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8e0e9;
            border-radius: 6px;
            outline: none;
            background: white;
            color: #26364a;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #22c7b8;
        }

        .form-group textarea {
            min-height: 90px;
            resize: vertical;
        }

        .submit-button {
            background: #22c7b8;
            color: #10243e;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #18ad9f;
        }

        .exception {
            border: 1px solid #e2e8ef;
            border-left: 4px solid #e5a34c;
            padding: 18px;
            border-radius: 8px;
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
            color: #10243e;
        }

        .exception p {
            color: #65758a;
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
            border-top: 1px solid #e9eef4;
        }

        .exception-form .form-group {
            flex: 1;
            min-width: 180px;
            margin: 0;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e1f6e9;
            color: #21834b;
        }

        .alert-error {
            background: #fdeaea;
            color: #b42318;
        }

        .empty {
            color: #8290a2;
            font-size: 14px;
            padding: 10px 0;
        }

        .divider {
            border: none;
            border-top: 1px solid #e9eef4;
            margin: 20px 0;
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
            }

            .card {
                padding: 18px;
            }

            header {
                padding: 18px 4%;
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
            <p style="color:#8290a2; margin-top:7px;">
                Shipment Number: {{ $shipment->shipment_number }}
            </p>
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

    {{-- SHIPMENT ROUTE MAP --}}
    <section class="card">
        <h2>Shipment Route Map</h2>

        <p style="color:#68778a; font-size:14px; margin-bottom:15px;">
            Map showing the shipment origin, tracking locations, and destination.
        </p>

        @if($mapPoints->count() > 0)
            <div id="shipment-route-map"
                 style="width:100%; height:420px; border-radius:10px; overflow:hidden; z-index:1;">
            </div>

            <p style="color:#8290a2; font-size:12px; margin-top:12px;">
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
            <h3 style="font-size:16px; margin-bottom:15px; color:#34465d;">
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
        <h3 style="font-size:16px; margin-bottom:15px; color:#34465d;">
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


@if($mapPoints->count() > 0)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapPoints = @json($mapPoints);
            const mapElement = document.getElementById('shipment-route-map');

            if (!mapElement || !mapPoints.length) {
                return;
            }

            const map = L.map(mapElement);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const routeCoordinates = [];

            mapPoints.forEach(function (point) {
                const coordinate = [point.lat, point.lng];

                routeCoordinates.push(coordinate);

                L.marker(coordinate)
                    .addTo(map)
                    .bindPopup(
                        '<strong>' + point.label + '</strong>'
                    );
            });

            if (routeCoordinates.length > 1) {
                const routeLine = L.polyline(routeCoordinates, {
                    color: '#22c7b8',
                    weight: 4
                }).addTo(map);

                map.fitBounds(routeLine.getBounds(), {
                    padding: [30, 30]
                });
            } else {
                map.setView(routeCoordinates[0], 5);
            }
        });
    </script>
@endif

</body>
</html>
