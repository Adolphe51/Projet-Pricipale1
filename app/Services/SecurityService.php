<?php

namespace App\Services;

use App\Models\Attack;
use App\Models\BlockedIp;
use App\Models\HoneypotSession;
use App\Models\SecurityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SecurityService
{
    private array $patterns = [
        'sql_injection' => [
            'severity' => 'critical',
            'patterns' => [
                '/(\bunion\b.*\bselect\b|\bselect\b.*\bfrom\b|\binsert\b.*\binto\b|\bdelete\b.*\bfrom\b|\bdrop\b.*\btable\b)/i',
                '/(\bor\b|\band\b)\s+[\'"]\d+[\'"]?\s*=\s*[\'"]\d+/i',
                '/--\s*$|;\s*--|\bxp_cmdshell\b|\bexec\b\s*\(/i',
                '/\bunion\b\s+\ball\b|\bload_file\b|\binto\s+outfile\b/i',
            ]
        ],
        'xss' => [
            'severity' => 'high',
            'patterns' => [
                '/<script[^>]*>.*?<\/script>/is',
                '/javascript\s*:/i',
                '/on(click|load|error|mouseover|submit|focus|blur)\s*=/i',
                '/<(iframe|object|embed|applet|link)[^>]*>/i',
                '/\beval\s*\(|\balert\s*\(|\bdocument\s*\.\s*cookie/i',
            ]
        ],
        'path_traversal' => [
            'severity' => 'high',
            'patterns' => [
                '/\.\.\/|\.\.\\\\/',
                '/%2e%2e%2f|%2e%2e\//i',
                '/\/etc\/passwd|\/etc\/shadow|\/proc\/self/i',
                '/\bwin\.ini\b|\bboot\.ini\b|system32/i',
            ]
        ],
        'command_injection' => [
            'severity' => 'critical',
            'patterns' => [
                '/[;&|`]\s*(cat|ls|pwd|whoami|id|uname|wget|curl|bash|sh|python|perl|nc|netcat)/i',
                '/\$\(|\`[^`]+\`/',
                '/(;|\||\|\|).*\b(rm|chmod|chown|kill|shutdown|reboot)\b/i',
            ]
        ],
        'lfi_rfi' => [
            'severity' => 'high',
            'patterns' => [
                '/php:\/\/input|php:\/\/filter|php:\/\/data/i',
                '/\binclude\s*\(|require\s*\(|include_once\s*\(/i',
                '/https?:\/\/[^\/]+\/.+\.php/i',
            ]
        ],
        'brute_force' => [
            'severity' => 'high',
            'patterns' => [],
        ],
    ];

    private array $honeypotUrls = [
        '/admin', '/wp-admin', '/wp-login.php', '/phpmyadmin',
        '/.env', '/config.php', '/shell.php', '/backup.zip',
        '/xmlrpc.php', '/.git/config', '/server-status',
        '/adminer.php', '/manager/html', '/console',
    ];

    public function analyzeRequest(Request $request): ?array
    {
        $ip = $request->ip();
        $url = $request->getRequestUri();
        $method = $request->method();
        $inputs = $request->all();

        // Honeypot URLs
        foreach ($this->honeypotUrls as $hUrl) {
            if (Str::startsWith($url, $hUrl)) {
                return $this->logAttack(
                    $ip,
                    'honeypot_probe',
                    'medium',
                    $url,
                    $method,
                    "Sonde honeypot: $hUrl",
                    $request
                );
            }
        }

        // Brute force protection
        $bruteKey = "bf_{$ip}";
        if (!Cache::has($bruteKey)) {
            Cache::put($bruteKey, 1, 60);
            $attempts = 1;
        } else {
            $attempts = (int) Cache::increment($bruteKey);
        }

        if ($attempts > 30) {
            return $this->logAttack(
                $ip,
                'brute_force',
                'high',
                $url,
                $method,
                "Trop de requêtes: {$attempts}/min",
                $request
            );
        }

        // Scan inputs
        $allInputs = implode(' ', array_map('strval', $inputs)) . ' ' . $url;

        foreach ($this->patterns as $type => $config) {
            if (empty($config['patterns'])) continue;
            foreach ($config['patterns'] as $pattern) {
                if (preg_match($pattern, $allInputs)) {
                    return $this->logAttack(
                        $ip,
                        $type,
                        $config['severity'],
                        $url,
                        $method,
                        $allInputs,
                        $request
                    );
                }
            }
        }

        return null;
    }

    public function logAttack(string $ip, string $type, string $severity, string $url, string $method, string $payload, ?Request $request = null): array
    {
        $geo = $this->geolocate($ip);

        $attack = Attack::create([
            'ip_address' => $ip,
            'type' => $type,
            'severity' => $severity,
            'url' => substr($url, 0, 500),
            'method' => $method,
            'payload' => substr($payload, 0, 1000),
            'user_agent' => $request?->userAgent(),
            'country' => $geo['country'],
            'city' => $geo['city'],
            'latitude' => $geo['lat'],
            'longitude' => $geo['lng'],
            'isp' => $geo['isp'],
            'status' => 'detected',
            'defense_action' => $this->getAutoDefense($type, $ip),
            'honeypot_triggered' => $type === 'honeypot_probe',
        ]);

        if ($severity === 'critical') {
            $this->autoBlock($ip, $type);
            Cache::put('alarm_active', true, 120);
        }

        $this->logSecurityEvent(
            $type === 'honeypot_probe' ? 'redirect' : 'defense',
            "Attaque {$type} détectée depuis {$ip} ({$geo['country']})",
            $ip,
            $severity
        );

        return [
            'attack_id' => $attack->id,
            'type' => $type,
            'severity' => $severity,
            'ip' => $ip,
            'country' => $geo['country'],
            'blocked' => $severity === 'critical',
        ];
    }

    public function autoBlock(string $ip, string $reason): void
    {
        if (in_array($ip, ['127.0.0.1', '::1'])) return;

        BlockedIp::updateOrCreate(
            ['ip_address' => $ip],
            [
                'reason' => "Auto-bloqué: {$reason}",
                'attack_count' => DB::raw('COALESCE(attack_count,0) + 1'),
                'blocked_until' => now()->addHours(24),
            ]
        );
    }

    public function isBlocked(string $ip): bool
    {
        $blocked = BlockedIp::where('ip_address', $ip)->first();
        if (!$blocked) return false;
        if ($blocked->is_permanent) return true;
        if ($blocked->blocked_until && $blocked->blocked_until->isFuture()) return true;
        $blocked->delete();
        return false;
    }

    public function geolocate(string $ip): array
    {
        if (in_array($ip, ['127.0.0.1', '::1'])) {
            return [
                'country' => 'Local',
                'city' => 'Localhost',
                'lat' => 6.37,
                'lng' => 2.43,
                'isp' => 'Local Network'
            ];
        }

        $cacheKey = "geo_{$ip}";
        return Cache::remember($cacheKey, 3600, function () use ($ip) {
            try {
                $raw = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,city,lat,lon,isp,status");
                if ($raw) {
                    $data = json_decode($raw, true);
                    if (($data['status'] ?? '') === 'success') {
                        return [
                            'country' => $data['country'] ?? 'Unknown',
                            'city' => $data['city'] ?? 'Unknown',
                            'lat' => $data['lat'] ?? 0,
                            'lng' => $data['lon'] ?? 0,
                            'isp' => $data['isp'] ?? 'Unknown'
                        ];
                    }
                }
            } catch (\Exception $e) {
            }
            return [
                'country' => 'Unknown',
                'city' => 'Unknown',
                'lat' => 0,
                'lng' => 0,
                'isp' => 'Unknown'
            ];
        });
    }

    public function logSecurityEvent(string $type, string $action, ?string $ip = null, string $severity = 'info', array $meta = []): void
    {
        try {
            SecurityEvent::create([
                'type' => $type,
                'action' => $action,
                'source_ip' => $ip,
                'description' => $action,
                'severity' => $severity,
                'metadata' => !empty($meta) ? json_encode($meta) : null
            ]);
        } catch (\Exception $e) {
            Log::warning('SecurityEvent log failed: ' . $e->getMessage());
        }
    }

    private function getAutoDefense(string $type, string $ip): string
    {
        return match ($type) {
            'sql_injection' => "🛡️ SQL Injection bloquée — Payload sanitisé — IP $ip surveillée",
            'xss' => "🛡️ Script XSS neutralisé — Alerte levée",
            'brute_force' => "🛡️ Brute force stoppé — Rate limiting activé",
            'path_traversal' => "🛡️ Path traversal bloqué",
            'command_injection' => "🚨 Injection commande bloquée — IP bannie",
            'lfi_rfi' => "🛡️ LFI/RFI bloquée",
            'honeypot_probe' => "🍯 Attaquant piégé dans honeypot",
            default => "🛡️ Attaque détectée et neutralisée",
        };
    }

    public function getStats(): array
    {
        $attacksByType = Attack::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'type');

        return [
            'total_attacks' => Attack::count(),
            'attacks_today' => Attack::whereDate('created_at', today())->count(),
            'blocked_ips' => BlockedIp::count(),
            'honeypot_sessions' => HoneypotSession::count(),
            'attacks_by_type' => $attacksByType,
            'recent_events' => SecurityEvent::latest()->limit(10)->get(),
            'recent_attacks' => Attack::latest()->limit(8)->get(),
        ];
    }
}