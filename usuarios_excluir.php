<?php
session_start();
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'master') {
    header("Location: ../login.php");
    exit;
}

$index = (int) ($_GET['index'] ?? -1);

if (isset($_SESSION['usuarios_sistema'][$index])) {
    unset($_SESSION['usuarios_sistema'][$index]);
    $_SESSION['usuarios_sistema'] = array_values($_SESSION['usuarios_sistema']);
}

header("Location: usuarios.php");
exit;
