<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Contato</title>
</head>
<body>
    <h1>Nova Entrada na Agenda</h1>

    <form action="logica.php" method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Telefone:</label><br>
        <input type="tel" name="telefone" required><br><br>

        <label>Categoria:</label><br>
        <select name="categoria" required>
            <option value="Família">Família</option>
            <option value="Amigos">Amigos</option>
            <option value="Trabalho">Trabalho</option>
        </select><br><br>

        <button type="submit">Salvar</button>
    </form>
</body>
</html>