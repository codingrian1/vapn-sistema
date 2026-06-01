<?php
// Mock de dados (Simulando banco de dados)
$clientes = [
    ['responsavel' => 'Maria Silva', 'filhos' => 1, 'bairro' => 'Centro', 'status' => 'Adimplente'],
    ['responsavel' => 'João Pereira', 'filhos' => 2, 'bairro' => 'Jardim', 'status' => 'Adimplente'],
    ['responsavel' => 'Ana Costa', 'filhos' => 1, 'bairro' => 'Centro', 'status' => 'Atraso'],
    ['responsavel' => 'Carlos Lima', 'filhos' => 3, 'bairro' => 'Zona Sul', 'status' => 'Adimplente'],
    ['responsavel' => 'Fernanda Souza', 'filhos' => 2, 'bairro' => 'Jardim', 'status' => 'Adimplente'],
    ['responsavel' => 'Ricardo Alves', 'filhos' => 1, 'bairro' => 'Zona Sul', 'status' => 'Adimplente'],
];

$totalClientes = count($clientes);
$umFilho = 3; 
$maisFilhos = 3;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Clientes | VAPN Sistemas</title>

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

        /* CARDS DE ESTATÍSTICA */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
        }

        /* TABELA */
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

        /* ESTILOS ESPECÍFICOS */
        .badge-bairro {
            background: #f1f5f9;
            color: #475569;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
        }
        .avatar-client {
            width: 35px; height: 35px;
            background: #eef2ff;
            color: var(--primary-color);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.8rem;
        }

        .btn-group-actions .btn {
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            transition: 0.2s;
        }
        .btn-group-actions .btn:hover {
            background: var(--primary-color);
            color: #fff;
            border-color: var(--primary-color);
        }
        .btn-group-actions .btn-danger:hover { background: #ef4444; border-color: #ef4444; }

        .search-bar {
            max-width: 300px;
            position: relative;
        }
        .search-bar i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .search-bar input { padding-left: 35px; border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 0.85rem; }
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
            <a href="g_motoristas.php"><i class="bi bi-person-badge-fill"></i> Motoristas</a>
            <a href="g_clientes.php" class="active"><i class="bi bi-people-fill"></i> Clientes</a>
            <a href="g_empresas.php"><i class="bi bi-building-fill"></i> Empresas</a>
            <a href="mapa.php"><i class="bi bi-geo-alt-fill"></i> Mapa Live</a>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        <div class="page-header">
            <div>
                <h3 class="fw-bold m-0 text-dark">Gerenciar Clientes</h3>
                <p class="text-muted small">Administração de contratos e alunos</p>
            </div>
            <a href="c_cadastro.php" class="btn btn-primary px-4 py-2 rounded-3 fw-bold shadow-sm" style="background: var(--primary-color); border: none;">
                <i class="bi bi-person-plus-fill me-2"></i>Novo Cliente
            </a>
        </div>

        <!-- DASHBOARD DE CLIENTES -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block fw-medium">Total de Famílias</small>
                        <h4 class="fw-bold m-0"><?= $totalClientes ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff7ed; color: #f97316;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block fw-medium">Total de Alunos</small>
                        <h4 class="fw-bold m-0">42</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block fw-medium">Volume de Alunos p/ Família</small>
                        <div class="d-flex gap-3 mt-1">
                            <span class="small fw-medium"><i class="bi bi-circle-fill text-primary" style="font-size: 8px;"></i> 1 Filho: <?= $umFilho ?></span>
                            <span class="small fw-medium"><i class="bi bi-circle-fill text-secondary" style="font-size: 8px;"></i> 2+ Filhos: <?= $maisFilhos ?></span>
                        </div>
                    </div>
                    <div style="width: 70px; height: 70px;">
                        <canvas id="graficoClientes"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- LISTA DE CLIENTES -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Base de Clientes Ativos</h5>
                <div class="search-bar">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control" placeholder="Buscar responsável...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Responsável</th>
                            <th class="text-center">Alunos</th>
                            <th>Bairro / Região</th>
                            <th>Status Financeiro</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-client">
                                        <?= substr($c['responsavel'], 0, 1) ?>
                                    </div>
                                    <span class="fw-semibold"><?= $c['responsavel'] ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-primary border rounded-pill px-3">
                                    <?= $c['filhos'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-bairro">
                                    <i class="bi bi-geo-alt me-1"></i> <?= $c['bairro'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle <?= $c['status'] == 'Atraso' ? 'bg-danger' : 'bg-success' ?>" style="width: 8px; height: 8px;"></div>
                                    <span class="small fw-medium"><?= $c['status'] ?></span>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-actions">
                                    <button class="btn btn-sm" title="Ver Detalhes"><i class="bi bi-eye"></i></button>
                                    <button class="btn btn-sm" title="Editar"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-danger" title="Excluir"><i class="bi bi-trash"></i></button>
                                </div>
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
const ctx = document.getElementById('graficoClientes').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['1 Filho', '2+ Filhos'],
        datasets: [{
            data: [<?= $umFilho ?>, <?= $maisFilhos ?>],
            backgroundColor: ['#4f46e5', '#cbd5e1'],
            borderWidth: 0,
            weight: 0.5
        }]
    },
    options: {
        cutout: '75%',
        plugins: { legend: { display: false } },
        maintainAspectRatio: false
    }
});
</script>
</body>
</html>