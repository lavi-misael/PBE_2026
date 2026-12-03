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
        <input type="text" name="nome" required>
        <br><br>

        <label>Peso:</label><br>
        <input type="number" name="peso" step="0.1" required>
        <br><br>

        <label>Altura:</label><br>
        <input type="number" name="altura" step="0.01" required>
        <br><br>

        <h1>Dados da Matricula</h1>

        
        <label>Plano:</label><br>
        <select name="plano" required>
            <option value="basico">Básico - R$80,00</option>
            <option value="vip">Plus - R$120,00 </option>
            <option value="premium">Premium - R$180,00</option>
        </select>
        <br><br>

        <label>Quantidade de meses:</label><br>
        <input type="number" name="meses" min="1" max="12" required>
        
        <br><br>

        <p>Escolha as modalidades extras (opcional):</p>

        <label>
            <input type="checkbox" name="modalidades[]" value="funcional"> Funcional (+R$50,00)
        </label>
        <br>
    
        <label>
            <input type="checkbox" name="modalidades[]" value="natação"> Natação (+R$60,00)
        </label>
        <br>
    
        <label>
            <input type="checkbox" name="modalidades[]" value="lutas"> Lutas (+R$40,00)
        </label><br>
        <br>

        <button type="submit">Gerar Matricula</button>
    </form>
</body>
</html>