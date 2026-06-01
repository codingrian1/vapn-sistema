<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Inicial | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --primary-color: #4f46e5;
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-main);
            margin: 0;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            color: #94a3b8;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar .logo-box { padding: 30px 20px; text-align: center; }
        .sidebar .logo-box img { max-width: 130px; filter: brightness(0) invert(1); }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar a:hover { color: #fff; background-color: rgba(255,255,255,0.05); }
        .sidebar .active-link { color: #fff; background-color: rgba(255,255,255,0.1); border-right: 4px solid var(--primary-color); }

        .submenu { background-color: rgba(0,0,0,0.2); }
        .submenu a { padding-left: 55px; font-size: 0.85rem; opacity: 0.8; }

        .logout-btn {
            margin: 30px 20px;
            padding: 10px;
            background: rgba(239, 68, 68, 0.1);
            color: #f87171 !important;
            border-radius: 12px;
            justify-content: center !important;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content { flex: 1; padding: 40px; }

        .top-bar {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* CARDS */
        .card-dash {
            background: #fff;
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .card-dash::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: var(--primary-color);
            opacity: 0;
            transition: 0.3s;
        }

        .card-dash:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        .card-dash:hover::before { opacity: 1; }

        .icon-box {
            width: 50px; height: 50px;
            background: #f1f5f9;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .card-dash h5 { font-weight: 700; color: #0f172a; margin-bottom: 10px; }
        .card-dash p { font-size: 0.9rem; color: #64748b; line-height: 1.5; }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar span, .sidebar i.ms-auto { display: none; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR ATUALIZADA -->
    <aside class="sidebar">
        <div class="logo-box">
            <img src="img/vapn-logo.png" alt="Logo">
        </div>

        <nav>
            <a href="dashboard.php" class="active-link">
                <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
            </a>

            <a data-bs-toggle="collapse" href="#menuMotoristas" role="button">
                <i class="bi bi-person-badge-fill"></i>
                <span>Motoristas</span>
                <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse submenu" id="menuMotoristas">
                <a href="cadastro.php">Novo Cadastro</a>
                <a href="g_motoristas.php">Gerenciar Todos</a>
            </div>

            <a data-bs-toggle="collapse" href="#menuClientes" role="button">
                <i class="bi bi-people-fill"></i>
                <span>Clientes</span>
                <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse submenu" id="menuClientes">
                <a href="c_cadastro.php">Novo Cliente</a>
                <a href="g_clientes.php">Gerenciar Lista</a>
            </div>

            <a data-bs-toggle="collapse" href="#menuEmpresas" role="button">
                <i class="bi bi-building-fill"></i>
                <span>Empresas</span>
                <i class="bi bi-chevron-down ms-auto small"></i>
            </a>
            <div class="collapse submenu" id="menuEmpresas">
                <a href="c_empresas.php">Nova Empresa</a>
                <a href="g_empresas.php">Gerenciar Lista</a>
            </div>

            <a href="financas.php"><i class="bi bi-cash-stack"></i> <span>Finanças</span></a>
            
            <!-- SUPORTE ADICIONADO NA SIDEBAR -->
            <a href="suporte.php"><i class="bi bi-headset"></i> <span>Suporte Técnico</span></a>
            
            <a href="configuracoes.php"><i class="bi bi-sliders"></i> <span>Configurações</span></a>

            <a href="login.php" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> <span>Sair do Sistema</span>
            </a>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        
        <div class="top-bar">
            <div>
                <h3 class="fw-bold m-0">Olá, Administrador 👋</h3>
                <p class="text-muted small">Gerencie sua frota de forma inteligente</p>
            </div>
            <div class="bg-white border rounded-pill p-1 px-3 d-flex align-items-center gap-2">
                <div class="bg-primary rounded-circle" style="width: 10px; height: 10px;"></div>
                <span class="small fw-bold">Operação Normal</span>
            </div>
        </div>

        <div class="row g-4">
            <!-- CARD MAPA -->
            <div class="col-md-4">
                <a href="mapa.php" class="text-decoration-none">
                    <div class="card-dash">
                        <div class="icon-box" style="color: #4f46e5; background: #eef2ff;">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5>Mapa ao Vivo</h5>
                        <p>Acompanhe sua frota em tempo real com monitoramento de rotas e velocidade.</p>
                    </div>
                </a>
            </div>

            <!-- CARD MOTORISTAS -->
            <div class="col-md-4">
                <a href="g_motoristas.php" class="text-decoration-none">
                    <div class="card-dash" style="--primary-color: #0ea5e9;">
                        <div class="icon-box" style="color: #0ea5e9; background: #f0f9ff;">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h5>Motoristas</h5>
                        <p>Gerencie documentos, escalas e o desempenho de todos os condutores.</p>
                    </div>
                </a>
            </div>

            <!-- CARD CLIENTES -->
            <div class="col-md-4">
                <a href="g_clientes.php" class="text-decoration-none">
                    <div class="card-dash" style="--primary-color: #8b5cf6;">
                        <div class="icon-box" style="color: #8b5cf6; background: #f5f3ff;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5>Clientes</h5>
                        <p>Controle de alunos, responsáveis e contratos ativos no seu transporte.</p>
                    </div>
                </a>
            </div>

            <!-- CARD FINANÇAS -->
            <div class="col-md-4">
                <a href="financas.php" class="text-decoration-none">
                    <div class="card-dash" style="--primary-color: #10b981;">
                        <div class="icon-box" style="color: #10b981; background: #ecfdf5;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h5>Finanças</h5>
                        <p>Fluxo de caixa, mensalidades atrasadas e relatórios de faturamento.</p>
                    </div>
                </a>
            </div>

            <!-- CARD EMPRESAS -->
            <div class="col-md-4">
                <a href="g_empresas.php" class="text-decoration-none">
                    <div class="card-dash" style="--primary-color: #f59e0b;">
                        <div class="icon-box" style="color: #f59e0b; background: #fffbeb;">
                            <i class="bi bi-building"></i>
                        </div>
                        <h5>Empresas</h5>
                        <p>Gerencie parcerias corporativas e contratos de transporte empresarial.</p>
                    </div>
                </a>
            </div>

            <!-- CARD SUPORTE ADICIONADO NO DASHBOARD -->
            <div class="col-md-4">
                <a href="suporte.php" class="text-decoration-none">
                    <div class="card-dash" style="--primary-color: #6366f1;">
                        <div class="icon-box" style="color: #6366f1; background: #eef2ff;">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h5>Suporte Técnico</h5>
                        <p>Precisa de ajuda? Abra um chamado ou entre em contato com nossa equipe.</p>
                    </div>
                </a>
            </div>

        </div>

        <footer class="mt-5 pt-4 border-top text-center text-muted small">
            VAPN Sistemas Logísticos &copy; <?php echo date('Y'); ?>
        </footer>

    </main>
</div>

</body>
</html>