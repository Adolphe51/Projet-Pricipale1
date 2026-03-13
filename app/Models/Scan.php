<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Scan extends Model {
    protected $fillable = ['target','scan_type','status','progress','results','vulnerabilities_found','risk_score','duration_seconds','user_id'];
    protected function casts(): array { return ['results'=>'array']; }
    public function user() { return $this->belongsTo(User::class); }
    public function getRiskColorAttribute(): string { return match($this->risk_score) {'CRITIQUE'=>'#ff0040','ÉLEVÉ'=>'#ff6b00','MOYEN'=>'#ffd700','FAIBLE'=>'#00d4ff',default=>'#00ff88'}; }
}
