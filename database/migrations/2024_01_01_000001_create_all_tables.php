<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['superadmin', 'admin', 'analyst', 'etudiant'])->default('etudiant');
            $table->boolean('is_active')->default(true);
            $table->string('avatar')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('attacks', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45);
            $table->string('type');
            $table->string('severity')->default('medium');
            $table->string('url')->nullable();
            $table->string('method', 10)->nullable();
            $table->text('payload')->nullable();
            $table->text('headers')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('isp')->nullable();
            $table->boolean('honeypot_triggered')->default(false);
            $table->boolean('is_blocked')->default(false);
            $table->string('status')->default('detected');
            $table->text('defense_action')->nullable();
            $table->timestamps();
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique();
            $table->string('reason');
            $table->integer('attack_count')->default(1);
            $table->boolean('is_permanent')->default(false);
            $table->timestamp('blocked_until')->nullable();
            $table->timestamps();
        });

        Schema::create('honeypot_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->unique();
            $table->string('ip_address', 45);
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->text('actions')->nullable();
            $table->integer('duration_seconds')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('scans', function (Blueprint $table) {
            $table->id();
            $table->string('target');
            $table->string('scan_type');
            $table->string('status')->default('pending');
            $table->integer('progress')->default(0);
            $table->text('results')->nullable();
            $table->integer('vulnerabilities_found')->default(0);
            $table->string('risk_score')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('action');
            $table->string('source_ip', 45)->nullable();
            $table->string('target')->nullable();
            $table->text('description');
            $table->string('severity')->default('info');
            $table->text('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('matricule')->unique()->nullable();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->string('filiere')->nullable();
            $table->string('niveau')->nullable();
            $table->string('universite')->nullable();
            $table->string('photo')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('adresse')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('secteur');
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('adresse');
            $table->string('ville');
            $table->string('pays')->default('Bénin');
            $table->string('site_web')->nullable();
            $table->string('contact_nom')->nullable();
            $table->string('contact_poste')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('is_partenaire')->default(false);
            $table->timestamps();
        });

        Schema::create('tuteurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('grade')->nullable();
            $table->string('specialite')->nullable();
            $table->string('type')->default('academique');
            $table->foreignId('entreprise_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->foreignId('etudiant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('entreprise_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tuteur_academique_id')->nullable()->constrained('tuteurs')->nullOnDelete();
            $table->foreignId('tuteur_professionnel_id')->nullable()->constrained('tuteurs')->nullOnDelete();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->string('type')->default('observation');
            $table->string('statut')->default('en_attente');
            $table->string('convention_path')->nullable();
            $table->string('rapport_path')->nullable();
            $table->text('objectifs')->nullable();
            $table->text('evaluation')->nullable();
            $table->decimal('note', 5, 2)->nullable();
            $table->text('commentaires')->nullable();
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('valide_at')->nullable();
            $table->timestamps();
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
        Schema::dropIfExists('tuteurs');
        Schema::dropIfExists('entreprises');
        Schema::dropIfExists('etudiants');
        Schema::dropIfExists('security_events');
        Schema::dropIfExists('scans');
        Schema::dropIfExists('honeypot_sessions');
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('attacks');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('users');
    }
};
