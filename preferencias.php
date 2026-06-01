<?php
// futuramente: carregar do banco
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Preferências | VAPN</title>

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
    border:none;
}
</style>
</head>

<body>

<div class="container py-4">

    <!-- TOPO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold">Preferências do Sistema</h3>
            <p class="text-muted mb-0">Configure o comportamento geral do sistema</p>
        </div>

        <a href="configuracoes.php" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <form>

        <div class="row g-4">

            <!-- GERAL -->
            <div class="col-md-6">
                <div class="card p-4">

                    <h5 class="mb-3"><i class="bi bi-gear"></i> Geral</h5>

                    <div class="mb-3">
                        <label>Nome do Sistema</label>
                        <input type="text" class="form-control" value="VAPN Sistemas">
                    </div>

                    <div class="mb-3">
                        <label>Logo</label>
                        <input type="file" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Tema Padrão</label>
                        <select class="form-control">
                            <option>Claro</option>
                            <option>Escuro</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- NOTIFICAÇÕES -->
            <div class="col-md-6">
                <div class="card p-4">

                    <h5 class="mb-3"><i class="bi bi-bell"></i> Notificações</h5>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" checked>
                        <label>Email</label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" checked>
                        <label>Notificações no sistema</label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox">
                        <label>Alertas financeiros</label>
                    </div>

                </div>
            </div>

            <!-- FINANCEIRO -->
            <div class="col-md-6">
                <div class="card p-4">

                    <h5 class="mb-3"><i class="bi bi-currency-dollar"></i> Financeiro</h5>

                    <div class="mb-3">
                        <label>Moeda</label>
                        <select class="form-control">
                            <option>Real (R$)</option>
                            <option>Dólar ($)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Formato de Data</label>
                        <select class="form-control">
                            <option>DD/MM/AAAA</option>
                            <option>MM/DD/AAAA</option>
                        </select>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox">
                        <label>Gerar vencimentos automáticos</label>
                    </div>

                </div>
            </div>

            <!-- OPERAÇÃO -->
            <div class="col-md-6">
                <div class="card p-4">

                    <h5 class="mb-3"><i class="bi bi-truck"></i> Operacional</h5>

                    <div class="mb-3">
                        <label>Veículo padrão</label>
                        <select class="form-control">
                            <option>Van</option>
                            <option>Ônibus</option>
                        </select>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox">
                        <label>Ativar roteirização automática</label>
                    </div>

                </div>
            </div>

            <!-- SISTEMA -->
            <div class="col-12">
                <div class="card p-4">

                    <h5 class="mb-3"><i class="bi bi-shield"></i> Sistema</h5>

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" checked>
                                <label>Logout automático</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox">
                                <label>Salvar logs</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox">
                                <label>Backup automático</label>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        <!-- BOTÃO -->
        <div class="mt-4">
            <button class="btn btn-primary">
                <i class="bi bi-save"></i> Salvar Preferências
            </button>
        </div>

    </form>

</div>

</body>
</html>