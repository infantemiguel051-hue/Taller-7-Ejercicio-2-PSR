<?php

namespace View;

use Model\Bus; 

class VistaBus {
    /**
     * @param Bus $bus; 
     */

    public function mostrarBus(Bus $bus){
        echo $bus -> mostrarInfo(). "<br><br>";
    }

    public function mostrarSeparador (){
        echo str_repeat("-", 60). "<br>";
    }
    /**
     * @param string $titulo
     */

    public function mostrarTitulo($titulo){
        echo "<br>" . "=== {$titulo} ===" . "<br>";
    }

}