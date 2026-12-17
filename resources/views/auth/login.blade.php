@extends('layouts.auth', ['title' => 'Sign In'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-gradient rounded-4 p-3 shadow-lg mb-3">
                <i class="bi bi-robot fs-1 text-white"></i>
            </div>
            <h3 class="fw-bold text-white mb-1">Rova CRM</h3>
            <p class="text-secondary small">AI-Powered Multi-Business Lead Generation & Email Automation</p>
        </div>

        <div class="auth-card p-4 p-md-5">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small text-secondary fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary border-opacity-25 text-secondary">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" id="emailInput" name="email" class="form-control" placeholder="name@company.com" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small text-secondary fw-semibold mb-0">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary border-opacity-25 text-secondary">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="passwordInput" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                    <label class="form-check-label text-secondary small" for="rememberMe">Remember my session</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to Dashboard
                </button>
            </form>

            <div class="border-top border-secondary border-opacity-25 pt-3 mt-4">
                <p class="text-secondary small mb-2 fw-semibold">Demo Quick Login Credentials:</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-light btn-sm text-start" onclick="fillCreds('admin@nexteck365.com', 'password123')">
                        <span class="badge bg-danger me-2">Super Admin</span> admin@nexteck365.com
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm text-start" onclick="fillCreds('admin@cloudsphere.io', 'password123')">
                        <span class="badge bg-primary me-2">Biz Admin (CloudSphere)</span> admin@cloudsphere.io
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm text-start" onclick="fillCreds('viewer@cloudsphere.io', 'password123')">
                        <span class="badge bg-info text-dark me-2">Read-Only Viewer</span> viewer@cloudsphere.io
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm text-start" onclick="fillCreds('telecaller@cloudsphere.io', 'password123')">
                        <span class="badge bg-warning text-dark me-2">Telecaller</span> telecaller@cloudsphere.io
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm text-start" onclick="fillCreds('admin@apexgrowth.com', 'password123')">
                        <span class="badge bg-success me-2">Biz Admin (Apex Growth)</span> admin@apexgrowth.com
                    </button>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <span class="text-secondary small">&copy; {{ date('Y') }} Rova AI Lead Intelligence Platform</span>
        </div>
    </div>
</div>

<script>
function fillCreds(email, pass) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = pass;
}
</script>
@endsection
