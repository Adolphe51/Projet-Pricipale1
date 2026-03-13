<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Attack extends Model
{
    protected $fillable = [
        'ip_address','type','severity','url','method','payload','headers',
        'user_agent','country','city','latitude','longitude','isp',
        'honeypot_triggered','is_blocked','status','defense_action'
    ];

    protected $casts = [
        'honeypot_triggered' => 'boolean',
        'is_blocked'         => 'boolean',
        'latitude'           => 'float',
        'longitude'          => 'float',
    ];

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'sql_injection'     => '🗄️',
            'xss'               => '⚡',
            'brute_force'       => '🔨',
            'ddos'              => '💥',
            'ransomware'        => '🔒',
            'port_scan'         => '🔍',
            'path_traversal'    => '📁',
            'command_injection' => '💻',
            'lfi_rfi'           => '📂',
            'honeypot_probe'    => '🍯',
            'phishing'          => '🎣',
            'mitm'              => '🕵️',
            default             => '⚠️',
        };
    }

    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'critical' => '#ff2d55',
            'high'     => '#ff9500',
            'medium'   => '#ffd60a',
            'low'      => '#00d4ff',
            default    => '#64748b',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'blocked'    => 'danger',
            'mitigated'  => 'success',
            'redirected' => 'info',
            default      => 'warning',
        };
    }
}
