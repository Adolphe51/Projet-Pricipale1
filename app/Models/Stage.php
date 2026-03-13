<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Stage extends Model {
    protected $fillable = ['reference','titre','description','etudiant_id','entreprise_id','tuteur_academique_id','tuteur_professionnel_id','date_debut','date_fin','type','statut','convention_path','rapport_path','objectifs','evaluation','note','commentaires','valide_par','valide_at'];
    protected $casts    = ['date_debut'=>'date','date_fin'=>'date','valide_at'=>'datetime'];
    public function etudiant()            { return $this->belongsTo(Etudiant::class); }
    public function entreprise()          { return $this->belongsTo(Entreprise::class); }
    public function tuteurAcademique()    { return $this->belongsTo(Tuteur::class,'tuteur_academique_id'); }
    public function tuteurProfessionnel() { return $this->belongsTo(Tuteur::class,'tuteur_professionnel_id'); }
    public function validateur()          { return $this->belongsTo(User::class,'valide_par'); }
    public function getStatutColorAttribute() {
        return match($this->statut){'valide'=>'success','en_cours'=>'info','termine'=>'cyan','annule'=>'danger',default=>'warning'};
    }
    public function getDureeAttribute() {
        return $this->date_debut&&$this->date_fin ? $this->date_debut->diffInDays($this->date_fin) : 0;
    }
}
