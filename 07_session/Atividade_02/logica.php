<?php
session_start();

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$categoria = $_POST['categoria'];

$_SESSION["ultimo"] = $nome;

$_SESSION["contatos"][] = [
    "nome" => $nome,
    "telefone" => $telefone,
    "categoria" => $categoria
];

require_once "view_relatorio.php";
?>