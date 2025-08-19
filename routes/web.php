<?php

use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingMinuteController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\UserManagementController;

Route::get('/', function () { return redirect()->route('dashboard'); });

// Autenticação
Route::get('/login', [AuthenticatedSessionController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthenticatedSessionController::class, 'logout'])->name('logout');

// Alteração de senha (acessível quando login feito, mesmo se forçada)
Route::middleware(['auth'])->group(function () {
    Route::get('/alterar-senha', [AuthenticatedSessionController::class, 'showChangePassword'])->name('password.change');
    Route::post('/alterar-senha', [AuthenticatedSessionController::class, 'updatePassword'])->name('password.update');
});

// Rotas de autenticação (se necessário)
// Route::middleware(['auth'])->group(function () {

// Área autenticada e com senha já alterada
Route::middleware(['auth', 'password.changed'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        $totalMeetings = \App\Models\Meeting::count();
        $completedMeetings = \App\Models\Meeting::where('status', 'completed')->count();
        $totalMinutes = \App\Models\MeetingMinute::count();
        $approvedMinutes = \App\Models\MeetingMinute::where('status', 'approved')->count();
        
        $recentMeetings = \App\Models\Meeting::with('creator')
            ->orderBy('start_time', 'desc')
            ->limit(5)
            ->get();
        
        $recentMinutes = \App\Models\MeetingMinute::with(['meeting', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact('totalMeetings', 'completedMeetings', 'totalMinutes', 'approvedMinutes', 'recentMeetings', 'recentMinutes'));
    })->name('dashboard');

    // Rotas de Reuniões
    Route::resource('meetings', MeetingController::class);
    Route::post('meetings/{meeting}/generate-minutes', [MeetingController::class, 'generateMinutes'])->name('meetings.generate-minutes');
    Route::post('meetings/{meeting}/start', [MeetingController::class, 'start'])->name('meetings.start');
    Route::post('meetings/{meeting}/end', [MeetingController::class, 'end'])->name('meetings.end');

    // Rotas de Atas
    Route::resource('meeting-minutes', MeetingMinuteController::class);
    Route::post('meeting-minutes/{meetingMinute}/approve', [MeetingMinuteController::class, 'approve'])->middleware('approver')->name('meeting-minutes.approve');
    Route::post('meeting-minutes/{meetingMinute}/finalize', [MeetingMinuteController::class, 'finalize'])->name('meeting-minutes.finalize');
    Route::get('meeting-minutes/{meetingMinute}/generate-pdf', [MeetingMinuteController::class, 'generatePdf'])->name('meeting-minutes.generate-pdf');
    Route::get('meeting-minutes/{meetingMinute}/view-pdf', [MeetingMinuteController::class, 'viewPdf'])->name('meeting-minutes.view-pdf');

    // Rotas de Participantes
    Route::resource('participants', ParticipantController::class);

    // Gestão de Usuários (Superadmin)
    Route::middleware('superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserManagementController::class)->except(['show']);
    });
});

// });
