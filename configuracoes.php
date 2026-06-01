<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: #1e293b;
            margin: 0;
            transition: all 0.3s ease;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* SIDEBAR (Padronizada) */
        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar .logo-box { padding: 30px; text-align: center; }
        .sidebar .logo-box img { max-width: 120px; filter: brightness(0) invert(1); }
        .sidebar a {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 25px; color: #94a3b8; text-decoration: none;
            font-weight: 500; transition: 0.2s;
        }
        .sidebar a:hover, .sidebar .active { color: #fff; background: rgba(255,255,255,0.1); }
        .sidebar .active { border-right: 4px solid var(--primary-color); color: #fff; }

        /* CONTEÚDO */
        .main-content { flex: 1; padding: 40px; }

        /* CARDS DE CONFIGURAÇÃO */
        .config-card {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1.5px solid transparent;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .config-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.08);
        }

        .icon-box {
            width: 54px;
            height: 54px;
            background: #f1f5f9;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .config-card:hover .icon-box {
            background: var(--primary-color);
            color: #fff;
        }

        .config-card h5 { font-weight: 700; color: #0f172a; margin-bottom: 10px; }
        .config-card p { font-size: 0.85rem; color: #64748b; line-height: 1.5; margin: 0; }

        /* MODO ESCURO TOGGLE NO CARD */
        .theme-switch {
            background: #f1f5f9;
            padding: 4px;
            border-radius: 12px;
            display: flex;
            gap: 5px;
            margin-top: 15px;
        }
        .theme-btn {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: 0.2s;
        }
        .theme-btn.active { background: #fff; color: var(--primary-color); box-shadow: 0 2px 4px rgba(0,0,0,0.05); }

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar span { display: none; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo-box">
            <img src="img/vapn-logo.png" alt="Logo">
        </div>
        <nav>
            <a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span></a>
            <a href="g_motoristas.php"><i class="bi bi-person-badge-fill"></i> <span>Motoristas</span></a>
            <a href="g_clientes.php"><i class="bi bi-people-fill"></i> <span>Clientes</span></a>
            <a href="financas.php"><i class="bi bi-cash-stack"></i> <span>Finanças</span></a>
            <a href="configuracoes.php" class="active"><i class="bi bi-sliders"></i> <span>Configurações</span></a>
            <a href="login.php" class="mt-5"><i class="bi bi-box-arrow-right"></i> <span>Sair</span></a>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        
        <div class="mb-5">
            <h3 class="fw-bold m-0">Preferências do Sistema</h3>
            <p class="text-muted">Personalize sua experiência e gerencie a segurança da sua conta.</p>
        </div>

        <div class="row g-4">

            <!-- CONTA -->
            <div class="col-md-4">
                <a href="conta.php" class="config-card">
                    <div class="icon-box"><i class="bi bi-person-circle"></i></div>
                    <h5>Dados da Conta</h5>
                    <p>Gerencie o perfil da sua empresa, CNPJ, plano de assinatura e faturamento mensal.</p>
                </a>
            </div>

            <!-- SEGURANÇA -->
            <div class="col-md-4">
                <a href="seguranca.php" class="config-card">
                    <div class="icon-box"><i class="bi bi-shield-lock"></i></div>
                    <h5>Segurança</h5>
                    <p>Altere sua senha de acesso, ative autenticação em duas etapas e veja log de acessos.</p>
                </a>
            </div>

            <!-- TEMA / ACESSIBILIDADE -->
            <div class="col-md-4">
                <div class="config-card">
                    <div class="icon-box"><i class="bi bi-palette-fill"></i></div>
                    <h5>Interface e Tema</h5>
                    <p>Escolha a aparência do seu sistema para reduzir a fadiga visual durante o trabalho.</p>
                    
                    <div class="theme-switch">
                        <button class="theme-btn active" id="lightBtn" onclick="setTheme('light')"><i class="bi bi-sun-fill me-1"></i> Light</button>
                        <button class="theme-btn" id="darkBtn" onclick="setTheme('dark')"><i class="bi bi-moon-stars-fill me-1"></i> Dark</button>
                    </div>
                </div>
            </div>

            <!-- NOTIFICAÇÕES -->
            <div class="col-md-4">
                <a href="notificacoes.php" class="config-card">
                    <div class="icon-box"><i class="bi bi-bell-fill"></i></div>
                    <h5>Notificações</h5>
                    <p>Defina quais alertas você deseja receber por e-mail ou via sistema sobre a frota.</p>
                </a>
            </div>

            <!-- IDIOMA -->
            <div class="col-md-4">
                <a href="idioma.php" class="config-card">
                    <div class="icon-box"><i class="bi bi-translate"></i></div>
                    <h5>Idioma e Região</h5>
                    <p>Ajuste o fuso horário para os relatórios do mapa e a moeda padrão de cobrança.</p>
                </a>
            </div>

            <!-- LOGS DO SISTEMA -->
            <div class="col-md-4">
                <a href="logs.php" class="config-card">
                    <div class="icon-box"><i class="bi bi-terminal-fill"></i></div>
                    <h5>Auditoria de Logs</h5>
                    <p>Visualize todas as alterações feitas no sistema para maior controle operacional.</p>
                </a>
            </div>

        </div>

        <footer class="mt-5 text-center text-muted small">
            VAPN Sistemas &copy; <?php echo date('Y'); ?> | Versão 2.5.1
        </footer>
    </main>
</div>

<script>
// LÓGICA DE MODO ESCURO REALISTA
function setTheme(mode) {
    const lightBtn = document.getElementById('lightBtn');
    const darkBtn = document.getElementById('darkBtn');

    if (mode === 'dark') {
        document.body.classList.add('dark-mode');
        localStorage.setItem("darkMode", "on");
        darkBtn.classList.add('active');
        lightBtn.classList.remove('active');
    } else {
        document.body.classList.remove('dark-mode');
        localStorage.setItem("darkMode", "off");
        lightBtn.classList.add('active');
        darkBtn.classList.remove('active');
    }
}

// Inicializar tema conforme preferência salva
if (localStorage.getItem("darkMode") === "on") {
    setTheme('dark');
}
</script>

</body>
</html>