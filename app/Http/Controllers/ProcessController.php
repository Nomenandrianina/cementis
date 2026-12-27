<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Process;
use App\Models\Progression;
use App\Models\RunJob;
use App\Http\Controllers\AppBaseController;

class ProcessController extends AppBaseController
{
    /**
     * Display a process scoring.
     *
     *
     *
     * @return Response
     */
    public function index()
    {
        $currentMonth = now()->format('Y-m');

        $steps = Process::orderBy('order')->get();

        // Progression du mois de chaque étape, en une seule requête (au lieu d'une par étape)
        $progressions = Progression::where('month', $currentMonth)
            ->whereIn('step_id', $steps->pluck('id'))
            ->get()
            ->keyBy('step_id');

        $statusOf = fn ($step) => optional($progressions->get($step->id))->status ?? 'pending';

        $stats = [
            'total'       => $steps->count(),
            'completed'   => $steps->filter(fn ($s) => $statusOf($s) === 'completed')->count(),
            'in_progress' => $steps->filter(fn ($s) => $statusOf($s) === 'in_progress')->count(),
            'error'       => $steps->filter(fn ($s) => $statusOf($s) === 'error')->count(),
        ];
        $stats['remaining'] = $stats['total'] - $stats['completed'];
        $stats['percent']   = $stats['total'] > 0 ? (int) round($stats['completed'] * 100 / $stats['total']) : 0;

        // Première étape non terminée : c'est elle qu'il faut traiter maintenant
        $nextStep = $steps->first(fn ($s) => $statusOf($s) !== 'completed');

        $isRunning = RunJob::where('is_running', true)->exists();
        $monthLabel = ucfirst(now()->locale('fr')->isoFormat('MMMM YYYY'));

        return view('process.index', compact('steps', 'progressions', 'stats', 'nextStep', 'isRunning', 'monthLabel'));
    }

    /**
     * Show the form for creating a new Chauffeur.
     *
     * @return Response
     */
    public function create()
    {
        return view('process.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer',
        ]);

        Process::create($validated);
        return redirect()->back()->with('success', 'Étape créée avec succès');
    }
}
