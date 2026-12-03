<?php
    session_start();
    //Pega o campo id da URL, salva o valor na variavel id
    $id = $_GET['id'];
    
    //remover UM item da lista
    unset($_SESSION['turma'][$id]);

    echo "<h4> Removendo da lista <h4>";
    //exibir a lista atualizada 
    require_once "view_relatorio.php";

?>