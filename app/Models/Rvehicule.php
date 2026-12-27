<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
// ============================================================
// Vehicule de rotation (Rvehicle)
// ============================================================

class Rvehicule extends Model
{
    protected $table = 'r_vehicules';
    protected $fillable = ['imei', 'name', 'plate_number', 'model'];
 
    public function rotations(): HasMany { return $this->hasMany(Rotation::class); }
 
    public function circuits(): BelongsToMany
    {
        return $this->belongsToMany(Circuit::class, 'circuit_vehicles')
                    ->withPivot('assigned_from', 'assigned_until')
                    ->withTimestamps();
    }

    /**
     * Retourne la matricule : toujours l'avant-dernier segment séparé par ' - '
     * "0106TBP - MAC EXPRESS"  → "0106TBP"
     * "T10 - 2141MF - HRF"     → "2141MF"
     */
    public function getMatriculeAttribute(): string
    {
        $parts = array_map('trim', explode(' - ', $this->name));

        if (count($parts) >= 2) {
            return $parts[count($parts) - 2];
        }

        return trim($this->name);
    }

    /**
     * Retourne le transporteur : toujours le dernier segment
     * "0106TBP - MAC EXPRESS"  → "MAC EXPRESS"
     * "T10 - 2141MF - HRF"     → "HRF"
     */
    public function getTransporteurAttribute(): string
    {
        $parts = array_map('trim', explode(' - ', $this->name));

        if (count($parts) >= 2) {
            return $parts[count($parts) - 1];
        }

        return '';
    }
}