<?php

require_once "../conexao/Conexao.php";

class LixeiraDAO{
    private $conexao;

    public function __construct(){
        $banco = new Conexao;
        $this->conexao = $banco->conectar();
    }

    public function listar(){
        $sql = "SELECT * FROM lixeira";

        $comando = $this->conexao->query($sql);

        return $comando->fetchAll();
    }

    public function cadastrar($endereco, $longitude, $latitude, $modeloSensor){
        $sql = "INSERT INTO lixeira(endereco, longitude, latitude, modelo_sensor) VALUES (:endereco, :longitude, :latitude, :modelo_sensor)";

        $comando = $this->conexao->prepare($sql);
        $comando->execute([
            ":endereco" => $endereco,
            ":longitude" => $longitude,
            ":latitude" => $latitude,
            ":modelo_sensor" => $modeloSensor
        ]);
    }
}

?>