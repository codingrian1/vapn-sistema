<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Financeira | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 e Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-color: #4f46e5;
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
            --success-color: #10b981;
            --danger-color: #ef4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: #1e293b;
            margin: 0;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* SIDEBAR */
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

        /* DICA DE OURO: BOTÕES COM ANIMAÇÃO E CLICÁVEIS */
        .btn-action-finance {
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease; /* Transição suave */
            text-decoration: none;
        }

        .btn-action-finance:hover {
            transform: translateY(-3px); /* Sobe levemente */
            box-shadow: 0 8px 15px rgba(0,0,0,0.1); /* Sombra suave */
            filter: brightness(1.1); /* Brilha levemente */
        }

        /* CARDS */
        .card-finance {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            height: 100%;
        }

        .stat-label { font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 1.5rem; font-weight: 800; display: block; margin-top: 5px; }

        .table-finance {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="wrapper">
    <aside class="sidebar">
        <div class="logo-box"><img src="img/vapn-logo.png" alt="Logo"></div>
        <nav>
            <a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span></a>
            <a href="g_motoristas.php"><i class="bi bi-person-badge-fill"></i> <span>Motoristas</span></a>
            <a href="g_clientes.php"><i class="bi bi-people-fill"></i> <span>Clientes</span></a>
            <a href="financas.php" class="active"><i class="bi bi-cash-stack"></i> <span>Finanças</span></a>
            <a href="login.php" class="mt-5"><i class="bi bi-box-arrow-right"></i> <span>Sair</span></a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="page-header d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold m-0">Gestão Financeira</h3>
                <p class="text-muted small">Acompanhamento de fluxo de caixa em tempo real</p>
            </div>
            
            <!-- BOTÕES DE AÇÃO LIGADOS -->
            <div class="d-flex gap-2">
                <a href="nova.receita.php" class="btn btn-success btn-action-finance">
                    <i class="bi bi-plus-circle"></i> Receita
                </a>
                <a href="nova.despesa.php" class="btn btn-danger btn-action-finance">
                    <i class="bi bi-dash-circle"></i> Despesa
                </a>
                <button onclick="window.print()" class="btn btn-light border btn-action-finance">
                    <i class="bi bi-file-earmark-pdf"></i> Exportar
                </button>
            </div>
        </div>

        <!-- INDICADORES -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card-finance border-start border-success border-4">
                    <span class="stat-label">Receita Mensal</span>
                    <span class="stat-value text-success">R$ 15.250,00</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-finance border-start border-danger border-4">
                    <span class="stat-label">Despesa Mensal</span>
                    <span class="stat-value text-danger">R$ 8.420,00</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-finance border-start border-primary border-4">
                    <span class="stat-label">Saldo Líquido</span>
                    <span class="stat-value text-primary">R$ 6.830,00</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-finance border-start border-warning border-4">
                    <span class="stat-label">Inadimplência</span>
                    <span class="stat-value text-warning">8.5%</span>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card-finance p-4" style="height: 350px;">
                    <h6 class="fw-bold mb-4">Fluxo de Caixa Mensal</h6>
                    <canvas id="graficoLinha"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-finance p-4" style="height: 350px;">
                    <h6 class="fw-bold mb-4">Despesas por Categoria</h6>
                    <canvas id="graficoDonut"></canvas>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Scripts dos gráficos simplificados para exemplo
new Chart(document.getElementById('graficoLinha'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai'],
        datasets: [{ label: 'Receita', data: [10, 15, 12, 18, 15], borderColor: '#10b981', tension: 0.4 }]
    },
    options: { maintainAspectRatio: false }
});

new Chart(document.getElementById('graficoDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Combustível', 'Manutenção'],
        datasets: [{ data: [60, 40], backgroundColor: ['#4f46e5', '#f59e0b'] }]
    },
    options: { cutout: '70%', maintainAspectRatio: false }
});
</script>
</body>
</html>