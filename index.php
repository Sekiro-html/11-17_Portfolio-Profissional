<?php
require_once __DIR__ . '/controller/controller.php';

$titulo = $_GET['pagina'] ?? 'inicio';
if(!is_string($titulo)){
    $titulo = '';
}

$Controle = new Controller();
$Controle->exibir($titulo);

?>