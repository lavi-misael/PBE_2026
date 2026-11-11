<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Matricula Academia</title>
</head>
<body>
    <form action="logica.php" method="POST">
        <h1>Dados do Aluno</h1>
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Peso:</label><br>
        <input type="number" name="peso" step="0.1" required><br><br>

        <label>Altura:</label><br>
        <input type="number" name="altura" step="0.01" required><br><br>

        <h1>Dados da Matricula</h1>

        <!-- FIX 1: Adicionado o campo de Plano que estava faltando -->
        <label>Plano:</label><br>
        <select name="plano" required>
            <option value="basico">Básico</option>
            <option value="vip">VIP</option>
            <option value="premium">Premium</option>
        </select><br><br>

        <!-- FIX 2: O campo de Meses corrigido com números puros nos valores -->
        <label>Quantidade de meses:</label><br>
        <select name="meses" required>
            <option value="1">1 mês</option>
            <option value="2">2 meses</option>
            <option value="3">3 meses</option>
            <option value="4">4 meses</option>
            <option value="5">5 meses</option>
            <option value="6">6 meses</option>
            <option value="7">7 meses</option>
            <option value="8">8 meses</option>
            <option value="9">9 meses</option>
            <option value="10">10 meses</option>
            <option value="11">11 meses</option>
            <option value="12">12 meses</option>
        </select><br><br>

        <p>Escolha as modalidades extras (opcional):</p>
    
        <!-- FIX 3: Adicionados os colchetes modalidades[] nos checkboxes -->
        <label>
            <input type="checkbox" name="modalidades[]" value="Futebol"> Futebol
        </label><br>
    
        <label>
            <input type="checkbox" name="modalidades[]" value="Natação"> Natação
        </label><br>
    
        <label>
            <input type="checkbox" name="modalidades[]" value="Musculação"> Musculação
        </label><br><br>

        <button type="submit">Gerar Matricula</button>
    </form>
</body>
</html>