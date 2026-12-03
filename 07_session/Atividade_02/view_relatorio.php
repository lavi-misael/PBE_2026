<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contatos</title>
</head>
<body>
    <h1>Relatório da Agenda</h1>

    <?php if (isset($_SESSION["ultimo"])): ?>
        <p>Último contato cadastrado: <strong><?= $_SESSION["ultimo"] ?></strong></p>
    <?php endif; ?>

    <h2>Lista de Contatos</h2>

    <?php if (isset($_SESSION["contatos"]) && count($_SESSION["contatos"]) > 0): ?>
        
        <?php
        $familia = 0;
        $amigos = 0;
        $trabalho = 0;
        ?>

        <table border="1">
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Categoria</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION["contatos"] as $id => $contato): ?>
                    <?php
                    if ($contato["categoria"] == "Família") {
                        $familia++;
                    } elseif ($contato["categoria"] == "Amigos") {
                        $amigos++;
                    } else {
                        $trabalho++;
                    }
                    ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $contato["nome"] ?></td>
                        <td><?= $contato["telefone"] ?></td>
                        <td><?= $contato["categoria"] ?></td>
                        <td>
                            <a href="excluir.php?id=<?= $id ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p>Total de contatos: <?= count($_SESSION["contatos"]) ?></p>
        <p> Família: <?= $familia ?> 
            <br> 
            Amigos: <?= $amigos ?> 
    
            Trabalho: <?= $trabalho ?></p>

    <?php else: ?>
        <p>Agenda vazia.</p>
    <?php endif; ?>

    <br>
    <a href="view.php">Cadastrar outro</a>  
    <a href="limpar.php">Limpar agenda</a>
</body>
</html>