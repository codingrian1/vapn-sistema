<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente | VAPN Sistemas</title>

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
        .sidebar a:hover, .sidebar .active { color: #fff; background: rgba(255,255,255,0.1); }
        .sidebar .active { border-right: 4px solid var(--primary-color); color: #fff; }

        /* CONTEÚDO */
        .main-content { flex: 1; padding: 40px; }

        .page-header { margin-bottom: 30px; }
        .breadcrumb { font-size: 0.85rem; margin-bottom: 8px; }
        .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }

        /* CARDS DO FORMULÁRIO */
        .form-section {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            color: var(--primary-color);
        }
        .section-title i { font-size: 1.25rem; }
        .section-title h5 { margin: 0; font-weight: 700; font-size: 1.1rem; }

        /* ESTILO DOS INPUTS */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .input-group-custom {
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        .input-group-custom:focus-within {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .input-group-custom i { padding: 0 15px; color: #94a3b8; }
        .form-control-custom {
            border: none;
            background: transparent;
            padding: 12px 15px 12px 0;
            width: 100%;
            outline: none;
            font-size: 0.95rem;
            color: #1e293b;
        }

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

        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar span { display: none; }
            .main-content { padding: 20px; }
        }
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
            <a href="g_clientes.php" class="active"><i class="bi bi-people-fill"></i> <span>Clientes</span></a>
            <a href="g_empresas.php"><i class="bi bi-building-fill"></i> <span>Empresas</span></a>
            <a href="mapa.php"><i class="bi bi-geo-alt-fill"></i> <span>Mapa Live</span></a>
        </nav>
    </aside>

    <main class="main-content">
        
        <div class="page-header">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="g_clientes.php">Clientes</a></li>
                    <li class="breadcrumb-item active">Novo Cadastro</li>
                </ol>
            </nav>
            <h3 class="fw-bold">Cadastro de Cliente</h3>
            <p class="text-muted">Registre os dados do responsável e do aluno para o transporte.</p>
        </div>

        <form action="salvar_cliente.php" method="POST">
            
            <!-- SEÇÃO 1: RESPONSÁVEL -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-person-check-fill"></i>
                    <h5>Dados do Responsável</h5>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Nome Completo</label>
                        <div class="input-group-custom">
                            <i class="bi bi-person"></i>
                            <input type="text" name="nome_responsavel" class="form-control-custom" placeholder="Nome do pai, mãe ou tutor" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">CPF</label>
                        <div class="input-group-custom">
                            <i class="bi bi-card-text"></i>
                            <input type="text" name="cpf" class="form-control-custom" placeholder="000.000.000-00">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Telefone / WhatsApp</label>
                        <div class="input-group-custom">
                            <i class="bi bi-whatsapp"></i>
                            <input type="text" name="telefone" class="form-control-custom" placeholder="(00) 00000-0000">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">E-mail</label>
                        <div class="input-group-custom">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" class="form-control-custom" placeholder="exemplo@email.com">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEÇÃO 2: ENDEREÇO -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-geo-alt-fill"></i>
                    <h5>Endereço de Residência</h5>
                </div>
                <div class="row g-4">
                    <div class="col-md-3">
                        <label class="form-label">CEP</label>
                        <div class="input-group-custom">
                            <i class="bi bi-search"></i>
                            <input type="text" name="cep" class="form-control-custom" placeholder="00000-000">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Logradouro (Rua/Av)</label>
                        <div class="input-group-custom">
                            <i class="bi bi-house"></i>
                            <input type="text" name="rua" class="form-control-custom" placeholder="Nome da rua">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nº</label>
                        <div class="input-group-custom">
                            <input type="text" name="numero" class="form-control-custom" style="padding-left: 15px;" placeholder="123">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bairro</label>
                        <input type="text" name="bairro" class="btn border bg-light w-100 text-start p-2 px-3 rounded-3 shadow-none" placeholder="Bairro" style="cursor: default;">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cidade</label>
                        <input type="text" name="cidade" class="btn border bg-light w-100 text-start p-2 px-3 rounded-3 shadow-none" placeholder="Cidade">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Estado (UF)</label>
                        <input type="text" name="estado" class="btn border bg-light w-100 text-start p-2 px-3 rounded-3 shadow-none" placeholder="UF">
                    </div>
                </div>
            </div>

            <!-- SEÇÃO 3: ALUNO -->
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-mortarboard-fill"></i>
                    <h5>Dados do Aluno</h5>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Nome do Aluno</label>
                        <div class="input-group-custom">
                            <i class="bi bi-person-badge"></i>
                            <input type="text" name="nome_aluno" class="form-control-custom" placeholder="Nome completo do estudante">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nascimento</label>
                        <div class="input-group-custom">
                            <i class="bi bi-calendar-event"></i>
                            <input type="date" name="data_nascimento" class="form-control-custom">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Período / Turno</label>
                        <select name="turno" class="form-select border-0 bg-light p-2 px-3 rounded-3 shadow-none" style="height: 48px;">
                            <option value="manha">Manhã</option>
                            <option value="tarde">Tarde</option>
                            <option value="noite">Noite</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Instituição de Ensino (Escola)</label>
                        <div class="input-group-custom">
                            <i class="bi bi-building"></i>
                            <input type="text" name="escola" class="form-control-custom" placeholder="Nome da escola ou faculdade">
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mb-5">
                <button type="button" class="btn btn-light border px-4 me-2 rounded-3 fw-bold text-secondary">Cancelar</button>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-person-plus-fill me-2"></i>Finalizar Cadastro
                </button>
            </div>

        </form>

        <footer class="text-center text-muted small mt-4">
            VAPN Sistemas Logísticos &copy; <?php echo date('Y'); ?>
        </footer>
    </main>
</div>

</body>
</html>