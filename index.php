<?php

require_once __DIR__ ."/vendor/autoload.php";

use Controller\ControllerBus;
use View\VistaBus; 

$vista = new VistaBus();
$controller = new ControllerBus($vista);

$controller -> demostrar();