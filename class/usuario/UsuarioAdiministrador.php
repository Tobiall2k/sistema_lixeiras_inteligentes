<?php

require_once "processa_login.php";
require_once "Usuario.php";

class UsuarioAdministrador extends Usuario{
    protected string $nome;
    protected string $email;
    protected string $senha;
    protected string $tipoAcesso;

    public function __construct($nome, $email, $senha, $tipoAcesso){
        parent::__construct($nome, $email, $senha, $tipoAcesso);
    }

    public function chamar_dash(){
        header("Location: ../dashboard/dashboard_admin.php");
        exit;
    }
}

?>