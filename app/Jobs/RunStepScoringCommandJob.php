<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\Progression;
use Carbon\Carbon;
use App\Events\JobCompleted;
use App\Models\Process;
use App\Models\RunJob;
use App\Models\User;
use App\Notifications\ProcessFinishedNotification;
use Illuminate\Support\Facades\Artisan;

class RunStepScoringCommandJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $stepId;

    /** Utilisateur qui a lancé l'étape (reçoit la notification de fin). */
    protected $userId;

    public $timeout = 14400;

    public $maxExceptions = 10;

    protected $commands = [
        1 => "clean:calendar",
        2 => "vehicule:save",
        3 => "update:calendar-date",
        4 => "get:event",
        5 => "get:movement",
        6 => "check:overspeed",
        7 => "driver:cumul",
        8 => "repos:journey",
        9 => "repos:hebdo",
        10 => "clean:repos-journey",
        11 => "generate:score-drive",
        12 => "scoring:generate",
        13 => "check:most-infraction"
    ];

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($stepId, $userId = null)
    {
        $this->stepId = (int)$stepId;
        $this->userId = $userId ? (int)$userId : null;
    }

    /**
     * Prévient le front que l'étape est terminée :
     *  - événement temps réel JobCompleted (si BROADCAST_DRIVER=pusher) ;
     *  - notification "cloche" en base pour l'utilisateur qui a lancé l'étape.
     * Le front interroge aussi route('process.status'), donc l'information arrive même sans Pusher.
     */
    protected function notifyFinished(string $status)
    {
        $process = Process::find($this->stepId);
        if (!$process) {
            return;
        }

        try {
            broadcast(new JobCompleted($process, $status));
        } catch (\Throwable $e) {
            Log::warning("Diffusion JobCompleted impossible (étape {$this->stepId}) : " . $e->getMessage());
        }

        if ($this->userId && ($user = User::find($this->userId))) {
            $user->notify(new ProcessFinishedNotification($process, $status));
        }
    }


    // use Carbon, Log, Artisan, etc. (comme dans ton code)
   public function handle()
    {
        $currentMonth = Carbon::now()->format('Y-m');
        $runJob = RunJob::firstOrCreate([], ['is_running' => false]);

        // Empêcher les jobs simultanés
        if ($runJob->is_running) {
            // Normalement évité : les routes process.run / process.restart refusent de lancer
            // une étape quand un job tourne déjà.
            Log::warning("Job déjà en cours, annulation étape {$this->stepId}.");
            return;
        }

        // Charger ou créer la progression
        $progression = Progression::firstOrCreate(
            ['step_id' => $this->stepId, 'month' => $currentMonth],
            [
                'status' => 'pending',
                'retries' => 0
            ]
        );

        try {
            // Lock job
            $runJob->update(['is_running' => true]);

            // Passer en progress
            $progression->update([
                'status' => 'in_progress',
            ]);

            if (!array_key_exists($this->stepId, $this->commands)) {
                throw new \Exception("Aucune commande définie pour l'étape {$this->stepId}");
            }

            $command = $this->commands[$this->stepId];

            $progression->appendLog("Lancement commande {$command}…");

        
            Artisan::call($command);

            $output = Artisan::output();
            $progression->appendLog("Commande {$command} terminée. output_len=" . strlen($output));

            
            $progression->update(['status' => 'completed']);
        } catch (\Exception $e) {

            // Marquer erreur (la notification est envoyée une seule fois, dans le finally)
            $progression->update(['status' => 'error']);
            $progression->appendLog("Erreur durant l'étape {$this->stepId}: " . $e->getMessage());

            Log::error("Erreur étape {$this->stepId}: " . $e->getMessage());

            throw $e;

        } finally {
            // Libérer le verrou
            $runJob->update(['is_running' => false]);
            Log::info("Job libéré : run_jobs.is_running = false.");

            // Informer le front : étape terminée (completed) ou en erreur (error)
            $this->notifyFinished(optional($progression->fresh())->status ?? 'error');
        }
    }

    public function failed(\Throwable $exception)
    {
        $currentMonth = Carbon::now()->format('Y-m');

        Progression::where('step_id', $this->stepId)
            ->where('month', $currentMonth)
            ->update(['status' => 'error']);

        $process = Process::findOrFail($this->stepId);
        broadcast(new JobCompleted($process, 'error'));

        Log::error("Job {$this->stepId} failed: " . $exception->getMessage());
    }



}
