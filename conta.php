<?php
// session_start();
$usuario = [
    "nome" => "Administrador do Sistema",
    "usuario" => "admin_vapn",
    "email" => "admin@vapnsistemas.com.br",
    "telefone" => "(19) 99999-9999",
    "tipo" => "Super Administrador",
    "status" => "Ativo"
];

$empresa = [
    "nome" => "VAPN Transportes Logística LTDA",
    "cnpj" => "12.345.678/0001-99",
    "plano" => "Plano Enterprise"
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil e Conta | VAPN Sistemas</title>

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

        /* PERFIL HEADER */
        .profile-header {
            background: #fff;
            border-radius: 24px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .avatar-box {
            width: 100px; height: 100px;
            background: var(--primary-color);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 3rem; font-weight: 700;
        }

        /* INFO CARDS */
        .info-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            height: 100%;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .data-field { margin-bottom: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
        .data-field:last-child { border: none; }
        .data-label { display: block; font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; }
        .data-value { display: block; font-size: 0.95rem; font-weight: 600; color: #1e293b; margin-top: 2px; }

        /* BOTÕES */
        .btn-edit {
            background-color: #f1f5f9;
            color: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        .btn-edit:hover { background: var(--primary-color); color: #fff; }

        .btn-outline-custom {
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-weight: 600;
            padding: 10px;
            border-radius: 12px;
            transition: 0.2s;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-outline-custom:hover { border-color: var(--primary-color); color: var(--primary-color); background: #f8fafc; }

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
        
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="configuracoes.php">Configurações</a></li>
                    <li class="breadcrumb-item active">Dados da Conta</li>
                </ol>
            </nav>
            <h3 class="fw-bold m-0">Meu Perfil e Conta</h3>
        </div>

        <!-- PERFIL HEADER -->
        <div class="profile-header">
            <div class="avatar-box">
                <?= substr($usuario['nome'], 0, 1) ?>
            </div>
            <div class="flex-grow-1">
                <h4 class="fw-800 m-0"><?= $usuario['nome'] ?></h4>
                <p class="text-muted m-0"><i class="bi bi-envelope me-2"></i><?= $usuario['email'] ?></p>
                <div class="mt-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        <i class="bi bi-award-fill me-1"></i> <?= $empresa['plano'] ?>
                    </span>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill ms-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Conta Verificada
                    </span>
                </div>
            </div>
            <div>
                <button class="btn-edit"><i class="bi bi-camera me-2"></i>Alterar Foto</button>
            </div>
        </div>

        <div class="row g-4">
            
            <!-- DADOS PESSOAIS -->
            <div class="col-md-7">
                <div class="info-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="section-title"><i class="bi bi-person-fill"></i> Informações Pessoais</div>
                        <button class="btn-edit"><i class="bi bi-pencil-square me-2"></i>Editar</button>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="data-field">
                                <span class="data-label">Nome Completo</span>
                                <span class="data-value"><?= $usuario['nome'] ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-field">
                                <span class="data-label">Identificador (ID)</span>
                                <span class="data-value">@<?= $usuario['usuario'] ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-field">
                                <span class="data-label">E-mail Principal</span>
                                <span class="data-value"><?= $usuario['email'] ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="data-field">
                                <span class="data-label">Telefone de Contato</span>
                                <span class="data-value"><?= $usuario['telefone'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DADOS DA EMPRESA -->
            <div class="col-md-5">
                <div class="info-card">
                    <div class="section-title"><i class="bi bi-building-fill"></i> Vínculo Empresarial</div>
                    
                    <div class="data-field">
                        <span class="data-label">Razão Social</span>
                        <span class="data-value"><?= $empresa['nome'] ?></span>
                    </div>
                    <div class="data-field">
                        <span class="data-label">CNPJ Matriz</span>
                        <span class="data-value"><?= $empresa['cnpj'] ?></span>
                    </div>
                    <div class="data-field">
                        <span class="data-label">Plano Ativo</span>
                        <span class="data-value text-primary fw-bold"><?= $empresa['plano'] ?></span>
                    </div>
                </div>
            </div>

            <!-- ACESSO E SEGURANÇA -->
            <div class="col-md-12">
                <div class="info-card">
                    <div class="section-title"><i class="bi bi-shield-lock-fill"></i> Segurança e Acesso</div>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <button class="btn btn-outline-custom w-100">
                                <i class="bi bi-key"></i>
                                <span>Alterar Senha de Acesso</span>
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-custom w-100">
                                <i class="bi bi-envelope-at"></i>
                                <span>Atualizar E-mail de Recuperação</span>
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-custom w-100">
                                <i class="bi bi-phone-vibrate"></i>
                                <span>Autenticação em Dois Fatores</span>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-4 d-flex align-items-center gap-3">
                        <div class="text-success fs-4"><i class="bi bi-info-circle-fill"></i></div>
                        <div class="small">
                            Sua conta está marcada como <strong><?= $usuario['tipo'] ?></strong>. Isso concede a você acesso total a todos os módulos financeiros e operacionais do sistema VAPN.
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