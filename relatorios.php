<?php
$relatorios = [
    ['tipo' => 'PDF', 'descricao' => 'Relatório Mensal', 'data' => '2026-03-01', 'status' => 'Emitido'],
    ['tipo' => 'Boleto', 'descricao' => 'Mensalidade João', 'data' => '2026-03-05', 'status' => 'Pendente'],
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatórios | VAPN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root { --darkblue:#0016dc; }

body { background:#f8f9fa; }

.card {
    border:none;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.btn-primary {
    background: var(--darkblue);
    border: none;
}

.badge-pdf {
    background:#0016dc;
}

.badge-boleto {
    background:#6c757d;
}
</style>
</head>

<body>

<div class="container py-4">

    <!-- TOPO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold">Relatórios Financeiros</h3>
            <p class="text-muted mb-0">Emissão e histórico de documentos</p>
        </div>

        <a href="financas.php" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <!-- AÇÕES -->
    <div class="card p-4 mb-4">
        <h5 class="mb-3">Emitir novo</h5>

        <div class="d-flex gap-3 flex-wrap">

            <button class="btn btn-primary">
                <i class="bi bi-file-earmark-pdf"></i>
                Gerar PDF
            </button>

            <button class="btn btn-outline-primary">
                <i class="bi bi-receipt"></i>
                Gerar Boleto
            </button>

        </div>
    </div>

    <!-- HISTÓRICO -->
    <div class="card p-4">

        <h5 class="mb-3">Histórico</h5>

        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Descrição</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach($relatorios as $r): ?>
                <tr>
                    <td>
                        <?php if($r['tipo'] == 'PDF'): ?>
                            <span class="badge badge-pdf">PDF</span>
                        <?php else: ?>
                            <span class="badge badge-boleto">Boleto</span>
                        <?php endif; ?>
                    </td>

                    <td><?= $r['descricao'] ?></td>

                    <td><?= date('d/m/Y', strtotime($r['data'])) ?></td>

                    <td>
                        <?php if($r['status'] == 'Emitido'): ?>
                            <span class="text-success fw-semibold">Emitido</span>
                        <?php else: ?>
                            <span class="text-danger fw-semibold">Pendente</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i>
                        </button>

                        <button class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>

        </table>

    </div>

</div>
<script>
// CARREGAR MODO ESCURO EM TODAS AS TELAS
if (localStorage.getItem("darkMode") === "on") {
    document.body.classList.add("dark-mode");
}
</script>
</body>
</html>