<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Attack;
use App\Models\SecurityEvent;
use App\Models\Etudiant;
use App\Models\Entreprise;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrateur AutoDefender',
            'email'    => 'admin@autodefender.local',
            'password' => Hash::make('AutoDefender@2024'),
            'role'     => 'superadmin',
        ]);

        // Étudiant de démo
        $userEtu = User::create([
            'name'     => 'Kofi Kpodo',
            'email'    => 'kofi@etudiant.bj',
            'password' => Hash::make('etudiant123'),
            'role'     => 'etudiant',
        ]);
        Etudiant::create([
            'user_id'    => $userEtu->id,
            'nom'        => 'Kpodo',
            'prenom'     => 'Kofi',
            'email'      => 'kofi@etudiant.bj',
            'matricule'  => 'ETU-2024001',
            'filiere'    => 'Informatique',
            'niveau'     => 'Licence 3',
            'universite' => 'Université Abomey-Calavi',
        ]);

        // Entreprises de démo
        Entreprise::create(['nom'=>'MTN Bénin','secteur'=>'Télécommunications','adresse'=>'Avenue Jean-Paul II','ville'=>'Cotonou','is_partenaire'=>true]);
        Entreprise::create(['nom'=>'SBIN Technologies','secteur'=>'Informatique','adresse'=>'Rue des Cocotiers','ville'=>'Cotonou','is_partenaire'=>true]);
        Entreprise::create(['nom'=>'Orange Bénin','secteur'=>'Télécommunications','adresse'=>'Boulevard Saint Michel','ville'=>'Cotonou','is_partenaire'=>false]);

        // Attaques de démo
        $types = [
            ['sql_injection','critical',"' OR 1=1 --",'China'],
            ['xss','high','<script>alert(1)</script>','Russia'],
            ['brute_force','high','Multiple attempts','United States'],
            ['path_traversal','high','../../../etc/passwd','Romania'],
            ['command_injection','critical','; cat /etc/passwd','Brazil'],
            ['honeypot_probe','medium','GET /wp-admin','Germany'],
        ];
        foreach ($types as [$type,$sev,$payload,$country]) {
            Attack::create([
                'ip_address'     => rand(1,254).'.'.rand(1,254).'.'.rand(1,254).'.'.rand(1,254),
                'type'           => $type, 'severity' => $sev, 'payload' => $payload,
                'url'            => '/api/login', 'method' => 'POST',
                'country'        => $country, 'city' => 'Unknown',
                'status'         => 'blocked',
                'defense_action' => 'Attaque détectée et bloquée automatiquement',
                'created_at'     => now()->subHours(rand(1,48)),
            ]);
        }

        // Événements sécurité de démo
        $events = [
            ['defense','Requête SQL malveillante bloquée','critical','45.33.32.156'],
            ['block','IP 194.165.16.11 blacklistée','high','194.165.16.11'],
            ['redirect','Attaquant redirigé vers honeypot','medium','183.82.105.20'],
            ['scan','Scan vulnérabilités complété','info',null],
            ['auth','Tentative connexion échouée','medium','91.108.4.0'],
        ];
        foreach ($events as [$type,$action,$sev,$ip]) {
            SecurityEvent::create(['type'=>$type,'action'=>$action,'severity'=>$sev,'source_ip'=>$ip,'description'=>$action,'created_at'=>now()->subMinutes(rand(1,120))]);
        }

        $this->command->info('✅ Base de données initialisée !');
        $this->command->info('👤 Admin: admin@autodefender.local / AutoDefender@2024');
        $this->command->info('🎓 Étudiant: kofi@etudiant.bj / etudiant123');
    }
}
