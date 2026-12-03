<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exibir Dados</title>
</head>
<body>
    <h1>Relatorio da Session</h1>
    <!-- Dados Simples: usuario e plano -->
    <!-- Tratamento de erro, caso não existir nada na session -->
    <?php if(isset($_SESSION['usuario'])): ?>
        <p>Usuário: <?= $_SESSION['usuario'] ?></p>
        <p>Plano: <?= $_SESSION['plano'] ?></p>

    <?php else: ?>
        <p>Nenhum usuário guardado na session.</p>
    <?php endif; ?>

    <!-- lista das músicas da playlist -->
    <h2>Playlist</h2>
    <?php if(isset($_SESSION['playlist'])): ?>
        <p>Total de músicas: <?= count($_SESSION['playlist']) ?></p>
        <table border="1">
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Música</th>
                    <th>Artista</th>
                    <th>Duração</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['playlist'] as $id => $item): ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $item['musica'] ?></td>
                        <td><?= $item['artista'] ?></td>
                        <td><?= $item['duracao'] ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Playlist vazia.</p>
    <?php endif ?>

    <br>
    <a href="logica.php">Voltar</a>
</body>
</html>