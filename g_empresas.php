<?php
// Mock de dados (Simulando banco de dados)
$empresas = [
    ['nome' => 'Transportes Alfa', 'cnpj' => '12.345.678/0001-90', 'cidade' => 'São Paulo', 'responsavel' => 'João Silva', 'status' => 'Ativo'],
    ['nome' => 'Logística Beta', 'cnpj' => '98.765.432/0001-11', 'cidade' => 'Campinas', 'responsavel' => 'Ana Costa', 'status' => 'Ativo'],
    ['nome' => 'Escola Delta', 'cnpj' => '45.678.123/0001-00', 'cidade' => 'São Paulo', 'responsavel' => 'Ricardo M.', 'status' => 'Pendente'],
];

$totalEmpresas = count($empresas);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Empresas | VAPN Sistemas</title>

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

        /* CARDS E INDICADORES */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            background: #f1f5f9;
            color: var(--primary-color);
        }

        /* TABELA E GRÁFICO */
        .table-card, .chart-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            border: none;
        }

        .table thead th {
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            font-weight: 700;
            color: #64748b;
            padding: 15px;
            border: none;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        /* BADGES */
        .badge-city {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
        }

        /* BOTÕES DE AÇÃO */
        .btn-action {
            width: 32px; height: 32px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px; border: 1px solid #e2e8f0;
            color: #64748b; background: #fff; transition: 0.2s;
        }
        .btn-action:hover { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }

        .search-bar {
            max-width: 350px;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-bar input { border: none; outline: none; width: 100%; font-size: 0.85rem; }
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
            <a href="g_empresas.php" class="active"><i class="bi bi-building-fill"></i> <span>Empresas</span></a>
            <a href="mapa.php"><i class="bi bi-geo-alt-fill"></i> <span>Mapa Live</span></a>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        <div class="page-header">
            <div>
                <h3 class="fw-bold m-0 text-dark">Gerenciar Empresas</h3>
                <p class="text-muted small">Administração de parceiros e faturamento B2B</p>
            </div>
            <a href="c_empresas.php" class="btn btn-primary px-4 py-2 rounded-3 fw-bold shadow-sm" style="background: var(--primary-color); border: none;">
                <i class="bi bi-building-add me-2"></i>Nova Empresa
            </a>
        </div>

        <!-- INDICADORES RÁPIDOS -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-buildings"></i></div>
                    <div>
                        <small class="text-muted d-block fw-medium">Total Parceiros</small>
                        <h4 class="fw-bold m-0"><?= $totalEmpresas ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="color: #10b981; background: #ecfdf5;"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <small class="text-muted d-block fw-medium">Ativas</small>
                        <h4 class="fw-bold m-0">12</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="color: #f59e0b; background: #fffbeb;"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <small class="text-muted d-block fw-medium">Cidades Atendidas</small>
                        <h4 class="fw-bold m-0">05</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- TABELA DE EMPRESAS -->
            <div class="col-lg-8">
                <div class="table-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Empresas Parceiras</h5>
                        <div class="search-bar">
                            <i class="bi bi-search text-muted"></i>
                            <input type="text" placeholder="Buscar por nome ou CNPJ...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Empresa</th>
                                    <th>Documento</th>
                                    <th>Cidade</th>
                                    <th>Responsável</th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($empresas as $e): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; font-size: 1.2rem;">
                                                <i class="bi bi-building"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold"><?= $e['nome'] ?></div>
                                                <div class="text-muted" style="font-size: 0.75rem;"><?= $e['status'] ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-secondary small"><?= $e['cnpj'] ?></td>
                                    <td><span class="badge-city"><?= $e['cidade'] ?></span></td>
                                    <td class="fw-medium"><?= $e['responsavel'] ?></td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <button class="btn-action" title="Editar"><i class="bi bi-pencil"></i></button>
                                            <button class="btn-action" title="Excluir"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- GRÁFICO GEOGRÁFICO -->
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5 class="fw-bold mb-4">Alcance por Cidade</h5>
                    <div style="height: 250px; position: relative;">
                        <canvas id="graficoEmpresas"></canvas>
                    </div>
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small text-muted"><i class="bi bi-circle-fill text-primary me-2" style="font-size: 8px;"></i> São Paulo</span>
                            <span class="small fw-bold">50%</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small text-muted"><i class="bi bi-circle-fill text-info me-2" style="font-size: 8px;"></i> Campinas</span>
                            <span class="small fw-bold">30%</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="small text-muted"><i class="bi bi-circle-fill text-secondary me-2" style="font-size: 8px;"></i> Outros</span>
                            <span class="small fw-bold">20%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
const ctx = document.getElementById('graficoEmpresas').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['São Paulo', 'Campinas', 'Outros'],
        datasets: [{
            data: [5, 3, 2],
            backgroundColor: ['#4f46e5', '#0ea5e9', '#cbd5e1'],
            borderWidth: 0,
            hoverOffset: 10
        }]
    },
    options: {
        cutout: '80%',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
</body>
</html>