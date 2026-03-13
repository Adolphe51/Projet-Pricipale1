<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Entreprise extends Model {
    protected $fillable = ['nom','secteur','email','telephone','adresse','ville','pays','site_web','contact_nom','contact_poste','logo','is_partenaire'];
    protected $casts    = ['is_partenaire'=>'boolean'];
    public function stages()  { return $this->hasMany(Stage::class); }
    public function tuteurs() { return $this->hasMany(Tuteur::class); }
}
