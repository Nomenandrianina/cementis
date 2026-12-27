<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\Infraction;
use App\Models\ImportExcel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\CalendarService;
use App\Helpers\Utils;
use App\Models\Vehicule;

class ReposJournalierService
{
    /**
     * Antonio
     * Vérification si il y a un TEMPS DE REPOS JOURNALIER et point selon la durée éffectué.
     *
     */
    // public static function checkForInfractionReposJournalier($movement)
    // {
    //     try {
    //         // Vérification des données nécessaires
    //         if (!isset($movement['duration'], $movement['start_hour'], $movement['imei'], $movement['rfid'])) {
    //             throw new Exception("Données manquantes dans le mouvement.");
    //         }

    //         $utils = new Utils();
    //         $continueService = new ConduiteContinueService();
    //         $truckService = new TruckService();

    //         // Conditions de repos en secondes
    //         $conditions = [
    //             'day' => 8 * 3600, // 8 heures (jour)
    //             'night' => 10 * 3600, // 10 heures (nuit)
    //         ];

    //         $result = [];
    //         $immatricule = $truckService->getTruckPlateNumberByImei($movement['imei']);
    //         // Convertir la durée du STOP en secondes
    //         $stopDuration = $utils->convertTimeToSeconds($movement['duration']);

    //         // Vérifier si l'heure de début du STOP est dans la plage nuit
    //         $isNightTime = $utils->isBetweenNightPeriod($movement['start_hour']);

    //         // Déterminer la condition à appliquer (nuit ou jour)
    //         $condition = $isNightTime ? $conditions['night'] : $conditions['day'];

    //         // Vérifier si la durée du STOP est inférieure à la condition requise
    //         if ($stopDuration < $condition) {
    //             $event = "Temps de repos minimum après une journée de travail";

    //             $result  = [
    //                 'imei' => $movement['imei'],
    //                 'rfid' => $movement['rfid'],
    //                 'event' => $event,
    //                 'vehicule' => $immatricule,
    //                 'distance' => 0,
    //                 'distance_calendar' => 0,
    //                 'odometer' => 0,
    //                 'duree_infraction' => $stopDuration,
    //                 'duree_initial' => $condition,
    //                 'date_debut' => $movement['start_date'],
    //                 'date_fin' => $movement['end_date'],
    //                 'heure_debut' => $movement['start_hour'],
    //                 'heure_fin' => $movement['end_hour'],
    //                 'point' => ($condition - $stopDuration) / 600, // Points calculés
    //                 'insuffisance' => ($condition - $stopDuration) // Différence en secondes
    //             ];
    //         }

    //         return $result;

    //     } catch (Exception $e) {
    //         // Enregistre l'erreur dans les logs
    //         Log::error("Erreur dans checkForInfractionReposJournalier: " . $e->getMessage());
    //     }
    // }

    /**
     * Antonio
     * Vérification si il y a un TEMPS DE REPOS JOURNALIER et point égale 1 à chaque infraction.
     *
     */
    public static function checkForInfractionReposJournalier($movement)
    {
        try {
            // Vérification des données nécessaires
            if(isset($movement)){
                $utils = new Utils();
                $continueService = new ConduiteContinueService();
                $truckService = new TruckService();
                $penaliteService = new PenaliteService();
                $start_date_time = new \DateTime($movement['start']);
                $end_date_time = new \DateTime($movement['end']);
                $infraction_start_date = new \DateTime($movement['moov_start_date']);
                $infraction_end_date = new \DateTime($movement['moov_end_date']);
    
                // $condition = (8 * 3600); // 8 heures (jour) en secondes
                $condition = (6 * 3600); // 6 heures (jour) en secondes
                $tolérance = 10 * 60;     
                $seuil_minimum = $condition - $tolérance;
    
                $result = [];
                // $immatricule = $truckService->getTruckPlateNumberByImei($movement['imei']);
                // Convertir la durée du STOP en secondes
                $stopDuration = $utils->convertTimeToSeconds($movement['max_stop_duration']);
    
                // Vérifier si la durée du STOP est inférieure à la condition requise
                if ($stopDuration < $seuil_minimum) {
                    $event = "Temps de repos minimum après une journée de travail";
                    $point = $penaliteService->getPointPenaliteByEventType($event);
                    
                    $result  = [
                        'imei' => $movement['imei'],
                        'rfid' => $movement['rfid'],
                        'event' => $event,
                        'vehicule' => $movement['camion'],
                        'distance' => 0,
                        'distance_calendar' => 0,
                        'odometer' => 0,
                        'duree_infraction' => $stopDuration,
                        'duree_initial' => $condition,
                        'date_debut' => $infraction_start_date->format('Y-m-d'),
                        'date_fin' => $infraction_end_date->format('Y-m-d'),
                        'heure_debut' => $infraction_start_date->format('H:i:s'),
                        'heure_fin' => $infraction_end_date->format('H:i:s'),
                        'week_date_start' => $start_date_time->format('Y-m-d'),
                        'week_date_end' => $end_date_time->format('Y-m-d'),
                        'week_time_start' => $start_date_time->format('H:i:s'),
                        'week_time_end' => $end_date_time->format('H:i:s'),
                        'point' => $point, // Points calculés
                        'insuffisance' => ($condition - $stopDuration) // Différence en secondes
                    ];
                }
                return $result;
            }else {
                return null;
            }


        } catch (Exception $e) {
            // Enregistre l'erreur dans les logs
            Log::error("Erreur dans checkForInfractionReposJournalier: " . $e->getMessage());
        }
    }


    /**
     * Antonio
     * Vérification des infractions de conduite continue cumul par rapport à la  période du calendrier.
     *
     */
    public static function checkTempsReposMinInJourneyTravail($console, $start_date, $end_date){
        try{
            $mouvementService = new MovementService();
            $repos_journalier_service = new ReposJournalierService();
            $calendarService = new CalendarService();
            $all_trucks = Vehicule::all();

            $data_infraction = [];

            // $all_journey = $calendarService->getAllJourneyDuringCalendar($console);
            foreach($all_trucks as $truck){
                $imei = $truck->imei;
                // $imei = "865135060358353";
                
                $all_journey = $calendarService->getAllWorkJouneys($imei ,$start_date, $end_date);
                // dd($all_journey);
                if(is_array($all_journey)){
                    $journeyCount = count($all_journey);
                    $console->withProgressBar($journeyCount, function($progressBar) use ($all_journey, $mouvementService, $repos_journalier_service, &$data_infraction, $imei) {
                        foreach($all_journey as $journey){    
                            // $max_stop_movement = $mouvementService->getMaxStopInJourney($imei, $journey['start'], $journey['end']);
                            // $max_stop_movement = $journey['max_stop_duration'];
                            $infraction = $repos_journalier_service->checkForInfractionReposJournalier($journey);
                            if (!empty($infraction)) {
                                $data_infraction[] = $infraction;
                            }

                            // Mettre à jour la barre de progression
                            $progressBar->advance();
                        }
                    });
                }else{
                    // Si $all_journey n'est pas un tableau, afficher une erreur
                    $console->error("Erreur: " . print_r($all_journey, true));
                    // continue;
                }
            }
            if (!empty($data_infraction)) {
                try {
                    DB::beginTransaction(); // Démarre la transaction

                    foreach ($data_infraction as $infraction) {
                        // Rechercher une entrée existante avec les mêmes colonnes uniques
                        $existingInfraction = DB::table('infraction')
                            ->where('imei', $infraction['imei'])
                            ->where('rfid', $infraction['rfid'])
                            ->where('event', $infraction['event'])
                            ->where('date_debut', $infraction['date_debut'])
                            ->where('date_fin', $infraction['date_fin'])
                            ->where('heure_debut', $infraction['heure_debut'])
                            ->where('heure_fin', $infraction['heure_fin'])
                            ->first();

                        // Si une entrée existe
                        if (!$existingInfraction) {
                            DB::table('infraction')->insert($infraction);
                        }
                    }

                    DB::commit(); // Valide la transaction
                    $console->info(count($data_infraction) . ' infractions traitées avec succès.');
                } catch (Exception $e) {
                    DB::rollBack(); // Annule la transaction en cas d'erreur
                    $console->error('L\'insertion des infractions a échoué : ' . $e->getMessage());
                    Log::error('Erreur d\'insertion dans infraction: ' . $e->getMessage());
                }
            } 
        } catch (Exception $e) {
            // Gestion des erreurs
            Log::error('Erreur lors de la vérification du temps du conduite continue qui cumul: ' . $e->getMessage());
        }
    }

}