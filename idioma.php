<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idioma e Região | VAPN Sistemas</title>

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

        /* CARDS */
        .config-section {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-header i { font-size: 1.25rem; color: var(--primary-color); }
        .section-header h5 { margin: 0; font-weight: 700; font-size: 1rem; }

        /* INPUTS */
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .form-select, .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1.5px solid #e2e8f0;
            background-color: #f8fafc;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .form-select:focus, .form-control:focus {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* AMOCSTRA (PREVIEW) */
        .preview-box {
            background: #eef2ff;
            border-radius: 12px;
            padding: 15px;
            border: 1px dashed var(--primary-color);
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        .preview-item small { display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--primary-color); font-weight: 700; }
        .preview-item span { font-weight: 600; font-size: 0.95rem; }

        .btn-save {
            background-color: var(--primary-color);
            color: #fff; border: none; border-radius: 12px;
            padding: 14px 40px; font-weight: 700; transition: 0.3s;
        }
        .btn-save:hover { background: #4338ca; transform: translateY(-2px); box-shadow: 0 10px 15px rgba(79, 70, 229, 0.3); }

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
                    <li class="breadcrumb-item active">Idioma e Região</li>
                </ol>
            </nav>
            <h3 class="fw-bold m-0 text-dark">Localização e Formatos</h3>
        </div>

        <form action="salvar_idioma.php" method="POST">
            
            <div class="row g-4">
                
                <!-- IDIOMA E PAÍS -->
                <div class="col-md-12">
                    <div class="config-section">
                        <div class="section-header">
                            <i class="bi bi-translate"></i>
                            <h5>Idioma do Sistema e Regionalização</h5>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Selecione o Idioma</label>
                                <select class="form-select shadow-none" name="idioma">
                                    <option value="pt-br">🇧🇷 Português (Brasil)</option>
                                    <option value="en-us">🇺🇸 English (US)</option>
                                    <option value="es">🇪🇸 Español (España)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">País de Operação</label>
                                <select class="form-select shadow-none" name="pais">
                                    <option value="br">Brasil</option>
                                    <option value="us">Estados Unidos</option>
                                    <option value="es">Espanha</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FUSO HORÁRIO E DATA -->
                <div class="col-md-7">
                    <div class="config-section">
                        <div class="section-header">
                            <i class="bi bi-clock-history"></i>
                            <h5>Fuso Horário e Horários</h5>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Fuso Horário Padrão</label>
                            <select class="form-select shadow-none" name="timezone">
                                <option>(UTC-03:00) Brasília, São Paulo</option>
                                <option>(UTC-05:00) Eastern Time (US & Canada)</option>
                                <option>(UTC+01:00) Madrid, Paris, Berlin</option>
                            </select>
                            <small class="text-muted mt-2 d-block">Essencial para a precisão dos logs do Mapa em Tempo Real.</small>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Formato de Data</label>
                                <select class="form-select shadow-none" name="data_formato">
                                    <option>DD/MM/AAAA</option>
                                    <option>MM/DD/AAAA</option>
                                    <option>AAAA-MM-DD</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Formato de Hora</label>
                                <select class="form-select shadow-none" name="hora_formato">
                                    <option>24 Horas (14:30)</option>
                                    <option>12 Horas (02:30 PM)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MOEDA E FINANCEIRO -->
                <div class="col-md-5">
                    <div class="config-section">
                        <div class="section-header">
                            <i class="bi bi-cash-coin"></i>
                            <h5>Preferências Financeiras</h5>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Moeda para Cobrança</label>
                            <select class="form-select shadow-none" name="moeda">
                                <option>Real Brasileiro (R$)</option>
                                <option>Dólar Americano (US$)</option>
                                <option>Euro (€)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Amostra de Exibição</label>
                            <div class="preview-box">
                                <div class="preview-item">
                                    <small>Data</small>
                                    <span>29/03/2026</span>
                                </div>
                                <div class="preview-item">
                                    <small>Hora</small>
                                    <span>16:45</span>
                                </div>
                                <div class="preview-item">
                                    <small>Valor</small>
                                    <span>R$ 1.250,00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-end mt-2">
                    <button type="button" class="btn btn-light border px-4 me-2 rounded-3 text-secondary fw-bold">Descartar</button>
                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-check-circle-fill me-2"></i>Aplicar Localização
                    </button>
                </div>

            </div>
        </form>

        <footer class="mt-5 text-center text-muted small">
            VAPN Sistemas Logísticos &copy; <?php echo date('Y'); ?>
        </footer>
    </main>
</div>

</body>
</html>