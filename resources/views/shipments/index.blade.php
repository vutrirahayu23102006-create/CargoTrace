
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipments | CargoTrace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        .header {
            background: #10243e;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .logo span {
            color: #22c7b8;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        .container {
            padding: 35px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .page-heading h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .back-btn {
            background: #173c60;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .filters {
            background: white;
            padding: 22px;
            border-radius: 12px;
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filters input,
        .filters select {
            padding: 12px;
            border: 1px solid #dce3ec;
            border-radius: 7px;
            font-size: 13px;
        }

        .filters input {
            flex: 1;
            min-width: 200px;
        }

        .filters button {
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            background: #176b78;
            color: white;
            cursor: pointer;
        }

        .table-container {
            background: white;
            padding: 24px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .table-container h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 11px;
            font-weight: bold;
        }

        .detail-btn {
            display: inline-block;
            padding: 8px 13px;
            background: #176b78;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }

        .detail-btn:hover {
            background: #12535e;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            .container {
                padding: 18px;
            }

            .header {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="logo">Cargo<span>Trace</span></div>

        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('shipments.index') }}">Shipments</a>
        </nav>
    </header>

    <main class="container">

        <div class="page-heading">
            <div>
                <h1>Shipments</h1>
                <p>Manage and monitor all global shipments.</p>
            </div>

            <a href="{{ route('dashboard') }}" class="back-btn">
                Back to Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('shipments.index') }}" class="filters">

            <input
                type="text"
                name="search"
                placeholder="Search shipment number or cargo..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Status</option>

                @foreach (['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'] as $status)
                    <option value="{{ $status }}"
                        {{ request('status') == $status ? 'selected' : '' }}>
                        {{ str_replace('_', ' ', $status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Search</button>

        </form>

        <section class="table-container">

            <h2>Shipment List</h2>

            <table>
                <thead>
                    <tr>
                        <th>Shipment Number</th>
                        <th>Customer</th>
                        <th>Carrier</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Cargo Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($shipments as $shipment)
                        <tr>
                            <td>
                                <strong>{{ $shipment->shipment_number }}</strong>
                            </td>

                            <td>{{ $shipment->customer->name ?? '-' }}</td>

                            <td>{{ $shipment->carrier->name ?? '-' }}</td>

                            <td>
                                {{ $shipment->origin->city ?? '-' }},
                                {{ $shipment->origin->country ?? '' }}
                            </td>

                            <td>
                                {{ $shipment->destination->city ?? '-' }},
                                {{ $shipment->destination->country ?? '' }}
                            </td>

                            <td>{{ $shipment->cargo_type }}</td>

                            <td>
                                <span class="status">
                                    {{ str_replace('_', ' ', $shipment->status) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('shipments.show', $shipment->id) }}"
                                    class="detail-btn">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                No shipments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">
                {{ $shipments->links() }}
            </div>

        </section>

    </main>

</body>
</html>
