<?php
// Mock de dados (Simulando banco de dados)
$motoristas = [
    ['nome' => 'Carlos Silva', 'cnh' => '123456789', 'tipo' => 'Van', 'status' => 'Ativo'],
    ['nome' => 'Ana Pereira', 'cnh' => '987654321', 'tipo' => 'Ônibus', 'status' => 'Ativo'],
    ['nome' => 'João Souza', 'cnh' => '456789123', 'tipo' => 'Van', 'status' => 'Em rota'],
    ['nome' => 'Marcos Lima', 'cnh' => '321654987', 'tipo' => 'Ônibus', 'status' => 'Folga'],
];

$totalMotoristas = count($motoristas);
$qtdVan = 2; // Valores estáticos para o exemplo do gráfico
$qtdOnibus = 2;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Motoristas | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        /* HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* CARDS DE RESUMO */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 54px; height: 54px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        /* TABELA MODERNA */
        .table-card {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            border: none;
        }
        .table thead th {
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            font-weight: 700;
            color: #64748b;
            border: none;
            padding: 15px;
        }
        .table tbody td {
            padding: 18px 15px;
            vertical-align: middle;
            color: #1e293b;
            font-weight: 500;
            border-bottom: 1px solid #f1f5f9;
        }

        /* BADGES */
        .badge-van { background: #eef2ff; color: #4f46e5; }
        .badge-bus { background: #fffbeb; color: #d97706; }
        .badge-status { font-size: 0.75rem; padding: 5px 10px; border-radius: 6px; }

        /* BOTÃO DE AÇÃO */
        .btn-action {
            width: 34px; height: 34px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px; transition: 0.2s; border: 1px solid #e2e8f0;
            color: #64748b; background: #fff;
        }
        .btn-action:hover { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
        .btn-delete:hover { background: #ef4444; border-color: #ef4444; }

        .search-box {
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 300px;
        }
        .search-box input { border: none; outline: none; width: 100%; font-size: 0.9rem; }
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
            <a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="g_motoristas.php" class="active"><i class="bi bi-person-badge-fill"></i> Motoristas</a>
            <a href="g_clientes.php"><i class="bi bi-people-fill"></i> Clientes</a>
            <a href="g_empresas.php"><i class="bi bi-building-fill"></i> Empresas</a>
            <a href="mapa.php"><i class="bi bi-geo-alt-fill"></i> Mapa Live</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h3 class="fw-bold m-0">Gerenciar Motoristas</h3>
                <p class="text-muted small">Controle e distribuição da frota ativa</p>
            </div>
            <a href="cadastro.php" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background: var(--primary-color); border: none;">
                <i class="bi bi-plus-lg me-2"></i>Novo Motorista
            </a>
        </div>

        <!-- INDICADORES -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold">Total</small>
                        <h4 class="fw-bold m-0"><?= $totalMotoristas ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #ecfdf5; color: #10b981;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold">Ativos</small>
                        <h4 class="fw-bold m-0">24</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card py-3 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold">Distribuição por Veículo</small>
                        <div class="d-flex gap-3 mt-1">
                            <span class="small"><i class="bi bi-circle-fill text-primary" style="font-size: 8px;"></i> Vans: <?= $qtdVan ?></span>
                            <span class="small"><i class="bi bi-circle-fill text-warning" style="font-size: 8px;"></i> Ônibus: <?= $qtdOnibus ?></span>
                        </div>
                    </div>
                    <div style="width: 60px; height: 60px;">
                        <canvas id="graficoMotoristas"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABELA -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Lista de Condutores</h5>
                <div class="search-box">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" placeholder="Buscar motorista...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Motorista</th>
                            <th>Registro CNH</th>
                            <th>Veículo</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($motoristas as $m): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <i class="bi bi-person text-secondary"></i>
                                    </div>
                                    <?= $m['nome'] ?>
                                </div>
                            </td>
                            <td class="text-secondary"><?= $m['cnh'] ?></td>
                            <td>
                                <span class="badge badge-status <?= ($m['tipo'] == 'Van') ? 'badge-van' : 'badge-bus' ?>">
                                    <i class="bi <?= ($m['tipo'] == 'Van') ? 'bi-truck' : 'bi-bus-front' ?> me-1"></i>
                                    <?= $m['tipo'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark badge-status border">
                                    <?= $m['status'] ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn-action" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                <a href="#" class="btn-action btn-delete" title="Excluir"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
const ctx = document.getElementById('graficoMotoristas');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Vans', 'Ônibus'],
        datasets: [{
            data: [<?= $qtdVan ?>, <?= $qtdOnibus ?>],
            backgroundColor: ['#4f46e5', '#f59e0b'],
            borderWidth: 0,
            cutout: '70%'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});
</script>
</body>
</html>