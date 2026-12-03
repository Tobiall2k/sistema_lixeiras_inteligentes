<?php

require_once '../class/usuario/UsuarioDAO.php'; 

$email = $_POST['email'];
$senha = $_POST['senha'];

$usuarioDAO = new UsuarioDAO();
$dados = $usuarioDAO->login($email, $senha);

if($senha != $dados['senha']){
    header("Location: login.php");
    exit();
}

session_start();
$_SESSION['tipo_acesso'] = $dados['tipo_acesso'];
$_SESSION['nome'] = $dados['nome'];
$_SESSION['id'] = $dados['id'];

if($dados['tipo_acesso'] == 'adm'){
    header("Location: ../dashboard/dashboard_admin.php");
}else{
    header("Location: ../dashboard/dashboard_func.php");
}

exit();


?>

