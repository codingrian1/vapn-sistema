<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte Técnico | VAPN Sistemas</title>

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

        /* CARDS DE SUPORTE */
        .support-main-card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            border: none;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            max-width: 900px;
        }

        .status-badge {
            background: #ecfdf5;
            color: #10b981;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
        }

        .contact-method {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .contact-method:hover {
            transform: translateY(-5px);
            background: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.08);
        }

        .contact-icon {
            width: 48px;
            height: 48px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .btn-help {
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-help:hover { background: #4338ca; box-shadow: 0 8px 15px rgba(79, 70, 229, 0.3); color: #fff; }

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
            <a href="financas.php"><i class="bi bi-cash-stack"></i> <span>Finanças</span></a>
            <a href="suporte.php" class="active"><i class="bi bi-headset"></i> <span>Suporte</span></a>
            <a href="login.php" class="mt-5"><i class="bi bi-box-arrow-right"></i> <span>Sair</span></a>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        
        <div class="mb-5">
            <h3 class="fw-bold m-0">Central de Ajuda</h3>
            <p class="text-muted">Estamos aqui para garantir que sua operação nunca pare.</p>
        </div>

        <div class="support-main-card">
            
            <!-- STATUS DO SISTEMA -->
            <div class="status-badge">
                <span class="position-relative d-flex" style="width: 10px; height: 10px;">
                    <span class="animate-ping position-absolute h-100 w-100 rounded-circle bg-success opacity-75"></span>
                    <span class="rounded-circle h-100 w-100 bg-success"></span>
                </span>
                Sistemas operando normalmente
            </div>

            <h4 class="fw-bold mb-4">Como você prefere falar conosco?</h4>

            <div class="row g-4 mb-5">
                <!-- WHATSAPP -->
                <div class="col-md-6 col-lg-4">
                    <a href="https://wa.me/5511999999999" target="_blank" class="contact-method">
                        <div class="contact-icon" style="color: #25d366;"><i class="bi bi-whatsapp"></i></div>
                        <h6 class="fw-bold mb-1">WhatsApp</h6>
                        <p class="text-muted small">Resposta imediata via chat.</p>
                        <span class="text-primary fw-bold small">Abrir conversa <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>

                <!-- EMAIL -->
                <div class="col-md-6 col-lg-4">
                    <a href="mailto:suporte@vapnsistemas.com.br" class="contact-method">
                        <div class="contact-icon"><i class="bi bi-envelope-at"></i></div>
                        <h6 class="fw-bold mb-1">E-mail Técnico</h6>
                        <p class="text-muted small">Para casos complexos ou anexos.</p>
                        <span class="text-primary fw-bold small">Enviar e-mail <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>

                <!-- TELEFONE -->
                <div class="col-md-6 col-lg-4">
                    <a href="tel:1133333333" class="contact-method">
                        <div class="contact-icon" style="color: #ef4444;"><i class="bi bi-telephone-outbound"></i></div>
                        <h6 class="fw-bold mb-1">Central 0800</h6>
                        <p class="text-muted small">Atendimento por voz 24h.</p>
                        <span class="text-primary fw-bold small">Ligar agora <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="row align-items-center bg-light p-4 rounded-4">
                <div class="col-md-8">
                    <h6 class="fw-bold mb-1"><i class="bi bi-clock me-2"></i>Horário de Atendimento Humano</h6>
                    <p class="text-muted small m-0">Nossa equipe técnica atende de Segunda a Sexta, das 08h às 18h. Emergências críticas via 0800.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button class="btn-help">Base de Conhecimento</button>
                </div>
            </div>

        </div>

        <footer class="mt-5 text-center text-muted small">
            VAPN Sistemas Logísticos &copy; <?php echo date('Y'); ?>
        </footer>
    </main>
</div>

</body>
</html>