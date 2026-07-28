<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GeoSync | Central de Controle Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://unpkg.com/leaflet/dist/leaflet.css">
    

    <style>
        :root {
            --primary: #1C3F6E;
            --primary-hover: #2F6FB2;
            --bg: #f8fafc;
            --sidebar: #0B1F36;
            --card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --input-bg: #f1f5f9;
            --radius-lg: 16px;
            --radius-md: 10px;
            --alert-danger: #ef4444;
            --alert-warning: #f59e0b;
            --alert-success: #10b981;
            --alert-info: #3b82f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            font-size: 14px;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            background: rgba(15, 23, 42, .97);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-right: 1px solid rgba(255, 255, 255, .05);
            transition: .3s;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 24px;
            text-decoration: none;
        }

        .logo img {
            width: 42px;
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: 14px;
            margin-bottom: 20px;
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .05);
        }

        .user-card img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-info strong {
            display: block;
            color: #fff;
            font-size: .9rem;
        }

        .user-info small {
            color: #94a3b8;
            font-size: .75rem;
        }

        .collapse-btn {
            background: rgba(255, 255, 255, .05);
            border: none;
            color: #fff;
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            margin-bottom: 18px;
            transition: .3s;
        }

        .collapse-btn:hover {
            background: rgba(255, 255, 255, .08);
        }

        .menu-title {
            color: #475569;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 14px 12px 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #94a3b8;
            text-decoration: none;
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 6px;
            cursor: pointer;
            transition: .25s;
            position: relative;
            font-weight: 600;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, .05);
            color: #fff;
            transform: translateX(4px);
        }

        .nav-link.active {
            background: rgba(37, 99, 235, .18);
            color: #fff;
        }

        .sidebar-status {
            margin-top: auto;
            margin-bottom: 12px;
            padding: 14px;
            border-radius: 12px;
            background: rgba(16, 185, 129, .12);
            color: #10b981;
            font-size: .85rem;
            font-weight: 600;
            text-align: center;
        }

        .online-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            box-shadow: 0 0 10px #10b981;
        }

        .logout-link {
            color: #ef4444;
        }

        .logout-link:hover {
            background: rgba(239, 68, 68, .1);
            color: #fff;
        }


        /* CONTENT */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem 2.5rem;
            transition: margin-left 0.3s;
        }

        .content-card {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border);
            margin-bottom: 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card);
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
        }

        .stat-card h4 {
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
            font-weight: 600;
        }

        .stat-card h2 {
            font-size: 1.8rem;
            font-weight: 800;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .table-res {
            overflow-x: auto;
            margin-top: 1rem;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 800px;
        }

        th {
            text-align: left;
            padding: 14px 16px;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border);
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
            font-weight: 500;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .entregue {
            background: rgba(16, 185, 129, 0.15);
            color: var(--alert-success);
        }

        .transito {
            background: rgba(59, 130, 246, 0.15);
            color: var(--alert-info);
        }

        .atrasado {
            background: rgba(239, 68, 68, 0.15);
            color: var(--alert-danger);
        }

        .btn-salvar {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-salvar:hover {
            background: var(--primary-hover);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--input-bg);
            color: var(--text-main);
            margin-bottom: 16px;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
            animation: fadeIn 0.4s ease-out;
        }

        /* FORM GRIDS */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            text-align: left;
        }

        .full {
            grid-column: 1 / -1;
        }

        .section-form {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .section-form h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: var(--primary-hover);
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: #f9fbff;
            margin-bottom: 10px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--primary-hover);
            background: #fff;
        }

        .btn-acao {
            background: #0f3970;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-acao:hover {
            background: var(--primary-hover);
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {

            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }

            .logo {
                justify-content: center;
                margin-bottom: 15px;
            }

            .user-card {
                margin-bottom: 15px;
            }

            .collapse-btn {
                display: none;
            }

            .sidebar nav {
                display: flex;
                gap: 8px;
                overflow-x: auto;
                padding-bottom: 8px;
                scrollbar-width: none;
            }

            .sidebar nav::-webkit-scrollbar {
                display: none;
            }

            .menu-title {
                display: none;
            }

            .nav-link {
                white-space: nowrap;
                margin-bottom: 0;
                flex-shrink: 0;
            }

            .sidebar-status {
                display: none;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .charts-grid {
                grid-template-columns: 1fr !important;
            }

            .content-card {
                padding: 15px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h2 {
                font-size: 1.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            h2 {
                font-size: 1.2rem;
            }

            table {
                min-width: 700px;
            }

            .table-res {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .btn-salvar {
                width: 100%;
                justify-content: center;
            }

            .map-container,
            #mapa {
                height: 300px !important;
            }

            /* Configurações */
            .charts-grid[style*="2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }

            div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }

            div[style*="display:flex;gap:20px;align-items:center"],
            div[style*="display: flex; gap: 20px; align-items: center"] {
                flex-direction: column;
                text-align: center;
            }

            div[style*="justify-content:space-between"],
            div[style*="justify-content: space-between"] {
                flex-direction: column;
                align-items: stretch !important;
                gap: 10px;
            }

            .toggle-item {
                gap: 10px;
            }

            .logout-link {
                margin-top: 10px;
            }
        }

        .btn-delete{
            background:#ef4444;
            color:white;
            border:none;
            padding:8px 12px;
            border-radius:8px;
            cursor:pointer;
        }

        .alert-card{
            display:flex;
            gap:15px;
            background:white;
            border-radius:14px;
            padding:18px;
            margin-bottom:15px;
            border-left:5px solid #ef4444;
            box-shadow:0 4px 10px rgba(0,0,0,.05);
        }

        .alert-icon{
            width:50px;
            height:50px;
            border-radius:50%;
            background:#fee2e2;
            color:#ef4444;

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:20px;
        }

        .alert-content{
            flex:1;
        }

        .alert-content h3{
            margin-bottom:6px;
        }

        .alert-footer{
            display:flex;
            gap:20px;
            flex-wrap:wrap;
            margin-top:10px;
            color:#64748b;
            font-size:13px;
        }

        .table-res{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#f8fafc;
            padding:14px;
            text-align:left;
            font-weight:700;
            color:var(--primary);
            border-bottom:2px solid var(--border);
        }

        table td{
            padding:14px;
            border-bottom:1px solid var(--border);
        }

        table tr:hover{
            background:#f8fafc;
        }

        .badge{
            padding:6px 12px;
            border-radius:999px;
            font-size:.8rem;
            font-weight:700;
        }

        .entregue{
            background:#dcfce7;
            color:#15803d;
        }

        .transito{
            background:#dbeafe;
            color:#1d4ed8;
        }

        .atrasado{
            background:#fee2e2;
            color:#b91c1c;
        }

        .toggle-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:12px;
            border-radius:10px;
            background:var(--input-bg);
        }

        .btn-salvar{
            background:var(--primary);
            color:white;
            border:none;
            padding:12px 18px;
            border-radius:10px;
            cursor:pointer;
            font-weight:700;
        }

        .btn-salvar:hover{
            background:var(--primary-hover);
        }

        /* ==========================================================
           BARRA FLUTUANTE DE FERRAMENTAS (ROBÔ + ACESSIBILIDADE)
        ========================================================== */

        /* Container que une os dois e os coloca lado a lado */
        .ferramentas-flutuantes-container {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 999999;
            display: flex;
            align-items: center;
            gap: 15px;
            /* Espaço milimétrico entre os dois botões */
            zoom: 1 !important;
            /* Protege contra o zoom do body */
        }

        /* Botão do Robô */
        .robo-floating-btn {
            width: 70px;
            height: 70px;
            background-color: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .robo-floating-btn:hover {
            transform: scale(1.08) translateY(-2px);
            background-color: #1d4ed8;
            box-shadow: 0 12px 35px rgba(37, 99, 235, 0.5);
        }

        .robo-floating-btn svg {
            width: 32px;
            height: 32px;
        }

        /* Container Interno da Acessibilidade */
        .accessibility-container {
            position: relative;
        }

        /* Botão de Acessibilidade */
        #accessibility-toggle {
            width: 70px;
            height: 70px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            color: white;
            font-size: 30px;
            background: linear-gradient(135deg, #0B3B7A, #2F6FB2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .3s;
        }

        #accessibility-toggle:hover {
            transform: scale(1.08) translateY(-2px);
        }

        /* Painel de Opções (Aparece em cima da barra ao clicar) */
        .accessibility-panel {
            position: absolute;
            right: 0;
            bottom: 85px;
            /* Abre perfeitamente posicionado acima do botão */
            width: 300px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, .15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: .3s;
        }

        .accessibility-panel.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Ajustes para telas de celulares */
        @media(max-width: 768px) {
            .ferramentas-flutuantes-container {
                right: 15px;
                bottom: 15px;
                gap: 10px;
            }

            .robo-floating-btn,
            #accessibility-toggle {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }

            .robo-floating-btn svg {
                width: 26px;
                height: 26px;
            }

            .accessibility-panel {
                width: 260px;
                bottom: 75px;
            }
        }


    </style>
</head>

<body class="{{ Auth::user()->dark_mode ? 'dark' : '' }}">

    <!-- BARRA FLUTUANTE DE FERRAMENTAS (Robô e Acessibilidade Lado a Lado) -->
    <div class="ferramentas-flutuantes-container">

        <!-- Botão do Robô (Chat I.A) -->
        <a href="{{ url('/chat') }}" class="robo-floating-btn" title="Conversar com a I.A">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 8V4H8" />
                <rect width="16" height="12" x="4" y="8" rx="2" />
                <path d="M2 14h2" />
                <path d="M20 14h2" />
                <path d="M15 13v2" />
                <path d="M9 13v2" />
            </svg>
        </a>

        <!-- Botão de Acessibilidade -->
        <div class="accessibility-container">
            <button id="accessibility-toggle" aria-label="Abrir acessibilidade">
                <i class="fas fa-universal-access"></i>
            </button>
            <div class="accessibility-panel" id="accessibility-panel">
                <div class="accessibility-header">
                    <i class="fas fa-universal-access"></i>
                    <span>Acessibilidade</span>
                </div>
                <button onclick="alterarFonte(0.1)">🔍 Aumentar Fonte</button>
                <button onclick="alterarFonte(-0.1)">🔎 Diminuir Fonte</button>
                <button onclick="toggleDark()">🌙 Modo Escuro</button>
                <button onclick="toggleContraste()">◐ Alto Contraste</button>
                <button onclick="lerPagina()">🔊 Ler Página</button>
                <button onclick="pararLeitura()">⏹ Parar Leitura</button>
                <button onclick="resetarAcessibilidade()">↺ Restaurar Padrão</button>
            </div>
        </div>

    </div>

    <div class="layout">
        <aside class="sidebar">
            <a href="/" class="logo">
                <img src="{{ asset('img/Logo.png') }}" alt="Logo">
                <span>GeoSync</span>
            </a>

            <div class="user-card">
                <img id="sidebarFoto"
                    src="{{ Auth::user()->foto ? asset(Auth::user()->foto) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=2563eb&color=fff' }}"
                    alt="Perfil">
                <div class="user-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ ucfirst(Auth::user()->tipo) }}</small>
                </div>
            </div>

            <button class="collapse-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <nav>
                <div class="menu-title">ADMIN</div>

                <div class="nav-link active" onclick="showPage('dashboard', this)">
                    <i class="fas fa-chart-pie"></i>
                    <span>Painel Operacional</span>
                </div>

                <div class="nav-link" onclick="showPage('usuarios', this)">
                    <i class="fas fa-users"></i>
                    <span>Todos os Usuários</span>
                </div>

                <div class="nav-link" onclick="showPage('remessas', this)">
                    <i class="fas fa-box"></i>
                    <span>Todas as Remessas</span>
                </div>

                <div class="nav-link" onclick="showPage('novo-motorista', this)">
                    <i class="fas fa-id-card"></i>
                    <span>Cadastrar Motorista</span>
                </div>

                <div class="nav-link" onclick="showPage('nova-remessa', this)">
                    <i class="fas fa-box-open"></i>
                    <span>Cadastrar Remessa</span>
                </div>

                <div class="nav-link" onclick="showPage('localizacao-page', this)">
                    <i class="fas fa-map-location-dot"></i>
                    <span>Localização Geral</span>
                </div>

                <div class="nav-link" onclick="showPage('alertas-page', this)">
                    <i class="fas fa-bell"></i>
                    <span>Alertas das Remessas</span>
                </div>

                <div class="nav-link" onclick="showPage('config', this)">
                    <i class="fas fa-user-gear"></i>
                    <span>Configurações</span>
                </div>
            </nav>

            <div class="sidebar-status">
                <span class="online-dot"></span>
                <span>Sistema Online</span>
            </div>

            <a href="/logout" class="nav-link logout-link">
                <i class="fas fa-power-off"></i>
                <span>Sair</span>
            </a>
        </aside>

        <!-- CONTEÚDO PRINCIPAL DINÂMICO -->
        <main class="main-content">

            <!-- ABA 1: OVERVIEW -->
            <section id="dashboard" class="page active">
                <h1 style="margin-bottom: 1.5rem;">Visão Geral da Operação</h1>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <h4>Cargas Ativas</h4>
                            <h2>{{ $total ?? 0 }}</h2>
                        </div>
                        <i class="fas fa-boxes-stacked" style="color: var(--alert-info)"></i>
                    </div>
                    <div class="stat-card">
                        <div>
                            <h4>Motoristas Ativos</h4>
                            <h2>{{ $motoristasAtivos ?? 0 }}</h2>
                        </div>
                        <i class="fas fa-truck-moving" style="color: var(--alert-success)"></i>
                    </div>
                    <div class="stat-card">
                        <div>
                            <h4>Alertas de Risco</h4>
                            <h2>{{ $alertasCriticos ?? 0 }}</h2>
                        </div>
                        <i class="fas fa-triangle-exclamation" style="color: var(--alert-danger)"></i>
                    </div>
                </div>

                <div class="charts-grid">
                    <div class="content-card">
                        <h3>Fluxo Geral de Entregas</h3>
                        <canvas id="chartLinhaAdmin"></canvas>
                    </div>
                    <div class="content-card">
                        <h3>Disponibilidade</h3>
                        <canvas id="chartPizzaAdmin"></canvas>
                    </div>
                </div>
            </section>

            {{-- ABA 2: TODOS OS USUARIOS --}}
            <section id="usuarios" class="page">
                <div class="content-card">

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                        <h2>Todos os Usuários</h2>
                        <span style="color:var(--text-muted)">
                            Total: {{ $usuarios->count() }}
                        </span>
                    </div>

                    <div class="table-res">
                        <table>
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Tipo</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($usuarios as $u)
                                <tr>

                                    <td>
                                        <img
                                            src="{{ $u->foto ? asset($u->foto) : 'https://ui-avatars.com/api/?name='.urlencode($u->name) }}"
                                            style="width:40px;height:40px;border-radius:50%;">
                                    </td>

                                    <td>{{ $u->name }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ ucfirst($u->tipo) }}</td>

                                    <td>
                                        <span class="badge entregue">
                                            Ativo
                                        </span>
                                    </td>

                                    <td>
                                        <form action="{{ route('admin.deleteUser',$u->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Excluir usuário?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn-delete">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </form>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>
            </section>

            {{-- ABA 3: TODAS REMESSAS --}}
            <section id="remessas" class="page">

                <div class="content-card">

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                        <h2>Todas as Remessas</h2>

                        <span style="color:var(--text-muted)">
                            {{ $remessas->count() }} remessas
                        </span>
                    </div>

                    <div class="table-res">

                        <table>

                            <thead>
                                <tr>
                                    <th>Rastreio</th>
                                    <th>Cliente</th>
                                    <th>Motorista</th>
                                    <th>Origem</th>
                                    <th>Destino</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($remessas as $r)

                                <tr>

                                    <td>#{{ $r->codigo_rastreio }}</td>

                                    <td>
                                        {{ $r->cliente->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $r->motorista->name ?? '-' }}
                                    </td>

                                    <td>{{ $r->origem }}</td>

                                    <td>{{ $r->destino }}</td>

                                    <td>

                                        <span class="badge
                                        {{ $r->status == 'Entregue' ? 'entregue' :
                                        ($r->status == 'Atrasado' ? 'atrasado' : 'transito') }}">

                                            {{ $r->status }}

                                        </span>

                                    </td>

                                    <td>
                                        <form action="{{ route('admin.deleteRemessa',$r->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Excluir remessa?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn-delete">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </form>
                                    </td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

            <!-- ABA 4: CADASTRO DE MOTORISTA -->
            <section id="novo-motorista" class="page">
                <div class="content-card" style="max-width: 750px; margin: 0 auto;">
                    <h2>Cadastrar Novo Motorista Parceiro</h2>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">Insira as credenciais para autorizar o
                        acesso de um motorista profissional no aplicativo.</p>

                    <form action="/admin/store-motorista" method="POST">
                        @csrf
                        <div class="form-grid">
                            <div class="full">
                                <label>Nome Completo do Profissional</label>
                                <input type="text" name="name" required placeholder="Nome sem abreviações">
                            </div>
                            <div>
                                <label>Email de Login</label>
                                <input type="email" name="email" required placeholder="motorista@geosync.com">
                            </div>
                            <div>
                                <label>CPF</label>
                                <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" required>
                            </div>
                            <div>
                                <label>Telefone / WhatsApp</label>
                                <input type="text" name="telefone" id="telefone" placeholder="(00) 00000-0000" required>
                            </div>
                            <div>
                                <label>Senha Provisória</label>
                                <input type="password" name="password" required placeholder="Mínimo 6 dígitos">
                            </div>
                        </div>
                        <button type="submit" class="btn-acao">Validar e Registrar Motorista</button>
                    </form>
                </div>
            </section>

            <!-- ABA 5: CADASTRO DE REMESSA -->
            <section id="nova-remessa" class="page">
                <div class="content-card" style="max-width: 850px; margin: 0 auto;">
                    <h2>Cadastrar Nova Remessa Logística</h2>
                    <p style="color: var(--text-muted); margin-bottom: 25px;">Distribua o código e atribua a rota para o
                        veículo monitorado</p>

                    <form action="{{ route('remessas.store') }}" method="POST">
                        @csrf

                        <div class="section-form">
                            <h3>📦 Dados Operacionais</h3>
                            <div class="form-grid">
                                <div>
                                    <label>Código de Rastreio</label>
                                    <input type="text" name="codigo_rastreio" placeholder="Ex: GS-999" required>
                                </div>
                                <div>
                                    <label>Status Inicial</label>
                                    <select name="status" required>
                                        <option value="Em Rota">🚚 Em Rota</option>
                                        <option value="Entregue">✅ Entregue</option>
                                        <option value="Atrasado">⚠️ Atrasado</option>
                                    </select>
                                </div>
                                <div class="full">
                                    <label>Vincular Motorista Responsável</label>
                                    <select name="motorista_id" required>
                                        <option value="">Selecione um motorista homologado</option>
                                        @foreach($motoristas as $motorista)
                                            <option value="{{ $motorista->id }}">{{ $motorista->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="full">
                                    <label>Vincular Cliente Destinatário</label>
                                    <select name="cliente_id" required>
                                        <option value="">Selecione o cliente da remessa</option>
                                        @foreach($clientes as $cliente)
                                            <option value="{{ $cliente->id }}">{{ $cliente->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="section-form">
                            <h3>🚚 Rota e Logística</h3>
                            <div class="form-grid">
                                <div><label>Ponto de Origem</label><input type="text" name="origem" required
                                        placeholder="Cidade / Estado"></div>
                                <div><label>Ponto de Destino</label><input type="text" name="destino" required
                                        placeholder="Destino Final"></div>
                                <div><label>Tipo de Carga</label><input type="text" name="tipo_carga" required
                                        placeholder="Ex: Eletrodomésticos"></div>
                                <div><label>Peso Total (kg)</label><input type="number" step="0.01" name="peso"
                                        required></div>
                            </div>
                        </div>

                        <div class="section-form">
                            <h3>📅 Agenda</h3>
                            <label>Previsão Limite de Entrega</label>
                            <input type="date" name="previsao_entrega" required>
                        </div>

                        <button type="submit" class="btn-acao">Gerar Ordem e Cadastrar Remessa</button>
                    </form>
                </div>
            </section>

            {{-- ABA 6: LOCALIZAÇÃO GERAL --}}
            <section id="localizacao-page" class="page">

                <h1>Localização Geral das Remessas</h1>

                <div class="content-card">

                    <div
                        style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">

                        <div>
                            <span class="pulse-dot"></span>
                            <strong>Todas as cargas em tempo real</strong>
                        </div>

                        <span class="badge transito">
                            {{ $remessas->count() }} remessas monitoradas
                        </span>

                    </div>

                    <div
                        id="mapaAdmin"
                        style="width:100%;height:500px;border-radius:12px;">
                    </div>

                </div>

            </section>

            {{-- ABA 7: ALERTAS --}}
            <section id="alertas-page" class="page">

                <h1>Central de Alertas</h1>

                <div class="content-card">

                    @forelse($alertas as $alerta)

                    <div class="alert-card">

                        <div class="alert-icon">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>

                        <div class="alert-content">

                            <h3>{{ $alerta->tipo }}</h3>

                            <p>{{ $alerta->mensagem }}</p>

                            <div class="alert-footer">

                                <span>
                                    🚚 Motorista:
                                    {{ $alerta->remessa->motorista->name ?? 'Não atribuído' }}
                                </span>

                                <span>
                                    📦 Produto:
                                    {{ $alerta->remessa->tipo_carga ?? '-' }}
                                </span>

                                <span>
                                    {{ $alerta->created_at->format('d/m/Y H:i') }}
                                </span>

                            </div>

                        </div>

                    </div>

                    @empty

                    <p>Nenhum alerta registrado.</p>

                    @endforelse

                </div>

            </section>

            {{-- ABA 8: CONFIG --}}
            <section id="config" class="page">
                <h1 style="margin-bottom: 1.5rem;">Configurações do Sistema</h1>
                <div class="charts-grid" style="grid-template-columns: 2fr 1fr;">

                    <div class="content-card">
                        <h3>Perfil do Usuário</h3>
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div
                                style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px; background: var(--input-bg); padding: 15px; border-radius: var(--radius-md);">
                                <div style="position: relative;">
                                    <img id="previewFoto"
                                        src="{{ Auth::user()->foto ? asset(Auth::user()->foto) : 'https://via.placeholder.com/100' }}"
                                        style="width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
                                    <label for="inputFoto"
                                        style="position: absolute; bottom: 0; right: 0; background: var(--primary); color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; margin-top:0;">
                                        <i class="fas fa-camera" style="font-size: 12px;"></i>
                                    </label>
                                </div>
                                <input type="file" id="inputFoto" name="foto" accept="image/*" style="display: none;"
                                    onchange="previewImagem(this)">
                                <div>
                                    <h4 style="margin-bottom: 4px;">Foto de Perfil</h4>
                                    <small style="color: var(--text-muted)">Selecione arquivos JPG ou PNG de até
                                        2MB.</small>
                                </div>
                            </div>

                            <label>Nome Completo</label>
                            <input type="text" name="name" value="{{ Auth::user()->name }}" required>

                            <label>E-mail Corporativo</label>
                            <input type="email" name="email" value="{{ Auth::user()->email }}" required>

                            <label>Telefone / WhatsApp</label>
                            <input type="text" name="telefone" value="{{ Auth::user()->telefone ?? '' }}">

                            <div style="border-top: 1px solid var(--border); margin-top: 25px; padding-top: 20px;">
                                <h4 style="margin-bottom: 15px;"><i class="fas fa-lock"></i> Alterar Senha de Acesso
                                </h4>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div>
                                        <label>Nova Senha</label>
                                        <input type="password" name="password" placeholder="Mínimo 6 caracteres">
                                    </div>
                                    <div>
                                        <label>Confirmar Nova Senha</label>
                                        <input type="password" name="password_confirmation"
                                            placeholder="Repita a nova senha">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-salvar" style="margin-top: 15px;"><i
                                    class="fas fa-save"></i> Gravar Alterações</button>
                        </form>
                    </div>

                </div>
            </section>

        </main>
    </div>

    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
        </div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>new window.VLibras.Widget('https://vlibras.gov.br/app');</script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        // CONTROLES DE INTERFACE DO DASHBOARD
        function toggleSidebar() { document.body.classList.toggle('sidebar-collapsed'); }

    </script>

    <script>
        // CONTROLE DE MUDANÇA DE ABAS INTERNAS
        function showPage(id, el) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            el.classList.add('active');
        }

        // MÁSCARAS DE INPUT
        document.getElementById('cpf').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/^(\d{3})(\d)/, '$1.$2').replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3').replace(/(\d{3})\.(\d{3})\.(\d{3})(\d)/, '$1.$2.$3-$4');
            e.target.value = value.substring(0, 14);
        });

        document.getElementById('telefone').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/^(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
            e.target.value = value.substring(0, 15);
        });

        // CONFIGURAÇÃO DOS GRÁFICOS DO ADMIN (CHART.JS)
        new Chart(document.getElementById('chartLinhaAdmin'), {
            type: 'line',
            data: {
                labels: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana Atual'],
                datasets: [{
                    label: 'Desempenho Geral de Entregas', data: [30, 45, 38, 70],
                    borderColor: '#1C3F6E', backgroundColor: 'rgba(28, 63, 110, 0.1)', fill: true, tension: 0.4
                }]
            }
        });

        new Chart(document.getElementById('chartPizzaAdmin'), {
            type: 'pie',
            data: {
                labels: ['Disponíveis', 'Em Viagem', 'Manutenção'],
                datasets: [{ data: [15, 22, 4], backgroundColor: ['#10b981', '#3b82f6', '#ef4444'] }]
            }
        });

        function previewImagem(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    // Atualiza a foto tanto no formulário de edição quanto no card lateral da sidebar
                    document.getElementById('previewFoto').src = e.target.result;
                    document.getElementById('sidebarFoto').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

    </script>

    <Script>


        let mapaAdmin;

        document.addEventListener('DOMContentLoaded', function () {

            mapaAdmin = L.map('mapaAdmin').setView(
                [-23.55052, -46.63330],
                5
            );

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                {
                    attribution: '&copy; OpenStreetMap'
                }
            ).addTo(mapaAdmin);

            @foreach($remessas as $r)

                @if($r->latitude && $r->longitude)

                L.marker([
                    {{ $r->latitude }},
                    {{ $r->longitude }}
                ])
                .addTo(mapaAdmin)
                .bindPopup(`
                    <b>{{ $r->codigo_rastreio }}</b><br>
                    {{ $r->origem }} → {{ $r->destino }}<br>
                    Status: {{ $r->status }}
                `);

                @endif

            @endforeach

        });
    </Script>

    <script>
    // Gerenciador de Abertura/Fechamento do Painel com Aria-States
    const accessBtn = document.getElementById("accessibility-toggle");
    const accessPanel = document.getElementById("accessibility-panel");

    accessBtn.addEventListener("click", () => {
        const isActive = accessPanel.classList.toggle("active");
        accessBtn.setAttribute("aria-expanded", isActive);
    });

    document.addEventListener("click", (e) => {
        if (!accessBtn.contains(e.target) && !accessPanel.contains(e.target)) {
            accessPanel.classList.remove("active");
            accessBtn.setAttribute("aria-expanded", "false");
        }
    });

    // Carregamento Inicial das Configurações em Cache
    document.addEventListener("DOMContentLoaded", () => {
        // Busca a escala numérica (padrão é 1)
        const escala = localStorage.getItem("fontScale") || "1";
        document.documentElement.style.setProperty("--font-scale", escala);

        if (localStorage.getItem("darkMode") === "true") toggleDark(true);
        if (localStorage.getItem("contraste") === "true") toggleContraste(true);
    });

    // Função de Zoom com variação de passos decimais (0.1)
    function alterarFonte(valor) {
        let atual = parseFloat(getComputedStyle(document.documentElement).getPropertyValue("--font-scale")) || 1;
        atual += valor;

        // Limites de Segurança: Mínimo 70% de zoom, Máximo 170% de zoom
        if (atual < 0.7) atual = 0.7;
        if (atual > 1.7) atual = 1.7;

        // Arredonda para evitar dízimas periódicas no CSS (ex: 1.200000000002)
        atual = parseFloat(atual.toFixed(2));

        document.documentElement.style.setProperty("--font-scale", atual);
        localStorage.setItem("fontScale", atual);
    }

    function toggleDark(force = false) {
        if (document.body.classList.contains("alto-contraste") && !force) toggleContraste(true);
        const isDark = force === true ? true : document.body.classList.toggle("dark-mode");
        if (force === true) document.body.classList.add("dark-mode");
        localStorage.setItem("darkMode", document.body.classList.contains("dark-mode"));
    }

    function toggleContraste(force = false) {
        if (document.body.classList.contains("dark-mode") && !force) toggleDark(true);
        const isContraste = force === true ? true : document.body.classList.toggle("alto-contraste");
        if (force === true) document.body.classList.add("alto-contraste");
        localStorage.setItem("contraste", document.body.classList.contains("alto-contraste"));
    }

    // Leitor de Telas Inteligente
    let sintoVoz = null;
    function lerPagina() {
        window.speechSynthesis.cancel();
        let textoParaLer = window.getSelection().toString().trim();

        if (!textoParaLer) {
            const elementosFoco = document.querySelectorAll('h1, h2, h3, p, li, span:not(.accessibility-panel span):not(.topbar span)');
            let blocosTexto = [];
            elementosFoco.forEach(el => {
                if (el.innerText && el.innerText.trim().length > 3) blocosTexto.push(el.innerText.trim());
            });
            textoParaLer = blocosTexto.join('. ');
        }

        if (textoParaLer) {
            sintoVoz = new SpeechSynthesisUtterance(textoParaLer);
            sintoVoz.lang = "pt-BR";
            sintoVoz.rate = 1.05;
            window.speechSynthesis.speak(sintoVoz);
        }
    }

    function pararLeitura() {
        window.speechSynthesis.cancel();
    }

    function resetarAcessibilidade() {
        pararLeitura();
        localStorage.removeItem("fontScale");
        localStorage.removeItem("darkMode");
        localStorage.removeItem("contraste");
        document.body.classList.remove("dark-mode", "alto-contraste");
        document.documentElement.style.setProperty("--font-scale", "1");
    }
</script>

<script>
    // Gerenciador do Painel
    const accessBtn = document.getElementById("accessibility-toggle");
    const accessPanel = document.getElementById("accessibility-panel");

    if (accessBtn && accessPanel) {
        accessBtn.addEventListener("click", () => {
            accessPanel.classList.toggle("active");
        });
    }

    // Carregamento de Estados Salvos
    document.addEventListener("DOMContentLoaded", () => {
        let escala = localStorage.getItem("fontScale") || "1";
        document.documentElement.style.setProperty("--font-scale", escala);

        if (localStorage.getItem("darkMode") === "true") {
            document.body.classList.add("dark-mode");
        }
        if (localStorage.getItem("contraste") === "true") {
            document.body.classList.add("alto-contraste");
        }
    });

    // Modificação Numérica Uniforme para a Propriedade Zoom
    function alterarFonte(valor) {
        let atual = parseFloat(getComputedStyle(document.documentElement).getPropertyValue("--font-scale")) || 1;
        atual += valor;
        if (atual < 0.7) atual = 0.7;
        if (atual > 1.7) atual = 1.7;

        atual = parseFloat(atual.toFixed(2));
        document.documentElement.style.setProperty("--font-scale", atual);
        localStorage.setItem("fontScale", atual);
    }

    function toggleDark() {
        document.body.classList.toggle("dark-mode");
        localStorage.setItem("darkMode", document.body.classList.contains("dark-mode"));
    }

    function toggleContraste() {
        document.body.classList.toggle("alto-contraste");
        localStorage.setItem("contraste", document.body.classList.contains("alto-contraste"));
    }

    function lerPagina() {
        speechSynthesis.cancel();
        const texto = document.body.innerText;
        const fala = new SpeechSynthesisUtterance(texto);
        fala.lang = "pt-BR";
        fala.rate = 1;
        speechSynthesis.speak(fala);
    }

    function pararLeitura() {
        speechSynthesis.cancel();
    }

    function resetarAcessibilidade() {
        pararLeitura();
        localStorage.removeItem("fontScale");
        localStorage.removeItem("darkMode");
        localStorage.removeItem("contraste");
        document.body.classList.remove("dark-mode", "alto-contraste");
        document.documentElement.style.setProperty("--font-scale", "1");
    }
</script>
</body>

</html>