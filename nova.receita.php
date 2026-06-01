<?php
// Mock de dados (Simulando banco de dados)
$motoristas = ["João Silva", "Carlos Alberto", "Marcos Oliveira"];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Receita | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* INPUTS MODERNOS */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .input-group-custom {
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }
        .input-group-custom:focus-within {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .input-group-text-custom {
            padding: 0 15px;
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .form-control-custom {
            border: none;
            background: transparent;
            padding: 12px 15px 12px 0;
            width: 100%;
            outline: none;
            font-weight: 500;
        }

        /* RESUMO DE LUCRO */
        .summary-card {
            background: #fff;
            border-radius: 20px;
            padding: 25px;
            margin-top: 30px;
            border: 2px solid #f1f5f9;
        }
        .result-box {
            padding: 20px;
            border-radius: 15px;
            background: #f8fafc;
        }
        .result-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #64748b; }
        .result-value { font-size: 1.4rem; font-weight: 800; display: block; }

        .btn-save {
            background-color: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 14px 40px;
            font-weight: 700;
            color: #fff;
            transition: 0.3s;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }
        .btn-save:hover { background-color: #4338ca; transform: translateY(-2px); }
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
            <a href="financas.php" class="active"><i class="bi bi-cash-stack"></i> <span>Finanças</span></a>
            <a href="login.php" class="mt-5"><i class="bi bi-box-arrow-right"></i> <span>Sair</span></a>
        </nav>
    </aside>

    <!-- CONTEÚDO -->
    <main class="main-content">
        
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="financas.php">Finanças</a></li>
                        <li class="breadcrumb-item active">Nova Receita</li>
                    </ol>
                </nav>
                <h3 class="fw-bold m-0">Lançamento de Receita</h3>
            </div>
            <a href="financas.php" class="btn btn-light border rounded-3 fw-bold text-secondary">
                <i class="bi bi-arrow-left me-2"></i>Voltar
            </a>
        </div>

        <form method="POST" action="salvar_receita.php">
            <div class="row g-4">
                
                <!-- COLUNA 1: GERAL -->
                <div class="col-md-6">
                    <div class="form-card">
                        <div class="section-title"><i class="bi bi-info-circle-fill"></i> Informações Gerais</div>
                        
                        <div class="mb-4">
                            <label class="form-label">Motorista Responsável</label>
                            <select name="motorista" class="form-select border-0 bg-light p-3 rounded-3 shadow-none" required style="height: 52px;">
                                <option value="">Selecione o condutor...</option>
                                <?php foreach($motoristas as $m): ?>
                                    <option><?= $m ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Data do Recebimento</label>
                            <input type="date" name="data" class="form-control border-0 bg-light p-3 rounded-3 shadow-none" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Valor Bruto da Receita</label>
                            <div class="input-group-custom">
                                <span class="input-group-text-custom">R$</span>
                                <input type="number" step="0.01" name="receita" id="receita" class="form-control-custom" placeholder="0,00" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUNA 2: DESPESAS -->
                <div class="col-md-6">
                    <div class="form-card">
                        <div class="section-title"><i class="bi bi-fuel-pump-fill"></i> Despesas da Viagem</div>
                        
                        <div class="mb-4">
                            <label class="form-label">Combustível</label>
                            <div class="input-group-custom">
                                <span class="input-group-text-custom">R$</span>
                                <input type="number" step="0.01" name="combustivel" id="combustivel" class="form-control-custom" placeholder="0,00">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Pedágio / Taxas</label>
                            <div class="input-group-custom">
                                <span class="input-group-text-custom">R$</span>
                                <input type="number" step="0.01" name="pedagio" id="pedagio" class="form-control-custom" placeholder="0,00">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Manutenção / Extra</label>
                            <div class="input-group-custom">
                                <span class="input-group-text-custom">R$</span>
                                <input type="number" step="0.01" name="manutencao" id="manutencao" class="form-control-custom" placeholder="0,00">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RESUMO CALCULADO -->
                <div class="col-12">
                    <div class="summary-card">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-3">
                                <div class="result-box">
                                    <span class="result-label">Total Receita</span>
                                    <span class="result-value text-dark" id="totalReceita">R$ 0,00</span>
                                </div>
                            </div>
                            <div class="col-md-1 text-center">
                                <i class="bi bi-dash-lg text-muted"></i>
                            </div>
                            <div class="col-md-3">
                                <div class="result-box border-danger border-opacity-10">
                                    <span class="result-label">Total Despesas</span>
                                    <span class="result-value text-danger" id="totalDespesas">R$ 0,00</span>
                                </div>
                            </div>
                            <div class="col-md-1 text-center">
                                <i class="bi bi-pause-fill rotate-90" style="transform: rotate(90deg); display: inline-block;"></i>
                            </div>
                            <div class="col-md-4">
                                <div class="result-box" id="lucroContainer" style="background: #f1f5f9;">
                                    <span class="result-label">Lucro Líquido Estimado</span>
                                    <span class="result-value" id="lucro">R$ 0,00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AÇÃO FINAL -->
                <div class="col-12 text-end mt-4">
                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-check-circle-fill me-2"></i>Salvar e Lançar no Caixa
                    </button>
                </div>

            </div>
        </form>
    </main>
</div>

<script>
function calcular() {
    const receita = parseFloat(document.getElementById("receita").value) || 0;
    const combustivel = parseFloat(document.getElementById("combustivel").value) || 0;
    const pedagio = parseFloat(document.getElementById("pedagio").value) || 0;
    const manutencao = parseFloat(document.getElementById("manutencao").value) || 0;

    const despesas = combustivel + pedagio + manutencao;
    const lucro = receita - despesas;

    // Atualiza Labels
    document.getElementById("totalDespesas").innerText = despesas.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    document.getElementById("totalReceita").innerText = receita.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    
    const lucroEl = document.getElementById("lucro");
    const container = document.getElementById("lucroContainer");
    
    lucroEl.innerText = lucro.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

    // Lógica de Cor do Lucro
    if (lucro > 0) {
        lucroEl.style.color = "#10b981"; // Verde
        container.style.background = "#ecfdf5";
        container.style.border = "1px solid #10b98120";
    } else if (lucro < 0) {
        lucroEl.style.color = "#ef4444"; // Vermelho
        container.style.background = "#fef2f2";
        container.style.border = "1px solid #ef444420";
    } else {
        lucroEl.style.color = "#0f172a";
        container.style.background = "#f8fafc";
    }
}

// Ouvintes para cálculo em tempo real
document.querySelectorAll("input").forEach(el => {
    el.addEventListener("input", calcular);
});
</script>

</body>
</html>