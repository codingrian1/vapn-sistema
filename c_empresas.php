<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Empresa | VAPN Sistemas</title>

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
        .breadcrumb { font-size: 0.8rem; margin-bottom: 8px; }
        .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }

        /* CARDS DE SEÇÃO */
        .form-card {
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
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 15px;
        }
        .section-title i { font-size: 1.2rem; }
        .section-title h6 { margin: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.85rem; }

        /* INPUTS */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .input-group-modern {
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        .input-group-modern:focus-within {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .input-group-modern i { padding: 0 15px; color: #94a3b8; }
        .form-control-modern {
            border: none;
            background: transparent;
            padding: 12px 15px 12px 0;
            width: 100%;
            outline: none;
            font-size: 0.95rem;
        }

        /* TEXTAREA */
        .textarea-modern {
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            width: 100%;
            outline: none;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .textarea-modern:focus { border-color: var(--primary-color); background: #fff; }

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
            <a href="g_clientes.php"><i class="bi bi-people-fill"></i> <span>Clientes</span></a>
            <a href="g_empresas.php" class="active"><i class="bi bi-building-fill"></i> <span>Empresas</span></a>
            <a href="mapa.php"><i class="bi bi-geo-alt-fill"></i> <span>Mapa Live</span></a>
        </nav>
    </aside>

    <main class="main-content">
        
        <div class="page-header">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="g_empresas.php">Empresas</a></li>
                    <li class="breadcrumb-item active">Novo Registro</li>
                </ol>
            </nav>
            <h3 class="fw-bold">Cadastro de Empresa</h3>
            <p class="text-muted">Cadastre novos parceiros corporativos e instituições de ensino.</p>
        </div>

        <form action="salvar_empresa.php" method="POST">
            
            <!-- SEÇÃO 1: DADOS FISCAIS -->
            <div class="form-card">
                <div class="section-title">
                    <i class="bi bi-building-fill"></i>
                    <h6>Identificação da Pessoa Jurídica</h6>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Razão Social</label>
                        <div class="input-group-modern">
                            <i class="bi bi-card-text"></i>
                            <input type="text" name="razao_social" class="form-control-modern" placeholder="Ex: Transportes Escolares LTDA" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nome Fantasia</label>
                        <div class="input-group-modern">
                            <i class="bi bi-shop"></i>
                            <input type="text" name="nome_fantasia" class="form-control-modern" placeholder="Como a empresa é conhecida">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">CNPJ</label>
                        <div class="input-group-modern">
                            <i class="bi bi-file-earmark-ruled"></i>
                            <input type="text" name="cnpj" class="form-control-modern" placeholder="00.000.000/0000-00">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Inscrição Estadual</label>
                        <div class="input-group-modern">
                            <i class="bi bi-hash"></i>
                            <input type="text" name="ie" class="form-control-modern" placeholder="Número da I.E.">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Data de Fundação</label>
                        <div class="input-group-modern">
                            <i class="bi bi-calendar-event"></i>
                            <input type="date" name="data_abertura" class="form-control-modern">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEÇÃO 2: CONTATO -->
            <div class="form-card">
                <div class="section-title">
                    <i class="bi bi-telephone-fill"></i>
                    <h6>Canais de Atendimento e Contato</h6>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label">Telefone Comercial</label>
                        <div class="input-group-modern">
                            <i class="bi bi-telephone"></i>
                            <input type="text" name="telefone" class="form-control-modern" placeholder="(00) 0000-0000">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">E-mail Corporativo</label>
                        <div class="input-group-modern">
                            <i class="bi bi-envelope-at"></i>
                            <input type="email" name="email" class="form-control-modern" placeholder="contato@empresa.com">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Responsável Legal / Contato</label>
                        <div class="input-group-modern">
                            <i class="bi bi-person-badge"></i>
                            <input type="text" name="responsavel" class="form-control-modern" placeholder="Nome do contato principal">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEÇÃO 3: ENDEREÇO -->
            <div class="form-card">
                <div class="section-title">
                    <i class="bi bi-geo-alt-fill"></i>
                    <h6>Localização da Sede</h6>
                </div>
                <div class="row g-4">
                    <div class="col-md-3">
                        <label class="form-label">CEP</label>
                        <div class="input-group-modern">
                            <i class="bi bi-search"></i>
                            <input type="text" name="cep" class="form-control-modern" placeholder="00000-000">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Endereço (Rua, Avenida)</label>
                        <div class="input-group-modern">
                            <i class="bi bi-geo"></i>
                            <input type="text" name="rua" class="form-control-modern" placeholder="Logradouro completo">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Número / Sala</label>
                        <div class="input-group-modern">
                            <input type="text" name="numero" class="form-control-modern" style="padding-left: 20px;" placeholder="Ex: 100, Sala 02">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bairro</label>
                        <input type="text" name="bairro" class="form-control bg-light border-0 p-3 rounded-3" placeholder="Bairro">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Cidade</label>
                        <input type="text" name="cidade" class="form-control bg-light border-0 p-3 rounded-3" placeholder="Nome da cidade">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado (UF)</label>
                        <input type="text" name="estado" class="form-control bg-light border-0 p-3 rounded-3" placeholder="UF">
                    </div>
                </div>
            </div>

            <!-- SEÇÃO 4: OBSERVAÇÕES -->
            <div class="form-card">
                <div class="section-title">
                    <i class="bi bi-sticky-fill"></i>
                    <h6>Informações Adicionais / Notas de Contrato</h6>
                </div>
                <textarea name="obs" class="textarea-modern" rows="4" placeholder="Anote aqui particularidades da empresa, horários de funcionamento ou detalhes de faturamento..."></textarea>
            </div>

            <!-- BOTÕES -->
            <div class="text-end mb-5">
                <button type="button" class="btn btn-light border px-4 me-2 rounded-3 text-secondary fw-bold">Descartar</button>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle-fill me-2"></i>Registrar Empresa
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