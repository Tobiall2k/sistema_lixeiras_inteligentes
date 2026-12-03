<?php

require_once "processa_login.php";

class Usuario{
    protected string $nome;
    protected string $email;
    protected string $senha;
    protected string $tipoAcesso;

    public function __construct($nome, $email, $senha, $tipoAcesso){
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->tipoAcesso = $tipoAcesso;
    }
}
?>