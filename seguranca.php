<?php
// session_start();
$usuario = [
    "ultimo_login" => "29/03/2026 às 16:20",
    "dispositivo" => "Windows / Chrome",
    "status" => "Protegido",
    "ip" => "177.45.122.90"
];

$sessoes = [
    ["local" => "Campinas - SP", "dispositivo" => "Chrome no Windows", "status" => "Ativa", "tipo" => "desktop"],
    ["local" => "São Paulo - SP", "dispositivo" => "App Mobile (Android)", "status" => "Encerrada", "tipo" => "mobile"]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Segurança e Acesso | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
            --danger-color: #ef4444;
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

        .breadcrumb { font-size: 0.85rem; margin-bottom: 20px; }
        .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }

        /* CARDS */
        .card-security {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            height: 100%;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-header i { font-size: 1.25rem; color: var(--primary-color); }
        .section-header h5 { margin: 0; font-weight: 700; font-size: 1rem; }

        /* FORMULÁRIO */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1.5px solid #e2e8f0;
            background-color: #f8fafc;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* TABELA DE SESSÕES */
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
            padding: 18px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* STATUS BADGES */
        .badge-active { background: #ecfdf5; color: #10b981; font-weight: 700; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem; }
        .badge-closed { background: #f1f5f9; color: #94a3b8; font-weight: 700; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem; }

        /* PROTECTION CARDS */
        .protection-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #f8fafc;
            border-radius: 16px;
            margin-bottom: 15px;
            border: 1px solid transparent;
            transition: 0.2s;
        }
        .protection-item:hover { border-color: var(--primary-color); background: #fff; }

        .btn-update {
            background-color: var(--primary-color);
            color: #fff; border: none; border-radius: 12px;
            padding: 12px 30px; font-weight: 700; transition: 0.3s;
        }
        .btn-update:hover { background: #4338ca; transform: translateY(-2px); box-shadow: 0 10px 15px rgba(79, 70, 229, 0.3); }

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
        
        <div class="mb-4 d-flex justify-content-between align-items-end">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="configuracoes.php">Configurações</a></li>
                        <li class="breadcrumb-item active">Segurança</li>
                    </ol>
                </nav>
                <h3 class="fw-bold m-0 text-dark">Segurança e Privacidade</h3>
            </div>
            <div class="text-success small fw-bold"><i class="bi bi-shield-fill-check me-1"></i> Sua conta está protegida</div>
        </div>

        <div class="row g-4">
            
            <!-- ALTERAR SENHA -->
            <div class="col-md-7">
                <div class="card-security">
                    <div class="section-header">
                        <i class="bi bi-key-fill"></i>
                        <h5>Alteração de Senha de Acesso</h5>
                    </div>
                    
                    <form>
                        <div class="mb-4">
                            <label class="form-label">Senha Atual</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Nova Senha</label>
                                <input type="password" class="form-control" placeholder="Mínimo 8 caracteres">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Confirmar Nova Senha</label>
                                <input type="password" class="form-control" placeholder="Repita a nova senha">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-update w-100 mt-2">Salvar Nova Senha</button>
                    </form>
                </div>
            </div>

            <!-- STATUS RESUMO -->
            <div class="col-md-5">
                <div class="card-security">
                    <div class="section-header">
                        <i class="bi bi-activity"></i>
                        <h5>Atividade Recente</h5>
                    </div>
                    
                    <div class="p-3 bg-light rounded-4 mb-4">
                        <small class="text-muted d-block mb-1 fw-bold text-uppercase" style="font-size: 0.65rem;">Último acesso detectado</small>
                        <div class="d-flex align-items-center gap-3">
                            <div class="fs-2 text-primary"><i class="bi bi-laptop"></i></div>
                            <div>
                                <span class="d-block fw-bold"><?= $usuario['ultimo_login'] ?></span>
                                <span class="small text-muted"><?= $usuario['dispositivo'] ?> • IP: <?= $usuario['ip'] ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning border-0 rounded-4 p-3 small mb-0">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Recomendamos trocar sua senha a cada 90 dias para manter a integridade dos dados da sua frota.
                    </div>
                </div>
            </div>

            <!-- SESSÕES ATIVAS -->
            <div class="col-12">
                <div class="card-security">
                    <div class="section-header">
                        <i class="bi bi-broadcast-pin"></i>
                        <h5>Sessões e Dispositivos Conectados</h5>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Dispositivo / Navegador</th>
                                    <th>Localização Est.</th>
                                    <th>Status</th>
                                    <th class="text-end">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($sessoes as $s): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-<?= ($s['tipo'] == 'desktop') ? 'display' : 'phone' ?>"></i>
                                            </div>
                                            <span class="fw-semibold text-dark"><?= $s['dispositivo'] ?></span>
                                        </div>
                                    </td>
                                    <td><span class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?= $s['local'] ?></span></td>
                                    <td>
                                        <span class="badge <?= ($s['status'] == 'Ativa') ? 'badge-active' : 'badge-closed' ?>">
                                            <?= $s['status'] ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-danger px-3 rounded-pill fw-bold">
                                            Encerrar Sessão
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- OPÇÕES AVANÇADAS -->
            <div class="col-12">
                <div class="card-security">
                    <div class="section-header">
                        <i class="bi bi-shield-lock-fill"></i>
                        <h5>Configurações Avançadas de Proteção</h5>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="protection-item">
                                <div>
                                    <h6 class="fw-bold mb-1">Autenticação em Dois Fatores (2FA)</h6>
                                    <p class="text-muted small mb-0">Adiciona uma camada extra de segurança ao seu login.</p>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" style="width: 2.5rem; height: 1.25rem;">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="protection-item">
                                <div>
                                    <h6 class="fw-bold mb-1">Bloqueio Automático por Inatividade</h6>
                                    <p class="text-muted small mb-0">Desloga automaticamente após 15 minutos sem uso.</p>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked style="width: 2.5rem; height: 1.25rem;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <footer class="mt-5 text-center text-muted small">
            VAPN Sistemas Logísticos &copy; <?php echo date('Y'); ?>
        </footer>
    </main>
</div>

</body>
</html>