<?php

class Lixeira{
    private string $endereco;
    private string $longitude;
    private string $latitude;
    private string $modeloSensor;

    public function __construct($enderco, $longitude, $latitude, $modeloSensor){
        $this->endereco = $enderco;
        $this->longitude = $longitude;
        $this->latitude = $latitude;
        $this->modeloSensor = $modeloSensor;
    }

}

?>