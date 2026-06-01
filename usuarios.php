<?php
session_start();
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'master') {
    header("Location:login.php");
    exit;
}

if (!isset($_SESSION['usuarios_sistema'])) {
    $_SESSION['usuarios_sistema'] = [];
}

// EDIÇÃO
$editando = false;
$usuario_edit = ['nome'=>'','usuario'=>'','senha'=>'','index'=>null];

if (isset($_GET['editar'])) {
    $index = (int) $_GET['editar'];
    if (isset($_SESSION['usuarios_sistema'][$index])) {
        $usuario_edit = $_SESSION['usuarios_sistema'][$index];
        $usuario_edit['index'] = $index;
        $editando = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Gerenciar Usuários | VAPN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root { --darkblue:#0016dc; }
body { background:#fff; }

.sidebar {
    width:260px;
    min-height:100vh;
    border-right:1px solid #eaeaea;
}

.sidebar a {
    display:flex;
    gap:10px;
    padding:14px 20px;
    color:var(--darkblue);
    text-decoration:none;
}

.sidebar a:hover { background:#f4f6f9; }

.content {
    padding:40px;
    width:100%;
    color:var(--darkblue);
}

.card {
    border:none;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}
.logo {
    display: block;
    margin: 20px auto 25px;
    max-width: 130px;        
}


</style>
</head>
<body>

<div class="d-flex">

<!-- SIDEBAR -->
<aside class="sidebar">
    <img src="img/vapn-logo.png" alt="vapn-logo" class="logo">
    <nav class="mt-4">
        <a href="master.php"><i class="bi bi-speedometer2"></i> Painel Master</a>
        <a href="usuarios.php"><i class="bi bi-people"></i> Usuários</a>
        <a href="master.php"><i class="bi bi-arrow-left"></i> Voltar</a>
    </nav>
</aside>

<!-- CONTEÚDO -->
<main class="content">

<h3>Gerenciar Usuários</h3>
<p class="text-muted mb-4">
Criação, edição e exclusão de usuários do sistema.
</p>

<!-- FORMULÁRIO -->
<div class="card p-4 mb-4">
<h5 class="mb-3"><?= $editando ? 'Editar Usuário' : 'Criar Usuário' ?></h5>

<form method="POST" action="usuarios_salvar.php">
    <input type="hidden" name="index" value="<?= $usuario_edit['index'] ?>">

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Nome completo</label>
            <input type="text" name="nome" class="form-control" required
                   value="<?= htmlspecialchars($usuario_edit['nome']) ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Usuário</label>
            <input type="text" name="usuario" class="form-control" required
                   value="<?= htmlspecialchars($usuario_edit['usuario']) ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Senha</label>
            <input type="text" name="senha" class="form-control" required
                   value="<?= htmlspecialchars($usuario_edit['senha']) ?>">
        </div>

        <div class="col-12">
            <button class="btn btn-primary">
                <i class="bi bi-save"></i>
                <?= $editando ? 'Atualizar Usuário' : 'Criar Usuário' ?>
            </button>

            <?php if ($editando): ?>
                <a href="usuarios.php" class="btn btn-secondary ms-2">
                    Cancelar
                </a>
            <?php endif; ?>
        </div>
    </div>
</form>
</div>

<!-- LISTAGEM -->
<div class="card p-4">
<h5 class="mb-3">Usuários Cadastrados</h5>

<?php if (empty($_SESSION['usuarios_sistema'])): ?>
    <p class="text-muted">Nenhum usuário cadastrado.</p>
<?php else: ?>
<table class="table align-middle">
<thead>
<tr>
    <th>Nome</th>
    <th>Usuário</th>
    <th>Senha</th>
    <th width="150">Ações</th>
</tr>
</thead>
<tbody>
<?php foreach ($_SESSION['usuarios_sistema'] as $i => $u): ?>
<tr>
    <td><?= htmlspecialchars($u['nome']) ?></td>
    <td><?= htmlspecialchars($u['usuario']) ?></td>
    <td><?= htmlspecialchars($u['senha']) ?></td>
    <td>
        <a href="?editar=<?= $i ?>" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i>
        </a>

        <a href="usuarios_excluir.php?index=<?= $i ?>"
           onclick="return confirm('Deseja excluir este usuário?')"
           class="btn btn-sm btn-outline-danger ms-1">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>

</div>

</main>
</div>

<script>
// CARREGAR MODO ESCURO EM TODAS AS TELAS
if (localStorage.getItem("darkMode") === "on") {
    document.body.classList.add("dark-mode");
}
</script>


</body>
</html>
