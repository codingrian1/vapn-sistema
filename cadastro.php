<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Motorista | VAPN Sistemas</title>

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
            --input-bg: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            color: #1e293b;
            margin: 0;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* SIDEBAR (Padrão do Sistema) */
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

        /* CABEÇALHO DA PÁGINA */
        .page-header { margin-bottom: 30px; }
        .breadcrumb { font-size: 0.85rem; margin-bottom: 10px; }
        .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }

        /* CARD DE FORMULÁRIO */
        .form-card {
            background: #fff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            padding: 40px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--primary-color);
        }

        .section-header i { font-size: 1.2rem; }
        .section-header h6 { margin: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.9rem; }

        /* INPUTS ESTILIZADOS */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1.5px solid #e2e8f0;
            background-color: var(--input-bg);
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        /* BOTÕES */
        .btn-save {
            background-color: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 700;
            color: #fff;
            transition: 0.3s;
        }
        .btn-save:hover { background-color: #4338ca; transform: translateY(-1px); box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3); }

        .btn-cancel {
            background-color: #f1f5f9;
            color: #64748b;
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-cancel:hover { background-color: #e2e8f0; color: #1e293b; }

        /* Estilo para o campo de arquivo */
        input[type="file"]::file-selector-button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 8px;
            margin-right: 15px;
            cursor: pointer;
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
            <a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="g_motoristas.php" class="active"><i class="bi bi-person-badge-fill"></i> Motoristas</a>
            <a href="g_clientes.php"><i class="bi bi-people-fill"></i> Clientes</a>
            <a href="g_empresas.php"><i class="bi bi-building-fill"></i> Empresas</a>
            <a href="mapa.php"><i class="bi bi-geo-alt-fill"></i> Mapa Live</a>
        </nav>
    </aside>

    <!-- CONTEÚDO -->
    <main class="main-content">
        
        <div class="page-header">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="g_motoristas.php">Motoristas</a></li>
                    <li class="breadcrumb-item active">Novo Cadastro</li>
                </ol>
            </nav>
            <h3 class="fw-bold">Cadastro de Motorista</h3>
            <p class="text-muted">Preencha as informações abaixo para registrar um novo condutor na frota.</p>
        </div>

        <div class="form-card">
            <form method="POST" action="salvar.php" enctype="multipart/form-data">

                <!-- SEÇÃO 1 -->
                <div class="section-header">
                    <i class="bi bi-person-bounding-box"></i>
                    <h6>Dados Pessoais</h6>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label class="form-label">Nome Completo</label>
                        <input type="text" name="nome" class="form-control" placeholder="Ex: João Silva" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">CPF</label>
                        <input type="text" name="cpf" class="form-control" placeholder="000.000.000-00" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Data de Nascimento</label>
                        <input type="date" name="data_nascimento" class="form-control">
                    </div>
                </div>

                <!-- SEÇÃO 2 -->
                <div class="section-header">
                    <i class="bi bi-envelope-at-fill"></i>
                    <h6>Informações de Contato</h6>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label class="form-label">E-mail Profissional</label>
                        <input type="email" name="email" class="form-control" placeholder="joao@exemplo.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Telefone / WhatsApp</label>
                        <input type="text" name="telefone" class="form-control" placeholder="(00) 00000-0000">
                    </div>
                </div>

                <!-- SEÇÃO 3 -->
                <div class="section-header">
                    <i class="bi bi-file-earmark-vcard-fill"></i>
                    <h6>Documentação Técnica (CNH)</h6>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Número do Registro</label>
                        <input type="text" name="cnh_numero" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Categoria</label>
                        <select name="cnh_categoria" class="form-select">
                            <option value="D">Categoria D</option>
                            <option value="E">Categoria E</option>
                            <option value="AD">Categoria AD</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Data de Validade</label>
                        <input type="date" name="cnh_validade" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Anexar Documento (PDF/JPG)</label>
                        <input type="file" name="cnh_arquivo" class="form-control" required>
                    </div>
                </div>

                <!-- AÇÕES -->
                <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top">
                    <a href="g_motoristas.php" class="btn btn-cancel">Cancelar</a>
                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-check-lg me-2"></i>Finalizar Cadastro
                    </button>
                </div>

            </form>
        </div>

        <footer class="mt-5 text-center text-muted small">
            VAPN Sistemas Logísticos &copy; <?php echo date('Y'); ?>
        </footer>
    </main>
</div>

</body>
</html>