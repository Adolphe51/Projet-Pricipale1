<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tuteur extends Model {
    protected $fillable = ['nom','prenom','email','telephone','grade','specialite','type','entreprise_id'];
    public function entreprise() { return $this->belongsTo(Entreprise::class); }
    public function getFullNameAttribute(): string { return $this->prenom.' '.$this->nom; }
}
