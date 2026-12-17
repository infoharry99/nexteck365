<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CpanelSetupController;
use App\Http\Controllers\Business\BlogController;
use App\Http\Controllers\Business\SocialPostController;
use App\Http\Controllers\Business\CampaignController;
use App\Http\Controllers\Business\ContactController;
use App\Http\Controllers\Business\ContactImportController;
use App\Http\Controllers\Business\DashboardController as BusinessDashboardController;
use App\Http\Controllers\Business\EmailAccountController;
use App\Http\Controllers\Business\InboxController;
use App\Http\Controllers\Business\InterestedLeadsController;
use App\Http\Controllers\Business\LeadScoringController;
use App\Http\Controllers\Business\ProfileController;
use App\Http\Controllers\Business\ReportController;
use App\Http\Controllers\Business\TaskController;
use App\Http\Controllers\Business\TelecallerController;
use App\Http\Controllers\Telecaller\DashboardController as TelecallerDashboardController;
use App\Http\Controllers\SuperAdmin\BusinessController;
use App\Http\Controllers\SuperAdmin\CampaignMonitorController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SettingsController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isSuperAdmin()
            ? redirect()->route('superadmin.dashboard')
            : redirect()->route('business.dashboard');
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// cPanel & Web-Based Artisan Setup & Migration Routes
Route::prefix('cpanel-setup')->name('cpanel.')->group(function () {
    Route::get('/', [CpanelSetupController::class, 'index'])->name('index');
    Route::post('/migrate', [CpanelSetupController::class, 'migrate'])->name('migrate');
    Route::post('/seed', [CpanelSetupController::class, 'seed'])->name('seed');
    Route::post('/migrate-seed', [CpanelSetupController::class, 'migrateAndSeed'])->name('migrate_seed');
    Route::post('/storage-link', [CpanelSetupController::class, 'storageLink'])->name('storage_link');
    Route::post('/key-generate', [CpanelSetupController::class, 'keyGenerate'])->name('key_generate');
    Route::post('/clear-cache', [CpanelSetupController::class, 'clearCache'])->name('clear_cache');
    Route::post('/optimize', [CpanelSetupController::class, 'optimize'])->name('optimize');

    // GET shortcuts for instant browser visits on cPanel without forms
    Route::get('/migrate', [CpanelSetupController::class, 'migrate']);
    Route::get('/seed', [CpanelSetupController::class, 'seed']);
    Route::get('/migrate-seed', [CpanelSetupController::class, 'migrateAndSeed']);
    Route::get('/storage-link', [CpanelSetupController::class, 'storageLink']);
    Route::get('/clear-cache', [CpanelSetupController::class, 'clearCache']);
    Route::get('/optimize', [CpanelSetupController::class, 'optimize']);
});

// Public Email Tracking & Opt-Out Routes
Route::prefix('tracking')->group(function () {
    Route::get('/pixel/{token}', [TrackingController::class, 'pixel'])->name('tracking.open');
    Route::get('/click/{token}', [TrackingController::class, 'click'])->name('tracking.click');
    Route::get('/unsubscribe/{token}', [TrackingController::class, 'unsubscribe'])->name('tracking.unsubscribe');
});

// Super Admin Platform Routes
Route::middleware(['auth', 'super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

    // Business Management
    Route::resource('businesses', BusinessController::class);
    Route::patch('/businesses/{business}/status', [BusinessController::class, 'updateStatus'])->name('businesses.status');
    Route::post('/businesses/{business}/admins', [BusinessController::class, 'createAdmin'])->name('businesses.admins.create');

    // Campaign Monitoring
    Route::get('/campaigns', [CampaignMonitorController::class, 'index'])->name('campaigns.index');

    // Platform Settings & AI Config
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

// Business Admin Tenant Routes
Route::middleware(['auth', 'tenant'])->prefix('app')->name('business.')->group(function () {
    Route::get('/dashboard', [BusinessDashboardController::class, 'index'])->name('dashboard');

    // Business Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Blog Content Engine (Date-wise, Rich Text Editor, AI Generator & Website Posting)
    Route::resource('blogs', BlogController::class);
    Route::post('/blogs/generate-ai', [BlogController::class, 'generateAi'])->name('blogs.generate_ai');
    Route::patch('/blogs/{blog}/toggle-website', [BlogController::class, 'toggleWebsitePost'])->name('blogs.toggle_website');

    // Social Media Planner (Daily Date-wise, Multi-Platform Insta/FB/LinkedIn/TikTok, AI Generator & Mark Done)
    Route::resource('social-posts', SocialPostController::class);
    Route::post('/social-posts/generate-ai', [SocialPostController::class, 'generateAi'])->name('social-posts.generate_ai');
    Route::patch('/social-posts/{social_post}/toggle-platform/{platform}', [SocialPostController::class, 'togglePlatformDone'])->name('social-posts.toggle_platform');

    // Contact Management
    Route::resource('contacts', ContactController::class);
    Route::post('/contacts/{contact}/score', [ContactController::class, 'scoreNow'])->name('contacts.score');
    Route::post('/contacts/{contact}/notes', [ContactController::class, 'addNote'])->name('contacts.notes.store');
    Route::post('/contacts/{contact}/tasks', [ContactController::class, 'addTask'])->name('contacts.tasks.store');
    Route::post('/contacts/bulk-action', [ContactController::class, 'bulkAction'])->name('contacts.bulk');

    // Contact Import
    Route::get('/imports', [ContactImportController::class, 'index'])->name('imports.index');
    Route::get('/imports/create', [ContactImportController::class, 'create'])->name('imports.create');
    Route::post('/imports/preview', [ContactImportController::class, 'preview'])->name('imports.preview');
    Route::post('/imports/process', [ContactImportController::class, 'process'])->name('imports.process');

    // AI Lead Scoring
    Route::get('/scoring', [LeadScoringController::class, 'index'])->name('scoring.index');
    Route::post('/scoring/score-pending', [LeadScoringController::class, 'scorePending'])->name('scoring.pending');
    Route::get('/scoring/history/{contact}', [LeadScoringController::class, 'history'])->name('scoring.history');

    // Email Campaigns & Sequences
    Route::resource('campaigns', CampaignController::class);
    Route::get('/campaigns/{campaign}/sequence', [CampaignController::class, 'sequence'])->name('campaigns.sequence');
    Route::post('/campaigns/{campaign}/sequence', [CampaignController::class, 'updateSequence'])->name('campaigns.sequence.update');
    Route::post('/campaigns/{campaign}/generate-ai-email', [CampaignController::class, 'generateAiEmail'])->name('campaigns.generate_ai');
    Route::patch('/campaigns/{campaign}/status', [CampaignController::class, 'toggleStatus'])->name('campaigns.status');
    Route::post('/campaigns/{campaign}/test-email', [CampaignController::class, 'sendTestEmail'])->name('campaigns.test_email');

    // Email Sending Accounts
    Route::resource('accounts', EmailAccountController::class);

    // Reply Inbox & AI Classification
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
    Route::get('/inbox/{reply}', [InboxController::class, 'show'])->name('inbox.show');
    Route::post('/inbox/{reply}/reclassify', [InboxController::class, 'reclassify'])->name('inbox.reclassify');
    Route::post('/inbox/simulate', [InboxController::class, 'simulate'])->name('inbox.simulate');

    // Interested Leads
    Route::get('/interested-leads', [InterestedLeadsController::class, 'index'])->name('interested.index');
    Route::post('/interested-leads/{contact}/mark-customer', [InterestedLeadsController::class, 'markCustomer'])->name('interested.customer');

    // Analytics & Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Tasks & Follow-ups
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Telecaller Accounts, Daily Assignment & Call Tracking
    Route::get('/telecallers', [TelecallerController::class, 'index'])->name('telecallers.index');
    Route::post('/telecallers', [TelecallerController::class, 'store'])->name('telecallers.store');
    Route::patch('/telecallers/{telecaller}/toggle', [TelecallerController::class, 'toggleStatus'])->name('telecallers.toggle');
    Route::post('/telecallers/assign', [TelecallerController::class, 'assignContacts'])->name('telecallers.assign');
});

// Telecaller Panel Routes
Route::middleware(['auth', 'telecaller'])->prefix('telecaller')->name('telecaller.')->group(function () {
    Route::get('/dashboard', [TelecallerDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/assignments/{assignment}', [TelecallerDashboardController::class, 'updateCall'])->name('assignments.update');
});
