<?php
namespace App\Services;
class ScannerService
{
    public function scan(string $target, string $type): array
    {
        $vulns = [];
        $info  = [];

        // Simuler scan DNS
        if (in_array($type, ['dns','full'])) {
            $host = parse_url($target, PHP_URL_HOST) ?: $target;
            $ip = gethostbyname($host);
            if ($ip !== $host) $info['dns'] = ['host'=>$host,'ip'=>$ip,'resolved'=>true];
            else $info['dns'] = ['host'=>$host,'resolved'=>false];
        }

        // Simuler scan SSL
        if (in_array($type, ['ssl','full'])) {
            $hasHttps = str_starts_with($target, 'https://');
            if (!$hasHttps) $vulns[] = ['severity'=>'high','title'=>'HTTPS non activé','desc'=>'Le site n\'utilise pas HTTPS'];
            $info['ssl'] = ['https'=>$hasHttps];
        }

        // Simuler scan headers
        if (in_array($type, ['web','full'])) {
            $missingHeaders = ['X-Frame-Options','X-XSS-Protection','Content-Security-Policy','Strict-Transport-Security'];
            foreach ($missingHeaders as $h) {
                if (rand(0,1)) $vulns[] = ['severity'=>'medium','title'=>"Header $h manquant",'desc'=>"Le header de sécurité $h n'est pas configuré"];
            }
        }

        // Simuler scan ports
        if (in_array($type, ['ports','full'])) {
            $openPorts = [80,443,22,3306,5432,6379,27017];
            $found = array_filter($openPorts, fn() => rand(0,2) > 1);
            if (in_array(3306, $found)) $vulns[] = ['severity'=>'critical','title'=>'MySQL exposé (3306)','desc'=>'Port MySQL accessible depuis Internet'];
            if (in_array(6379, $found)) $vulns[] = ['severity'=>'critical','title'=>'Redis exposé (6379)','desc'=>'Port Redis accessible sans auth'];
            $info['open_ports'] = array_values($found);
        }

        $risk = match(true) {
            count($vulns) === 0   => 'FAIBLE',
            count($vulns) <= 2    => 'MOYEN',
            count($vulns) <= 5    => 'ÉLEVÉ',
            default               => 'CRITIQUE',
        };

        return ['vulnerabilities'=>$vulns,'info'=>$info,'risk_score'=>$risk,'target'=>$target,'type'=>$type];
    }
}
