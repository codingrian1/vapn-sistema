<?php
session_start();
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'master') {
    header("Location: ../login.php");
    exit;
}

$nome    = $_POST['nome'] ?? '';
$usuario = $_POST['usuario'] ?? '';
$senha   = $_POST['senha'] ?? '';
$index   = $_POST['index'];

if ($nome && $usuario && $senha) {

    if ($index !== '' && isset($_SESSION['usuarios_sistema'][$index])) {
        // EDITAR
        $_SESSION['usuarios_sistema'][$index] = [
            'nome'    => $nome,
            'usuario' => $usuario,
            'senha'   => $senha
        ];
    } else {
        // CRIAR
        $_SESSION['usuarios_sistema'][] = [
            'nome'    => $nome,
            'usuario' => $usuario,
            'senha'   => $senha
        ];
    }
}

header("Location: usuarios.php");
exit;
