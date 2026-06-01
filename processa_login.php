<?php
session_start();

// Dados vindos do formulário
$usuario = $_POST['usuario'] ?? '';
$senha   = $_POST['senha'] ?? '';

/*
|--------------------------------------------------------------------------
| LOGIN MASTER (TEMPORÁRIO - SEM BANCO)
|--------------------------------------------------------------------------
*/
if ($usuario === "master" && $senha === "1234") {

    $_SESSION['usuario_id']   = 1;
    $_SESSION['usuario_nome'] = "Administrador Master";
    $_SESSION['usuario_tipo'] = "master";

    header("Location: master.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| LOGIN USUÁRIO COMUM (TEMPORÁRIO)
|--------------------------------------------------------------------------
*/
if ($usuario === "admin" && $senha === "123") {

    $_SESSION['usuario_id']   = 2;
    $_SESSION['usuario_nome'] = "Usuário Admin";
    $_SESSION['usuario_tipo'] = "usuario";

    header("Location: dashboard.php");
    exit;
}

// LOGIN DE USUÁRIOS CRIADOS PELO MASTER
if (isset($_SESSION['usuarios_sistema'])) {
    foreach ($_SESSION['usuarios_sistema'] as $u) {
        if ($usuario === $u['usuario'] && $senha === $u['senha']) {

            $_SESSION['usuario_id']   = rand(100,999);
            $_SESSION['usuario_nome'] = $u['nome'];
            $_SESSION['usuario_tipo'] = "usuario";

            header("Location: dashboard.php");
            exit;
        }
    }
}


/*
|--------------------------------------------------------------------------
| ERRO DE LOGIN
|--------------------------------------------------------------------------
*/
header("Location: login.php?erro=1");
exit;
