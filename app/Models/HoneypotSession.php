<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HoneypotSession extends Model {
    protected $fillable = ['session_token','ip_address','country','city','actions','duration_seconds','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean','actions'=>'array']; }
}
