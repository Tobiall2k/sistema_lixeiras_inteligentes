<?php

class Conexao{
    // IP do banco de dados
    private string $servidorId = 'localhost';

    // Nome da database
    private string $banco = "nexus_lixeira_inteligente";

    // Usuário para fazer login no banco
    private string $user = 'root';

    //Senha para fazer no login no banco
    private string $senha = '';

    //Método de conexão
    public function conectar(){
        // Conexão padrão de banco mysql/MariaDB
        $dns = "mysql:host=$this->servidorId;dbname=$this->banco;charset=utf8mb4";

        $conexao = new PDO($dns, $this->user, $this->senha, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

        return $conexao;
    }

}


?>