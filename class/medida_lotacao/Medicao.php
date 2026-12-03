<?php

class Medicao{
    private float $nivel_lotacao;
    private string $data_hora;
    private string $alerta;
    private int $fk_id_lixeira;

    public function __construct($nivel_lotacao, $data_hora, $alerta, $fk_id_lixeira){
        $this->nivel_lotacao = $nivel_lotacao;
        $this->data_hora = $data_hora;
        $this->alerta = $alerta;
        $this->fk_id_lixeira = $fk_id_lixeira;
    }
}

?>