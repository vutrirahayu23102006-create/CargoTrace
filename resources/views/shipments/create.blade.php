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
            background: #F8FAFC;
            color: #172B4D;
            min-height: 100vh;
        }

        header {
            background: #FFFFFF;
            padding: 21px 5%;
            border-bottom: 1px solid #E8EDF3;
            box-shadow: 0 2px 10px rgba(23, 43, 77, 0.04);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #172B4D;
        }

        .logo span {
            color: #F97316;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 22px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 29px;
            margin-bottom: 9px;
            color: #172B4D;
        }

        .heading p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-card {
            background: #FFFFFF;
            padding: 35px;
            border-radius: 15px;
            border: 1px solid #E8EDF3;
            box-shadow: 0 5px 20px rgba(23, 43, 77, 0.05);
        }

        .form-intro {
            padding-bottom: 22px;
            margin-bottom: 25px;
            border-bottom: 1px solid #EEF1F5;
        }

        .form-intro h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .form-intro p {
            color: #94A3B8;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .field {
            margin-bottom: 5px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DCE3EC;
            border-radius: 8px;
            font-size: 14px;
            background: #FFFFFF;
            color: #172B4D;
            transition: 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #F97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.12);
        }

        input::placeholder {
            color: #A0AEC0;
        }

        .error {
            color: #DC2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-box {
            background: #FEF2F2;
            color: #991B1B;
            padding: 15px 18px;
            border-radius: 9px;
            border: 1px solid #FECACA;
            margin-bottom: 24px;
            font-size: 13px;
            line-height: 1.8;
        }

        .error-box strong {
            display: block;
            margin-bottom: 5px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #EEF1F5;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 23px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-save {
            background: #F97316;
            color: #FFFFFF;
        }

        .btn-save:hover {
            background: #EA580C;
        }

        .btn-cancel {
            background: #FFF7ED;
            color: #C2410C;
            border: 1px solid #FED7AA;
        }

        .btn-cancel:hover {
            background: #FFEDD5;
        }

        .required-note {
            color: #94A3B8;
            font-size: 12px;
            margin-top: 20px;
        }

        @media(max-width: 650px) {
            .container {
                margin: 25px auto;
                padding: 0 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .field.full {
                grid-column: auto;
            }

            .form-card {
                padding: 23px 18px;
            }

            .heading h1 {
                font-size: 24px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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
        <p>Register a new shipment and enter its delivery information.</p>
    </div>

    <div class="form-card">

        <div class="form-intro">
            <h2>Shipment Information</h2>
            <p>Complete the information below to create a new shipment.</p>
        </div>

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

            <p class="required-note">* Required fields</p>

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
