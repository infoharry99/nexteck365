<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexteck365 - cPanel & Cloud Setup Wizard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .btn-navy {
            background-color: #0b2341;
            color: #fff;
            border: 1px solid #0b2341;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-navy:hover {
            background-color: #112e52;
            color: #fff;
        }
        .console-box {
            background-color: #0f172a;
            color: #38bdf8;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.85rem;
            padding: 1.25rem;
            border-radius: 8px;
            max-height: 380px;
            overflow-y: auto;
            white-space: pre-wrap;
        }
    </style>
</head>
<body class="py-4">
    <div class="container" style="max-width: 1050px;">
        <!-- Header -->
        <div class="card p-4 mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #0b2341 0%, #1e3a8a 100%); color: #fff;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-primary rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 56px; height: 56px;">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Nexteck365 &middot; cPanel Server Configuration</h3>
                        <p class="mb-0 text-white-50 small">Web-based Artisan execution, database migrations, seeders, and storage configuration.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-light fw-bold px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Go to CRM Login
                    </a>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Server Health & Diagnostics -->
        <div class="row g-3 mb-4">
            <!-- PHP Version -->
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 h-100 {{ $phpOk ? 'border-success' : 'border-danger' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold text-uppercase">PHP Version</span>
                            <h5 class="fw-bold mb-0 text-dark">{{ $phpVersion }}</h5>
                            <small class="{{ $phpOk ? 'text-success' : 'text-danger' }}">
                                <i class="bi {{ $phpOk ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i> {{ $phpOk ? 'Compatible (>= 8.2)' : 'Requires PHP 8.2+' }}
                            </small>
                        </div>
                        <i class="bi bi-filetype-php fs-2 text-primary opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Database Status -->
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 h-100 {{ $dbConnected ? 'border-success' : 'border-danger' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold text-uppercase">MySQL Database</span>
                            <h5 class="fw-bold mb-0 {{ $dbConnected ? 'text-success' : 'text-danger' }}">
                                {{ $dbConnected ? 'Connected' : 'Disconnected' }}
                            </h5>
                            <small class="text-muted">{{ $dbTablesCount }} Tables loaded</small>
                        </div>
                        <i class="bi bi-database fs-2 {{ $dbConnected ? 'text-success' : 'text-danger' }} opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Storage Link Status -->
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 h-100 {{ $storageLinked ? 'border-success' : 'border-warning' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold text-uppercase">Storage Link</span>
                            <h5 class="fw-bold mb-0 {{ $storageLinked ? 'text-success' : 'text-warning' }}">
                                {{ $storageLinked ? 'Linked' : 'Not Linked' }}
                            </h5>
                            <small class="text-muted">public/storage symlink</small>
                        </div>
                        <i class="bi bi-folder-symlink fs-2 text-info opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- App Key Status -->
            <div class="col-sm-6 col-md-3">
                <div class="card p-3 h-100 {{ $appKeySet ? 'border-success' : 'border-danger' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold text-uppercase">App Secret Key</span>
                            <h5 class="fw-bold mb-0 {{ $appKeySet ? 'text-success' : 'text-danger' }}">
                                {{ $appKeySet ? 'Configured' : 'Missing' }}
                            </h5>
                            <small class="text-muted">APP_KEY in .env</small>
                        </div>
                        <i class="bi bi-key fs-2 text-warning opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        @if(!$dbConnected)
            <div class="alert alert-warning shadow-sm border-0 mb-4 p-3">
                <div class="d-flex gap-2">
                    <i class="bi bi-exclamation-circle-fill text-warning fs-4"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Database Connection Error</h6>
                        <p class="small mb-1">Unable to connect to MySQL server. Please verify your <code>.env</code> file credentials (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).</p>
                        <code class="small text-danger">{{ $dbError }}</code>
                    </div>
                </div>
            </div>
        @endif

        <!-- One-Click Configuration Operations -->
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-sliders text-primary me-2"></i>One-Click Configuration Actions</h5>
            <div class="row g-3">
                <!-- 1. Migrate & Seed All in One -->
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 bg-light border">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-primary px-2 py-1">RECOMMENDED</span>
                        </div>
                        <h6 class="fw-bold mb-1">⚡ Migrate & Seed (One Click)</h6>
                        <p class="small text-muted mb-3">Executes all migrations, creates tables, and seeds initial Super Admin & demo businesses.</p>
                        <form method="POST" action="{{ route('cpanel.migrate_seed') }}" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-navy btn-sm w-100" onclick="showLoading()">
                                <i class="bi bi-play-circle-fill me-1"></i> Run Migrate & Seed
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 2. Run Migrations Only -->
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 bg-light border">
                        <h6 class="fw-bold mb-1"><i class="bi bi-table text-primary me-1"></i> Run Migrations</h6>
                        <p class="small text-muted mb-3">Runs <code>php artisan migrate --force</code> to create all schema tables without modifying data.</p>
                        <form method="POST" action="{{ route('cpanel.migrate') }}" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100" onclick="showLoading()">
                                <i class="bi bi-arrow-repeat me-1"></i> Run Migrations
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 3. Run Database Seeds Only -->
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 bg-light border">
                        <h6 class="fw-bold mb-1"><i class="bi bi-database-fill-add text-success me-1"></i> Run Database Seeds</h6>
                        <p class="small text-muted mb-3">Creates demo accounts, Super Admin credentials (<code>admin@nexteck365.com</code>), and businesses.</p>
                        <form method="POST" action="{{ route('cpanel.seed') }}" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-outline-success btn-sm w-100" onclick="showLoading()">
                                <i class="bi bi-check-circle me-1"></i> Run Seeds
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 4. Storage Link -->
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 bg-light border">
                        <h6 class="fw-bold mb-1"><i class="bi bi-folder-symlink-fill text-info me-1"></i> Link Storage</h6>
                        <p class="small text-muted mb-3">Runs <code>storage:link</code> so uploaded contact files, social artwork, and blog images are publicly accessible.</p>
                        <form method="POST" action="{{ route('cpanel.storage_link') }}" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-outline-info btn-sm w-100" onclick="showLoading()">
                                <i class="bi bi-link-45deg me-1"></i> Create Storage Link
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 5. Generate Key -->
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 bg-light border">
                        <h6 class="fw-bold mb-1"><i class="bi bi-key-fill text-warning me-1"></i> Generate App Key</h6>
                        <p class="small text-muted mb-3">Runs <code>php artisan key:generate</code> to set a 32-character AES-256 encryption key in your <code>.env</code> file.</p>
                        <form method="POST" action="{{ route('cpanel.key_generate') }}" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning btn-sm w-100 text-dark" onclick="showLoading()">
                                <i class="bi bi-shield-lock me-1"></i> Generate Key
                            </button>
                        </form>
                    </div>
                </div>

                <!-- 6. Clear Cache & Optimize -->
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 bg-light border">
                        <h6 class="fw-bold mb-1"><i class="bi bi-trash-fill text-danger me-1"></i> Clear & Optimize Cache</h6>
                        <p class="small text-muted mb-3">Clears stale configuration, routes, compiled views, and caches fresh assets for high speed.</p>
                        <div class="d-flex gap-2 mt-auto">
                            <form method="POST" action="{{ route('cpanel.clear_cache') }}" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm w-100" onclick="showLoading()">
                                    Clear Cache
                                </button>
                            </form>
                            <form method="POST" action="{{ route('cpanel.optimize') }}" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-dark btn-sm w-100" onclick="showLoading()">
                                    Optimize
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Terminal Output Window -->
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-terminal-fill me-2 text-primary"></i>Artisan Command Output</h6>
                <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="document.getElementById('consoleOutput').innerText='Console ready.'">
                    Clear Console
                </button>
            </div>
            <div class="console-box" id="consoleOutput">
@if(session('output'))
{{ session('output') }}
@else
Console ready. Click any action above to execute.
@endif
            </div>
        </div>

        <!-- cPanel Cron Setup Instructions -->
        <div class="card p-4 mb-4 bg-light">
            <h6 class="fw-bold mb-2"><i class="bi bi-clock-history text-primary me-2"></i>cPanel Cron Job Setup (For Email Automation & AI Lead Scoring)</h6>
            <p class="small text-secondary mb-2">In your cPanel dashboard, navigate to <strong>Cron Jobs</strong> &rarr; Add a new cron job running every minute (<code>* * * * *</code>):</p>
            <div class="p-2 bg-dark text-white rounded font-monospace small mb-3">
                * * * * * cd {{ base_path() }} && php artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1
            </div>
            <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1"></i> This automated scheduler processes sequence touchpoints, monitors incoming email replies, and executes background lead scoring jobs automatically.</p>
        </div>

        <!-- Default Credentials Reference -->
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-success me-2"></i>Default Credentials (Generated after Seeding)</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Account Role</th>
                            <th>Email Address</th>
                            <th>Password</th>
                            <th>Access Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge bg-danger">Super Admin</span></td>
                            <td><code>admin@nexteck365.com</code></td>
                            <td><code>password123</code></td>
                            <td>Complete platform control & all business tenants</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-primary">Business Admin #1</span></td>
                            <td><code>admin@cloudsphere.io</code></td>
                            <td><code>password123</code></td>
                            <td>CloudSphere Solutions tenant dashboard</td>
                        </tr>
                        <tr>
                            <td><span class="badge bg-info text-dark">Business Admin #2</span></td>
                            <td><code>admin@apexgrowth.com</code></td>
                            <td><code>password123</code></td>
                            <td>Apex B2B Growth Engine tenant dashboard</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function showLoading() {
            document.getElementById('consoleOutput').innerText = 'Executing Artisan command... Please wait...';
        }
    </script>
</body>
</html>
