{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-container">
    <h1>Bienvenue sur le Dashboard</h1>

    {{-- Statistiques --}}
    <div id="stats">
        <p>Total Attaques : <span id="total-attacks">0</span></p>
        <p>Attaques aujourd'hui : <span id="attacks-today">0</span></p>
        <p>IPs bloquées : <span id="blocked-ips">0</span></p>
        <p>Honeypot actifs : <span id="honeypot-active">0</span></p>
    </div>

    {{-- Terminal des événements --}}
    <div id="terminal" style="background:#111;color:#0f0;padding:10px;height:300px;overflow-y:auto;"></div>
</div>

@endsection

@section('scripts')
<script>
    const terminal = document.getElementById('terminal');
    let paused = false;

    function addLine(type, label, msg, color = '#0f0') {
        const line = document.createElement('div');
        line.innerHTML = `<strong style="color:${color}">[${label}]</strong> ${msg}`;
        terminal.appendChild(line);
        terminal.scrollTop = terminal.scrollHeight;

        // Limiter le terminal à 80 lignes
        while (terminal.children.length > 80) {
            terminal.removeChild(terminal.children[0]);
        }
    }

    async function fetchEvents() {
        try {
            const res = await fetch('{{ route("api.defense") }}'); // <-- route corrigée
            const data = await res.json();

            if (data.length > 0 && !paused) {
                const e = data[0];
                const colors = {
                    defense:'#00ff88',
                    block:'#ff2d55',
                    redirect:'#00d4ff',
                    scan:'#ffd60a',
                    auth:'#bf5af2'
                };
                addLine(e.type, e.type.toUpperCase(), e.action, colors[e.type] || '#00d4ff');
            }
        } catch(e) {
            console.warn("Erreur fetchEvents:", e);
        }
    }

    async function fetchStats() {
        try {
            const res = await fetch('{{ route("api.stats") }}');
            const stats = await res.json();

            document.getElementById('total-attacks').textContent = stats.total_attacks;
            document.getElementById('attacks-today').textContent = stats.attacks_today;
            document.getElementById('blocked-ips').textContent = stats.blocked_ips;
            document.getElementById('honeypot-active').textContent = stats.honeypot_sessions;
        } catch(e) {
            console.warn("Erreur fetchStats:", e);
        }
    }

    // Refresh automatique
    setInterval(fetchEvents, 5000);
    setInterval(fetchStats, 10000);

    // Initial load
    fetchEvents();
    fetchStats();
</script>
@endsection