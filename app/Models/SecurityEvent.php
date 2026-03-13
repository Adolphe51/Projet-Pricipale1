<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SecurityEvent extends Model {
    protected $fillable = ['type','action','source_ip','target','description','severity','metadata'];
    protected function casts(): array { return ['metadata'=>'array']; }
    public function getSeverityColorAttribute(): string { return match($this->severity) {'critical'=>'#ff0040','high'=>'#ff6b00','medium'=>'#ffd700','info'=>'#00d4ff',default=>'#00ff88'}; }
}
