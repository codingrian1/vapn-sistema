<?php
// Mock de dados (Simulando banco de dados)
$motoristas = ["João Silva", "Carlos Alberto", "Marcos Oliveira"];
$empresas = ["Posto Ipiranga", "Oficina do Tonhão", "Seguradora Porto"];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Despesa | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 e Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .sidebar a:hover { color: #fff; background: rgba(255,255,255,0.1); }
        .sidebar .active { border-right: 4px solid var(--primary-color); color: #fff; background: rgba(255,255,255,0.1); }

        /* CONTEÚDO */
        .main-content { flex: 1; padding: 40px; }

        .page-header { margin-bottom: 30px; }
        .breadcrumb { font-size: 0.85rem; margin-bottom: 10px; }
        .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }

        /* FORM CARDS */
        .form-card {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            height: 100%;
        }

        .section-title {
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--danger-color);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* INPUTS MODERNOS */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .form-control-custom, .form-select-custom {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1.5px solid #e2e8f0;
            background-color: #f8fafc;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-control-custom:focus {
            border-color: var(--danger-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
            outline: none;
        }

        .input-group-red {
            background-color: #fef2f2;
            border: 1.5px solid #fee2e2;
            border-radius: 12px;
            display: flex;
            align-items: center;
        }
        .input-group-red span { padding: 0 15px; font-weight: 700; color: var(--danger-color); }
        .input-group-red input { border: none; background: transparent; padding: 12px 5px; width: 100%; outline: none; font-weight: 700; color: var(--danger-color); }

        /* RESUMO */
        .summary-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            margin-top: 30px;
            border: 1px dashed #e2e8f0;
        }
        .summary-box {
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            background: #f8fafc;
        }
        .summary-label { font-size: 0.7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .summary-value { font-size: 1.25rem; font-weight: 800; color: #1e293b; display: block; }

        .btn-save-despesa {
            background-color: var(--danger-color);
            border: none;
            border-radius: 12px;
            padding: 14px 40px;
            font-weight: 700;
            color: #fff;
            transition: 0.3s;
            box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3);
        }
        .btn-save-despesa:hover { background-color: #dc2626; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR -->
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
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="financas.php">Finanças</a></li>
                        <li class="breadcrumb-item active">Nova Despesa</li>
                    </ol>
                </nav>
                <h3 class="fw-bold m-0">Lançamento de Despesa</h3>
            </div>
            <a href="financas.php" class="btn btn-light border rounded-3 fw-bold text-secondary">
                <i class="bi bi-arrow-left me-2"></i>Voltar
            </a>
        </div>

        <form method="POST" action="salvar_despesa.php">
            <div class="row g-4">
                
                <!-- COLUNA 1: DETALHES -->
                <div class="col-md-6">
                    <div class="form-card">
                        <div class="section-title"><i class="bi bi-tags-fill"></i> Detalhes do Gasto</div>
                        
                        <div class="mb-4">
                            <label class="form-label">Categoria da Despesa</label>
                            <select name="categoria" id="categoria" class="form-select form-control-custom shadow-none" required>
                                <option value="">Selecione...</option>
                                <option>Combustível</option>
                                <option>Manutenção</option>
                                <option>Salário</option>
                                <option>Administrativo</option>
                                <option>Outros</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Descrição Breve</label>
                            <input type="text" name="descricao" class="form-control form-control-custom shadow-none" placeholder="Ex: Troca de óleo Van 02" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Data</label>
                                <input type="date" name="data" class="form-control form-control-custom shadow-none" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Valor do Gasto</label>
                                <div class="input-group-red">
                                    <span>R$</span>
                                    <input type="number" step="0.01" name="valor" id="valor" placeholder="0,00" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUNA 2: VÍNCULOS -->
                <div class="col-md-6">
                    <div class="form-card">
                        <div class="section-title" style="color: var(--primary-color);"><i class="bi bi-link-45deg"></i> Vínculos Adicionais</div>
                        
                        <div class="mb-4">
                            <label class="form-label">Vincular a Motorista (Opcional)</label>
                            <select name="motorista" class="form-select form-control-custom shadow-none">
                                <option value="">Nenhum motorista específico</option>
                                <?php foreach($motoristas as $m) echo "<option>$m</option>"; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Vincular a Empresa/Fornecedor</label>
                            <select name="empresa" class="form-select form-control-custom shadow-none">
                                <option value="">Nenhum fornecedor específico</option>
                                <?php foreach($empresas as $e) echo "<option>$e</option>"; ?>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Observações Internas</label>
                            <textarea name="obs" class="form-control form-control-custom shadow-none" rows="3" placeholder="Detalhes técnicos ou notas fiscais..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- RESUMO DE CONFERÊNCIA -->
                <div class="col-12">
                    <div class="summary-card">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="summary-box">
                                    <span class="summary-label">Valor a ser Debitado</span>
                                    <span class="summary-value text-danger" id="valorExibido">R$ 0,00</span>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <span class="summary-label d-block mb-1">Classificação</span>
                                <span class="fw-bold text-dark" id="categoriaExibida">Não selecionada</span>
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="submit" class="btn btn-save-despesa">
                                    <i class="bi bi-check-circle-fill me-2"></i>Registrar Despesa
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>

        <footer class="mt-5 text-center text-muted small">
            VAPN Sistemas &copy; <?php echo date('Y'); ?> | Gestão Financeira de Frota
        </footer>
    </main>
</div>

<script>
function atualizarResumo() {
    const valor = parseFloat(document.getElementById("valor").value) || 0;
    const categoria = document.getElementById("categoria").value;

    document.getElementById("valorExibido").innerText = valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    document.getElementById("categoriaExibida").innerText = categoria || "Não selecionada";
}

document.querySelectorAll("input, select").forEach(el => {
    el.addEventListener("input", atualizarResumo);
});
</script>

</body>
</html>