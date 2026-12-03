<?php

require_once "../conexao/Conexao.php";

class UsuarioDAO{
    private $conexao;

    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    public function listar(){
        $sql = "SELECT * FROM usuario";

        $comando = $this->conexao->query($sql);

        return $comando->fetchAll();
    }

    public function login($email, $senha){
        $sql = "SELECT * FROM usuario WHERE email = :email";

        $comando = $this->conexao->prepare($sql);
        $comando->bindValue(':email', $email);
        $comando->execute();

        return $comando->fetch();
    }

    public function cadastrar($nome, $email, $senha, $tipo_acesso){
        $sql = "INSERT INTO usuario(nome, email, senha, tipo_acesso) VALUES (:nome, :email, :senha, :tipo_acesso)";

        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            "nome" => $nome,
            "email" => $email,
            "senha" => $senha,
            "tipo_acesso" => $tipo_acesso
        ]);
    }

    public function atualizar($id, $nome, $email, $senha, $tipo_acesso){
        $sql = "UPDATE usuario SET nome = :nome, email = :email, senha = :senha, tipo_acesso = :tipo_acesso
                WHERE id = :id";
        
        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            "id" => $id,
            "nome" => $nome,
            "email" => $email,
            "senha" => $senha,
            "tipo_acesso" => $tipo_acesso
        ]);
    }

    public function excluir($id){
        $sql = "DELETE FROM usuario
                WHERE id = :id";
        
        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            "id" => $id
        ]);
    }
}

?>