<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VAPN Sistemas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --bg-dark: #0f172a; 
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            position: relative;
        }

        /* --- BACKGROUND DE VANS --- */
        .bg-pattern {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        .van-icon {
            position: absolute;
            color: rgba(255, 255, 255, 0.03);
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(50px, 30px) rotate(5deg); }
            100% { transform: translate(0, 0) rotate(0deg); }
        }

        /* --- LOGIN CARD COMPACTO --- */
        .login-container {
            width: 100%;
            max-width: 360px; /* Reduzido de 420px para 360px */
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 32px; /* Padding reduzido para um visual mais denso */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo-area { text-align: center; margin-bottom: 25px; }
        .logo-area img { max-width: 110px; margin-bottom: 12px; } /* Logo menor */
        .logo-area h5 { font-weight: 700; color: #1e293b; margin: 0; font-size: 1.15rem; }
        .logo-area p { font-size: 0.85rem; color: #64748b; margin-top: 4px; }

        /* --- INPUTS COMPACTOS --- */
        .form-label { 
            font-weight: 600; 
            color: #475569; 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .input-group {
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.2s;
        }

        .input-group:focus-within {
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.08);
        }

        .input-group-text { background: transparent; border: none; color: #94a3b8; padding-left: 14px; font-size: 0.9rem; }
        .form-control { 
            background: transparent; 
            border: none; 
            padding: 10px 12px 10px 4px; 
            font-size: 0.9rem;
            font-weight: 500;
        }
        .form-control:focus { box-shadow: none; background: transparent; }

        /* --- BOTÃO --- */
        .btn-login {
            background-color: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 11px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            margin-top: 8px;
        }
        .btn-login:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .forgot-password { 
            color: var(--primary-color); 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 0.75rem; 
        }

        /* Erro Compacto */
        .alert-error {
            background-color: #fff1f2;
            color: #e11d48;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #ffe4e6;
        }
    </style>
</head>
<body>

<!-- BACKGROUND COM VANS FLUTUANTES -->
<div class="bg-pattern">
    <i class="bi bi-truck van-icon" style="top: 15%; left: 8%; font-size: 80px; animation-duration: 22s;"></i>
    <i class="bi bi-truck van-icon" style="top: 55%; left: 12%; font-size: 60px; animation-duration: 28s;"></i>
    <i class="bi bi-truck van-icon" style="top: 25%; right: 12%; font-size: 70px; animation-duration: 20s;"></i>
    <i class="bi bi-truck van-icon" style="top: 70%; right: 15%; font-size: 90px; animation-duration: 32s;"></i>
</div>

<div class="login-container">
    <div class="card login-card">
        
        <div class="logo-area">
            <img src="img/vapn-logo.png" alt="Logo">
            <h5>Gestão de Frota</h5>
            <p>Acesse sua conta</p>
        </div>

        <?php if (isset($_GET['erro'])): ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Acesso negado. Dados incorretos.</span>
            </div>
        <?php endif; ?>

        <form action="processa_login.php" method="POST">
            
            <div class="mb-3">
                <label class="form-label">Usuário</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="usuario" class="form-control" placeholder="Digite seu usuário" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label">Senha</label>
                    <a href="#" class="forgot-password">Esqueceu?</a>
                </div>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="senha" id="senha" class="form-control" placeholder="••••••••" required>
                    <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-login text-white text-uppercase letter-spacing-1">
                    Entrar no Sistema
                </button>
            </div>

        </form>

        <div class="text-center mt-4">
            <span style="color: #94a3b8; font-size: 0.75rem;">VAPN Sistemas &copy; <?php echo date('Y'); ?></span>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const senhaInput = document.getElementById("senha");
    const icon = document.getElementById("toggleIcon");
    if (senhaInput.type === "password") {
        senhaInput.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        senhaInput.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

</body>
</html>