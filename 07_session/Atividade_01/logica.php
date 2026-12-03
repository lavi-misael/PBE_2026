<?php
    session_start();

    $_SESSION['usuario'] = "Lavinia";
    $_SESSION['plano'] = "Premium";

    echo "<h4> Primeiro PRINT </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";


    $_SESSION["playlist"] = [
    [   "musica" => "Bohemian Rhapsody", 
        "artista" => "Queen", 
        "duracao" => 6
    ],
    [   "musica" => "Evidências", 
        "artista" => "Chitãozinho & Xororó", 
        "duracao" => 4.5
    ],
    [   "musica" => "Tempo Perdido", 
        "artista" => "Legião Urbana", 
        "duracao" => 5
        ]
    ];

    echo "<h4> Segundo PRINT </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    unset($_SESSION["playlist"][1]);

    echo "<h4> Terceiro PRINT </h4>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    echo "<a href='view_relatorio.php'> Exibir Dados </a>";




?>