<?php

namespace Controller;

use Model\Bus;
use View\VistaBus;

class ControllerBus
{

    private VistaBus $vista;

    /**
     * @param VistaBus $vista
     */

    public function __construct(VistaBus $vista)
    {
        $this->vista = $vista;
    }

    public function demostrar()
    {
        $this->vista->mostrarTitulo("Segundo ejercicio sobre Transporte");
        $buses = array(
            new Bus("ASD321", 12, 20000),
            new Bus("DIV717", 30, 15000)
        );

        $buses[0]->subirPasajeros(8);
        $buses[0]->bajarPasajeros(3);
        $buses[0]->subirPasajeros(4);

        $buses[1]->subirPasajeros(15);
        $buses[1]->bajarPasajeros(5);
        $buses[1]->subirPasajeros(18);

        $this->vista->mostrarSeparador();

        foreach ($buses as $bus) {

            $this->vista->mostrarBus($bus);
        }

        $this->vista->mostrarSeparador();
    }
}
