<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Etudiant extends Model {
    protected $fillable = ['user_id','matricule','nom','prenom','email','telephone','filiere','niveau','universite','photo','date_naissance','adresse','is_active'];
    protected $casts    = ['is_active'=>'boolean','date_naissance'=>'date'];
    public function user()   { return $this->belongsTo(User::class); }
    public function stages() { return $this->hasMany(Stage::class); }
    public function getFullNameAttribute() { return $this->prenom.' '.$this->nom; }
}
