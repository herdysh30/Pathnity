<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\DashOrgController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\ProfileItemController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VacanciesController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/vacancies', [SearchController::class, 'index'])->name('search.vacancies');
Route::get('/search/vacancies/{id}', [SearchController::class, 'vacancyDetails'])->name('search.vacancyDetails');

Route::get('/blogs', [BlogController::class, 'indexMainPage'])->name('blogs.indexMainPage');
Route::get('/blog/{blog}', [BlogController::class, 'showDetails'])->name('blog.show');
Route::view('/about', 'about.about')->name('about');
Route::view('/term-condition', 'term.term-condition')->name('terms');
Route::get('/profile/{id}', [UserController::class, 'ProfileUser'])->name('profile.show');

// Location API & Autocomplete
Route::prefix('/api/locations')->group(function () {
    Route::get('/provinces', [LocationController::class, 'getProvinces'])->name('locations.provinces');
    Route::get('/cities', [LocationController::class, 'getCities'])->name('locations.cities');
    Route::get('/districts', [LocationController::class, 'getDistricts'])->name('locations.districts');
    Route::get('/name', [LocationController::class, 'getLocationName'])->name('locations.name');
    Route::get('/search', [LocationController::class, 'search'])->name('locations.search');
});

// Guest routes (both guards)
Route::middleware(['guest:web', 'guest:organizer'])->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');

    Route::view('/register', 'register.register')->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::view('/register-organizer', 'register.register-organizer')->name('register.organizer');
    Route::post('/register-organizer', [RegisterController::class, 'storeOrganizer'])->name('register.organizer.store');

    Route::get('/redirect/{provider}', [SocialiteController::class, 'redirect'])->name('redirect');
    Route::get('/{provider}/callback', [SocialiteController::class, 'callback'])
        ->whereIn('provider', ['google', 'facebook'])
        ->name('callback');
});

// Shared Authenticated routes (web or organizer)
Route::middleware('auth:web,organizer')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('/notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('readAll');
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    });
});

// Regular User routes (web guard)
Route::middleware('auth:web')->group(function () {
    Route::get('/register-complete', [UserController::class, 'showForm'])->name('user.showForm');
    Route::put('/register-complete', [UserController::class, 'update'])->name('register.complete');

    Route::post('/vacancies/{vacancy}/apply', [VacanciesController::class, 'apply'])->name('vacancies.apply');

    Route::get('/careers', [CareerController::class, 'index'])->name('career.index');
    Route::get('/career/{application}', [CareerController::class, 'show'])->name('career.detail');

    Route::prefix('/profile/items')->name('profile.')->group(function () {
        Route::post('/header', [ProfileItemController::class, 'updateHeader'])->name('header.update');
        Route::post('/experiences', [ProfileItemController::class, 'storeExperience'])->name('experiences.store');
        Route::put('/experiences/{experience}', [ProfileItemController::class, 'updateExperience'])->name('experiences.update');
        Route::delete('/experiences/{experience}', [ProfileItemController::class, 'destroyExperience'])->name('experiences.destroy');

        Route::post('/educations', [ProfileItemController::class, 'storeEducation'])->name('educations.store');
        Route::put('/educations/{education}', [ProfileItemController::class, 'updateEducation'])->name('educations.update');
        Route::delete('/educations/{education}', [ProfileItemController::class, 'destroyEducation'])->name('educations.destroy');

        Route::post('/skills', [ProfileItemController::class, 'storeSkill'])->name('skills.store');
        Route::delete('/skills/{skill}', [ProfileItemController::class, 'destroySkill'])->name('skills.destroy');
    });

    Route::view('/setting', 'settings.setting')->name('user.setting');
    Route::view('/edit-setting', 'settings.edit-setting')->name('user.editSetting');
    Route::put('/edit-setting', [UserController::class, 'updateProfile'])->name('user.updateProfile');
    Route::view('/change-password', 'settings.change-password')->name('user.changePasswordForm');
    Route::put('/change-password', [UserController::class, 'changePassword'])->name('user.changePassword');
});

// Organizer routes (organizer guard)
Route::middleware('auth:organizer')->group(function () {
    Route::get('/dashorg', [DashOrgController::class, 'index'])->name('dashorg.index');
    Route::get('/dashorg/workers', [DashOrgController::class, 'workers'])->name('dashorg.workers');
    Route::get('/dashorg/active-vacancies', [DashOrgController::class, 'activeVacancies'])->name('dashorg.activeVacancies');
    Route::get('/dashorg/waiting', [DashOrgController::class, 'waitingApplicants'])->name('dashorg.waiting');
    Route::put('/dashorg/workers/{application}/fire', [DashOrgController::class, 'fireWorker'])->name('dashorg.fireWorker');

    Route::get('/create-vacancy', [VacanciesController::class, 'create'])->name('vacancies.create');
    Route::post('/vacancies', [VacanciesController::class, 'store'])->name('vacancies.store');
    Route::get('/vacancies/{vacancy}/edit', [VacanciesController::class, 'edit'])->name('vacancies.edit');
    Route::put('/vacancies/{vacancy}', [VacanciesController::class, 'update'])->name('vacancies.update');
    Route::delete('/vacancies/{vacancy}', [VacanciesController::class, 'destroy'])->name('vacancies.destroy');
    Route::post('/vacancies/{vacancy}/toggle-status', [VacanciesController::class, 'toggleStatus'])->name('vacancies.toggleStatus');

    Route::get('/dashorg/see-applicants/{vacancy}', [DashOrgController::class, 'seeApplicants'])->name('dashorg.seeApplicants');
    Route::get('/applicants/profile/{id}', [ApplicantController::class, 'showProfile'])->name('applicants.profile');
    Route::put('/applicant/{application}/status/{status}', [ApplicantController::class, 'updateStatus'])->name('applicant.updateStatus');
    Route::post('/applicants/{application}/interview', [ApplicantController::class, 'setInterview'])->name('applicants.interview');
    Route::post('/applicants/{application}/accept', [ApplicantController::class, 'setAccept'])->name('applicants.accept');

    Route::view('/settingOrg', 'settings.settingOrg')->name('organizer.setting');
    Route::view('/edit-organizer', 'settings.edit-organizer')->name('organizer.editForm');
    Route::put('/edit-organizer', [OrganizerController::class, 'updateOrganizer'])->name('organizer.profile.update');
    Route::view('/change-password-org', 'settings.change-password-org')->name('organizer.changePasswordForm');
    Route::put('/change-password-org', [OrganizerController::class, 'changePassword'])->name('organizer.changePassword');
});

// Admin routes
Route::middleware('admin')->prefix('/dashboard')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users CRUD
    Route::get('/users', [AdminController::class, 'index'])->name('admin.user.dashboard');
    Route::get('/users/search', [AdminController::class, 'search'])->name('users.search');
    Route::get('/create-user', [AdminController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminController::class, 'store'])->name('users.store');
    Route::get('/users/{id}', [AdminController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('users.destroy');

    // Organizers CRUD + PDF
    Route::get('/organizer', [AdminController::class, 'indexOrg'])->name('dashboard.organizer.organizer');
    Route::get('/organizer/search', [AdminController::class, 'searchOrganizer'])->name('organizer.search');
    Route::get('/organizer/create', [AdminController::class, 'createOrganizer'])->name('organizer.create');
    Route::post('/organizer', [AdminController::class, 'storeOrganizer'])->name('organizer.store');
    Route::get('/organizer/{id}', [AdminController::class, 'showOrganizer'])->name('organizer.show');
    Route::get('/organizer/{id}/edit', [AdminController::class, 'editOrganizer'])->name('organizer.edit');
    Route::put('/organizer/{id}', [AdminController::class, 'updateOrganizer'])->name('organizer.update');
    Route::delete('/organizer/{id}', [AdminController::class, 'destroyOrganizer'])->name('organizer.destroy');
    Route::get('/pdf-report', [OrganizerController::class, 'generatePdfReport'])->name('organizer.pdf-report');

    // Vacancies CRUD
    Route::get('/vacancies', [AdminController::class, 'showVacancies'])->name('dashboard.vacancies');
    Route::get('/detail-vacancy/{id}', [AdminController::class, 'detailVacancy'])->name('dashboard.detail-vacancy');
    Route::get('/vacancies/{id}/edit', [AdminController::class, 'editVacancy'])->name('admin.vacancies.edit');
    Route::put('/vacancies/{id}', [AdminController::class, 'updateVacancy'])->name('admin.vacancies.update');
    Route::post('/vacancies/{id}/toggle-status', [AdminController::class, 'toggleVacancyStatus'])->name('admin.vacancies.toggleStatus');
    Route::delete('/vacancies/{id}', [AdminController::class, 'destroyVacancies'])->name('admin.vacancies.destroy');

    // Categories & Types CRUD
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/types', [TypeController::class, 'index'])->name('admin.types.index');
    Route::post('/types', [TypeController::class, 'store'])->name('admin.types.store');
    Route::put('/types/{type}', [TypeController::class, 'update'])->name('admin.types.update');
    Route::delete('/types/{type}', [TypeController::class, 'destroy'])->name('admin.types.destroy');

    // Blogs CRUD
    Route::get('/Blog/checkSlug', [BlogController::class, 'checkSlug'])->name('blogs.checkSlug');
    Route::get('/create-blog', [BlogController::class, 'create'])->name('dashboard.blog.create');
    Route::post('/create-blog', [BlogController::class, 'store'])->name('create.store');
    Route::get('/detail-blog/{blog}', [BlogController::class, 'show'])->name('blogs.detail');
    Route::resource('/blogs', BlogController::class);
});
