<?php
    session_start();

    //REMOVER DA LISTA 
    //REMOVER APENAS 1 ITEM

   // unset($_SESSION['nome']); //
   // unset($_SESSION['turma'][1]); //remover um item da lista

    session_destroy(); //apagar tudo de uma vez

    echo "<h4>Após Remover </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    
   
    
?>