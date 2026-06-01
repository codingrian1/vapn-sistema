<?php
$motoristas = [
    ['nome' => 'Carlos Silva', 'cnh' => '123456789', 'tipo' => 'Van'],
    ['nome' => 'Ana Pereira', 'cnh' => '987654321', 'tipo' => 'Ônibus'],
    ['nome' => 'João Souza', 'cnh' => '456789123', 'tipo' => 'Van'],
    ['nome' => 'Marcos Lima', 'cnh' => '321654987', 'tipo' => 'Ônibus'],
];

$totalMotoristas = count($motoristas);

$qtdVan = 0;
$qtdOnibus = 0;

foreach ($motoristas as $m) {
    if ($m['tipo'] === 'Van') {
        $qtdVan++;
    } elseif ($m['tipo'] === 'Ônibus') {
        $qtdOnibus++;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Gerenciar Motoristas | VAPN</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --darkblue: #0016dc;
        }

        body {
            background-color: #fff;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #eaeaea;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            color: var(--darkblue);
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #f4f6f9;
        }

        .content {
            padding: 30px;
            width: 100%;
            color: var(--darkblue);
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
            border: none;
        }

         .logo {
            display: block;
            margin: 20px auto 25px;
            max-width: 130px;
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <img src="img/vapn-logo.png" alt="vapn-logo" class="logo">
        <nav class="mt-4">
            <a href="master.php"><i class="bi bi-house"></i> Paínel Master</a>
            <a href="#"><i class="bi bi-truck"></i> Motoristas</a>
            <a href="login.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </nav>
    </aside>

    <!-- CONTEÚDO -->
    <main class="content">

        <h3 class="mb-4">Gerenciamento de Motoristas</h3>

        <!-- RESUMO -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h5>Total de Motoristas</h5>
                    <h2 class="fw-bold"><?= $totalMotoristas ?></h2>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4 d-flex align-items-center">
                    <div style="max-width: 320px; width: 100%;">
                         <canvas id="graficoMotoristas"></canvas>
             </div>
    </div>
</div>

        </div>

        <!-- TABELA -->
        <div class="card p-4">
            <h5 class="mb-3">Lista de Motoristas</h5>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CNH</th>
                        <th>Tipo de Veículo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($motoristas as $m): ?>
                    <tr>
                        <td><?= $m['nome'] ?></td>
                        <td><?= $m['cnh'] ?></td>
                        <td><?= $m['tipo'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">Visualizar</button>
                            <button class="btn btn-sm btn-outline-danger">Excluir</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<script>

const ctx = document.getElementById('graficoMotoristas');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Vans', 'Ônibus'],
        datasets: [{
            data: [<?= $qtdVan ?>, <?= $qtdOnibus ?>],
            backgroundColor: [
                '#0016dc',
                '#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
<script>
// CARREGAR MODO ESCURO EM TODAS AS TELAS
if (localStorage.getItem("darkMode") === "on") {
    document.body.classList.add("dark-mode");
}
</script>
</body>
</html>
