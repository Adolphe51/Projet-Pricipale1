<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BlockedIp extends Model {
    protected $fillable = ['ip_address','reason','attack_count','is_permanent','blocked_until'];
    protected function casts(): array { return ['is_permanent'=>'boolean','blocked_until'=>'datetime']; }
}
