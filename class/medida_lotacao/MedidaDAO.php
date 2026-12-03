<?php

require_once "../conexao/Conexao.php";

class MedicaoDAO{
    private $conexao;

    public function __construct(){
        $banco = new Conexao;
        $this->conexao = $banco->conectar();
    }

    public function listar(){
        $sql = "SELECT l.id, l.endereco, ml.nivel_lotacao, ml.alerta, ml.data_hora FROM lixeira as l
                INNER JOIN medida_lotacao as ml on ml.fk_id_lixeira = l.id
                ORDER BY data_hora DESC";

        $comando = $this->conexao->query($sql);
        return $comando->fetchAll();
    }

    public function cadastrar($nivel_lotacao, $data_hora, $alerta, $fk_id_lixeira){
        $sql = "INSERT INTO medida_lotacao(nivel_lotacao, data_hora, alerta, fk_id_lixeira) VALUES (:nivel_lotacao, :data_hora, :alerta, :fk_id_lixeira)";

        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            ":nivel_lotacao" => $nivel_lotacao,
            ":data_hora" => $data_hora,
            ":alerta" => $alerta,
            ":fk_id_lixeira" => $fk_id_lixeira
        ]);
    }

    public function buscarPorId($id){
        $sql = "SELECT * FROM medida_lotacao WHERE id = :id";

        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            "id" => $id
        ]);

        return $comando->fetch();
    }

    public function atualizar($id, $nivel_lotacao){
        $sql = "UPDATE SET medida_lotacao";
    }
}

?>