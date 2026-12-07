<?php

namespace Model; 

class Bus {
    private string $placa; 
    private int $capacidadPasajeros; 
    private float $preciosPasaje; 
    private int $pasajerosActuales = 0;
    private int $totalPasajeros =0; 

    public function __construct(string $placa, int $capacidadPasajeros, float $preciosPasaje)
    {
        $this->placa = $placa;
        $this->capacidadPasajeros = $capacidadPasajeros;
        $this->preciosPasaje = $preciosPasaje;
    }

    public function getPlaca(){
        return $this->placa;
    }

    public function getCapacidadPasajeros(){
        return $this-> capacidadPasajeros;
    }
    
    public function getPrecioPasaje(){
        return $this->preciosPasaje;
    }

    public function getPasajerosActuales(){
        return $this->pasajerosActuales;
    }

     public function getTotalPasajeros(){
        return $this->totalPasajeros;
    }

    public function subirPasajeros(int $pasajeros): void {
        if($pasajeros > 0 && ($this->pasajerosActuales + $pasajeros )<= $this-> capacidadPasajeros){
            $this->pasajerosActuales += $pasajeros;
            $this->totalPasajeros += $pasajeros;
        }
    }

    public function bajarPasajeros(int $pasajeros): void {
        if ($pasajeros > 0 && $pasajeros <= $this-> pasajerosActuales){
            $this->pasajerosActuales -=$pasajeros;
        }
    }

    public function getDineroAcumulado(){
        return $this-> totalPasajeros * $this-> preciosPasaje; 
    }

public function mostrarInfo(){
        return "El número de placa es: {$this->placa} <br>" .
               "La capacidad de los pasajeros es de: {$this->capacidadPasajeros} <br>" .
               "El precio de los pasajes es de: {$this->preciosPasaje} <br>" .
               "Actualmente hay: {$this->pasajerosActuales} pasajeros <br>" .
               "En total se subieron: {$this->totalPasajeros} pasajeros <br>" .
               "La cantidad de dinero recaudada fue de: " . $this->getDineroAcumulado();
    }
} 