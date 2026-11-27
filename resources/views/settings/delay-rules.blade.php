<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delay Rules Settings | CargoTrace</title>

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

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #10243e;
            color: white;
            position: fixed;
            padding: 28px 20px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .logo span {
            color: #22c7b8;
        }

        .menu-title {
            color: #8fa4bd;
            font-size: 11px;
            margin: 25px 10px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 8px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #1e4265;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: #10243e;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .topbar p {
            color: #64748b;
            font-size: 14px;
        }

        .card {
            max-width: 850px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .card h2 {
            color: #10243e;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            padding-left: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #10243e;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #22c7b8;
            box-shadow: 0 0 0 3px rgba(34,199,184,0.12);
        }

        small {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.5;
        }

        .rule-info {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 25px;
            color: #334155;
            font-size: 14px;
            line-height: 1.8;
        }

        .rule-info h3 {
            color: #10243e;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .save-button {
            background: #22c7b8;
            color: #10243e;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .save-button:hover {
            background: #19b3a5;
        }

        .back-link {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #10243e;
        }

        .logout button {
            width: 100%;
            margin-top: 30px;
            padding: 12px;
            background: #dc5555;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">Cargo<span>Trace</span></div>

        <div class="menu-title">MAIN MENU</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}">▦ &nbsp; Dashboard</a>
            <a href="{{ route('shipments.index') }}">▤ &nbsp; Shipments</a>
        </nav>

        <div class="menu-title">MANAGEMENT</div>

        <nav class="menu">
            <a href="{{ route('settings.delay-rules') }}" class="active">
                ⚙ &nbsp; Delay Rules Settings
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main">

        <header class="topbar">
            <h1>Delay Rules Settings</h1>
            <p>Configure shipment delay classification thresholds.</p>
        </header>

        <section class="card">
            <h2>Delay Threshold Configuration</h2>

            <p class="description">
                Atur batas waktu keterlambatan pengiriman CargoTrace.
                Perubahan ini akan digunakan oleh sistem untuk menentukan
                tingkat keterlambatan shipment.
            </p>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('settings.delay-rules.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="low_max_hours">
                        Batas maksimal keterlambatan LOW (jam)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="low_max_hours"
                        id="low_max_hours"
                        value="{{ old('low_max_hours', $delayRule->low_max_hours) }}"
                        required
                    >

                    <small>
                        Keterlambatan di atas 0 sampai batas LOW akan dikategorikan LOW.
                    </small>
                </div>

                <div class="form-group">
                    <label for="medium_max_hours">
                        Batas maksimal keterlambatan MEDIUM (jam)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="medium_max_hours"
                        id="medium_max_hours"
                        value="{{ old('medium_max_hours', $delayRule->medium_max_hours) }}"
                        required
                    >

                    <small>
                        Keterlambatan di atas batas LOW sampai batas MEDIUM
                        akan dikategorikan MEDIUM.
                    </small>
                </div>

                <div class="rule-info">
                    <h3>Kategori Keterlambatan</h3>
                    <p>LOW: keterlambatan sampai batas LOW.</p>
                    <p>MEDIUM: keterlambatan di atas LOW sampai batas MEDIUM.</p>
                    <p>HIGH: keterlambatan di atas batas MEDIUM.</p>
                </div>

                <div class="actions">
                    <button type="submit" class="save-button">
                        Simpan Pengaturan
                    </button>

                    <a href="{{ route('dashboard') }}" class="back-link">
                        Kembali ke Dashboard
                    </a>
                </div>
            </form>
        </section>

    </main>

</body>
</html>
