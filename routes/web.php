<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RotationController;
use App\Http\Controllers\WebhookController;
use App\Jobs\RunStepScoringCommandJob;
use App\Models\Progression;
use App\Models\Process;
use App\Models\RunJob;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::post('/webhook-endpoint', [WebhookController::class, 'handle']);

Route::get('lang/{lang}', ['as' => 'lang.switch', 'uses' => 'App\Http\Controllers\LanguageController@switchLang']);
Auth::routes();

Route::get('/', function () {
    return redirect(route('dashboard'));
})->name('home');

Route::get('/checkOnline', function (App\Repositories\AttendanceRepository $attendanceRepo) {
    if (Auth::check()) { }
    return $attendanceRepo->CountUserOnline();
})->name('checkOnline');


Route::get('/get/data/api', 'App\Http\Controllers\RotationController@getDataFromApi')->name('get.data.api');

Route::get('/get-rotations/{vehicle}', 'App\Http\Controllers\RotationController@getRotationDurations')->name('rotations.by.vehicle');

Route::get('/show/map/{latitude}/{longitude}', 'App\Http\Controllers\EventController@showMap')->name('show.map');

Route::post('/process/{step}/run', function ($step) {
    $currentMonth = now()->format('Y-m');

    // Vérifier si l'étape existe
    $process = Process::findOrFail($step);

    // Une seule étape à la fois : sinon le job serait ignoré et l'étape resterait "en cours"
    if (RunJob::where('is_running', true)->exists()) {
        return response()->json([
            'message' => "Une autre étape est déjà en cours d'exécution. Attendez sa fin avant de lancer « {$process->name} ».",
            'process_name' => $process->name
        ], 409);
    }

    // Vérifier ou initialiser la progression
    $progression = Progression::firstOrCreate(
        [
            'step_id' => $step,
            'month' => $currentMonth,
        ],
        [
            'status' => "in_progress",
        ]
    );


    
    // Lancer le job en arrière-plan (l'utilisateur sera notifié à la fin)
    RunStepScoringCommandJob::dispatch($step, Auth::id());

    // Retourner une réponse immédiate
    return response()->json([
        'message' => "Le processus pour l'étape {$process->name} a démarré en arrière-plan.",
        'process_name' => $process->name
    ], 200);
})->name('process.run');

Route::post('/process/{step}/retry', function ($step) {
    $currentMonth = now()->format('Y-m');

    // Vérifier si l’étape existe
    $process = Process::findOrFail($step);

    // Récupérer la progression en erreur
    $progression = Progression::where('step_id', $step)
        ->where('month', $currentMonth)
        ->where('status', 'error')
        ->first();

    if (!$progression) {
        return response()->json([
            'message' => "Aucune progression en erreur trouvée pour l'étape {$process->name}.",
            'process_name' => $process->name
        ], 404);
    }

    if (RunJob::where('is_running', true)->exists()) {
        return response()->json([
            'message' => "Une autre étape est déjà en cours d'exécution. Attendez sa fin avant de reprendre « {$process->name} ».",
            'process_name' => $process->name
        ], 409);
    }

    // ---- RESET COMPLET de la progression en erreur ----
    $progression->update([
        'status' => 'in_progress',
        'current_substep' => 0,
        'resume_key' => null,
        'resume_value' => null,
        'retries' => 0,
        'log' => null
    ]);

    // ---- Relancer le job ----
    RunStepScoringCommandJob::dispatch($step, Auth::id());

    return response()->json([
        'message' => "Reprendre complet lancé pour l'étape {$process->name}.",
        'process_name' => $process->name
    ], 200);
})->name('process.restart');

/**
 * État des étapes du workflow de scoring pour le mois en cours.
 * Interrogé régulièrement par public/js/process-watcher.js pour savoir quand une étape
 * lancée en arrière-plan est terminée (fonctionne même sans Pusher).
 * ?steps=1,2 pour limiter aux étapes surveillées.
 */
Route::get('/process/status', function (Illuminate\Http\Request $request) {
    $currentMonth = now()->format('Y-m');

    $stepIds = collect(explode(',', (string) $request->query('steps')))
        ->map(fn ($id) => (int) $id)
        ->filter()
        ->values();

    $processes = Process::query()
        ->when($stepIds->isNotEmpty(), fn ($q) => $q->whereIn('id', $stepIds))
        ->orderBy('order')
        ->get(['id', 'name', 'order']);

    $progressions = Progression::where('month', $currentMonth)
        ->whereIn('step_id', $processes->pluck('id'))
        ->get()
        ->keyBy('step_id');

    return response()->json([
        'running' => RunJob::where('is_running', true)->exists(),
        'steps'   => $processes->map(function ($process) use ($progressions) {
            $progression = $progressions->get($process->id);

            return [
                'id'         => $process->id,
                'name'       => $process->name,
                'order'      => $process->order,
                'status'     => $progression->status ?? 'pending',
                'updated_at' => optional(optional($progression)->updated_at)->toIso8601String(),
            ];
        })->values(),
    ]);
})->middleware('auth')->name('process.status');




Route::post('/notifications/read-all', function (Request $request) {
    Auth::user()->unreadNotifications->markAsRead();
    return response()->json(['success' => true]);
})->name('notifications.markAllAsRead');

Route::get('/notifications/fetch', function () {
    return response()->json([
        'count' => Auth::user()->unreadNotifications->count(),
        'notifications' => Auth::user()->unreadNotifications->map(function ($notification) {
            return [
                'message' => $notification->data['message'],
                'url' => $notification->data['url'],
            ];
        }),
    ]);
})->name('notifications.fetch');


Route::post('/notifications/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.markAsRead');
