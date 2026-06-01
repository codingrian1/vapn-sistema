<?php
// futuramente salvar preferências no banco
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Acessibilidade | VAPN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* MODO ESCURO COMPLETO */
.dark-mode {
    background: #121212 !important;
    color: #ffffff !important;
}

/* TEXTOS */
.dark-mode h1,
.dark-mode h2,
.dark-mode h3,
.dark-mode h4,
.dark-mode h5,
.dark-mode h6,
.dark-mode p,
.dark-mode label,
.dark-mode span,
.dark-mode small,
.dark-mode a {
    color: #ffffff !important;
}

/* CARDS */
.dark-mode .card {
    background: #1e1e1e;
    color: #ffffff;
}

.card-link:hover {
    opacity: 0.85;
}

.card-link {
    text-decoration: none;
    color: inherit;
}

/* INPUTS */
.dark-mode input,
.dark-mode select,
.dark-mode textarea {
    background: #2a2a2a;
    color: #ffffff;
    border: 1px solid #444;
}

/* PLACEHOLDER */
.dark-mode input::placeholder {
    color: #bbb;
}

/* TABELAS */
.dark-mode table {
    color: #ffffff;
}

.dark-mode thead {
    background: #1a1a1a;
}

.dark-mode tbody tr {
    border-color: #333;
}

/* BOTÕES OUTLINE */
.dark-mode .btn-outline-primary {
    color: #fff;
    border-color: #fff;
}

/* LINKS */
.dark-mode a {
    color: #9bb0ff;
}
</style>
</head>

<body>

<div class="container py-4">

    <!-- TOPO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold">Acessibilidade</h3>
            <p class="text-muted mb-0">
                Ajuste a interface para melhor experiência de uso
            </p>
        </div>

        <a href="configuracoes.php" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="row g-4">

        <!-- VISUAL -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-3">Ajustes Visuais</h5>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="darkMode">
                    <label class="form-check-label">Modo Escuro</label>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="contrast">
                    <label class="form-check-label">Alto Contraste</label>
                </div>

                <div class="mb-3">
                    <label>Tamanho da Fonte</label>
                    <input type="range" min="14" max="22" value="16" id="fontSize" class="form-range">
                </div>

            </div>
        </div>

        <!-- INTERAÇÃO -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-3">Interação</h5>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="keyboardNav">
                    <label class="form-check-label">Navegação por teclado</label>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="reduceMotion">
                    <label class="form-check-label">Reduzir animações</label>
                </div>

                <button class="btn btn-outline-primary w-100 mt-2" onclick="simularLeitor()">
                    <i class="bi bi-volume-up"></i> Ativar Leitor de Tela
                </button>

            </div>
        </div>

    </div>

    <!-- RESET -->
    <div class="card p-4 mt-4 text-center">
        <button class="btn btn-danger" onclick="resetar()">
            <i class="bi bi-arrow-repeat"></i> Restaurar Padrão
        </button>
    </div>

</div>

<script>
// MODO ESCURO
// ATIVAR / SALVAR MODO ESCURO
document.getElementById("darkMode").addEventListener("change", function() {
    if (this.checked) {
        document.body.classList.add("dark-mode");
        localStorage.setItem("darkMode", "on");
    } else {
        document.body.classList.remove("dark-mode");
        localStorage.setItem("darkMode", "off");
    }
});

// ALTO CONTRASTE
document.getElementById("contrast").addEventListener("change", function() {
    document.body.classList.toggle("high-contrast", this.checked);
});

// TAMANHO DA FONTE
document.getElementById("fontSize").addEventListener("input", function() {
    document.body.style.fontSize = this.value + "px";
});

// LEITOR DE TELA (simulação)
function simularLeitor() {
    let msg = new SpeechSynthesisUtterance("Modo acessibilidade ativado");
    speechSynthesis.speak(msg);
}

// RESET
function resetar() {
    location.reload();
}
</script>
<script>
// CARREGAR MODO ESCURO EM TODAS AS TELAS
if (localStorage.getItem("darkMode") === "on") {
    document.body.classList.add("dark-mode");
}
</script>
</body>
</html>