
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Shipment | CargoTrace</title>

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

        header {
            background: #10243e;
            color: white;
            padding: 22px 35px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .logo span {
            color: #22c7b8;
        }

        .container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #64748b;
            font-size: 14px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .field {
            margin-bottom: 20px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3ec;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #176b78;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 22px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-save {
            background: #176b78;
            color: white;
        }

        .btn-cancel {
            background: #e2e8f0;
            color: #334155;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Cargo<span>Trace</span></div>
</header>

<main class="container">

    <div class="heading">
        <h1>Add New Shipment</h1>
        <p>Enter shipment information to register a new delivery.</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div class="error-box">
                <strong>Please check the following errors:</strong>
                <ul style="margin: 10px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shipments.store') }}">
            @csrf

            <div class="form-grid">

                <div class="field">
                    <label>Customer *</label>
                    <select name="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Carrier *</label>
                    <select name="carrier_id" required>
                        <option value="">Select Carrier</option>
                        @foreach ($carriers as $carrier)
                            <option value="{{ $carrier->id }}"
                                {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>
                                {{ $carrier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Origin *</label>
                    <select name="origin_location_id" required>
                        <option value="">Select Origin</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('origin_location_id') == $location->id ? 'selected' : '' }}>
                                {{ $location->city }}, {{ $location->country }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Destination *</label>
                    <select name="destination_location_id" required>
                        <option value="">Select Destination</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}"
                                {{ old('destination_location_id') == $location->id ? 'selected' : '' }}>
                                {{ $location->city }}, {{ $location->country }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Cargo Type *</label>
                    <input
                        type="text"
                        name="cargo_type"
                        value="{{ old('cargo_type') }}"
                        placeholder="Example: Electronics"
                        required
                    >
                </div>

                <div class="field">
                    <label>Total Weight (KG)</label>
                    <input
                        type="number"
                        name="total_weight_kg"
                        value="{{ old('total_weight_kg') }}"
                        step="0.01"
                        min="0"
                        placeholder="Example: 25.50"
                    >
                </div>

                <div class="field">
                    <label>Total Volume (M³)</label>
                    <input
                        type="number"
                        name="total_volume_m3"
                        value="{{ old('total_volume_m3') }}"
                        step="0.001"
                        min="0"
                        placeholder="Example: 0.500"
                    >
                </div>

                <div class="field">
                    <label>Expected Departure *</label>
                    <input
                        type="datetime-local"
                        name="expected_departure_at"
                        value="{{ old('expected_departure_at') }}"
                        required
                    >
                </div>

                <div class="field full">
                    <label>Expected Arrival *</label>
                    <input
                        type="datetime-local"
                        name="expected_arrival_at"
                        value="{{ old('expected_arrival_at') }}"
                        required
                    >
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-save">
                    Save Shipment
                </button>

                <a href="{{ route('shipments.index') }}" class="btn btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</main>

</body>
</html>
