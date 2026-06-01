<?php
require_once "verifica_master.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Painel Master | VAPN Sistemas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --darkblue:#0016dc; }
        body { background-image: linear-gradient(black, darkblue); }
        .sidebar {
            width:260px;
            min-height:100vh;
            background-image: linear-gradient(darkblue, black);
            
        }

        .logo {
            display: block;
            margin: 20px auto 25px;
            max-width: 130px;
        }


        .sidebar a {
            display:flex;
            gap:10px;
            padding:14px 20px;
            color:#fff;
            text-decoration:none;
        }

        .sidebar a:hover { background:#fff; }

        .content {
            padding:40px;
            width:100%;
            color:#fff;
        }

        .card-master {
            border:none;
            border-radius:14px;
            box-shadow:0 6px 18px rgba(255, 255, 255, 0.08);
        }

        .card-master i {
            font-size:32px;
            color:var(--darkblue);
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR MASTER -->
    <aside class="sidebar">
        <img src="img/G.png" alt="vapn-logo" class="logo">
        <nav class="mt-4">
            <a href="usuarios.php"><i class="bi bi-people"></i> Usuários</a>
            <a href="g_empresas.php"><i class="bi bi-building"></i> Empresas</a>
            <a href="m_motoristas.php"><i class="bi bi-person-badge"></i> Motoristas</a>
            <a href="financas.php"><i class="bi bi-currency-dollar"></i> Finanças Global</a>
            <a href="preferencias.php"><i class="bi bi-sliders"></i> Configurações do Sistema</a>
            <a href="login.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </nav>
    </aside>

    <!-- CONTEÚDO -->
    <main class="content">

        <h2>Painel Master</h2>
        <p class="text-muted mb-4">
            Controle total do sistema VAPN.
        </p>

        <div class="row g-4">

            <div class="col-md-4">
                <a href="usuarios.php" class="card card-master p-4">
                    <i class="bi bi-people"></i>
                    <h5 class="mt-3">Gerenciar Usuários</h5>
                    <p class="text-muted">Criar, editar, bloquear e excluir contas.</p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="g_empresas.php" class="card card-master p-4">
                    <i class="bi bi-building"></i>
                    <h5 class="mt-3">Empresas</h5>
                    <p class="text-muted">Todas as empresas cadastradas.</p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="m_motoristas.php" class="card card-master p-4">
                    <i class="bi bi-person-badge"></i>
                    <h5 class="mt-3">Motoristas</h5>
                    <p class="text-muted">Controle geral de motoristas.</p>
                </a>
            </div>

        </div>

    </main>

</div>

</body>
</html>
