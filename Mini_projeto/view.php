<?php
$listaepi = [
    "Máscara de solda",
    "Luva de raspa (par)",
    "Avental de raspa",
    "Respirador semifacial",
    "Luva nitrílica (par)",
    "Óculos de proteção",
    "Luva de vaqueta (par)",
    "Protetor auricular"
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Entrega de Kit</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #F8F9FA; 
            padding: 20px; 
        }
        .container { 
            background: white; 
            width: 500px; 
            margin: 0 auto; 
            padding: 20px; 
            border-radius: 8px; 
            border: 2px solid #008080; 
        }
        h2 { 
            color: #008080; 
        }
        .campo { 
            margin-bottom: 10px; 
        }
        label {
            display: block; 
            font-weight: bold; 
        }
        input, select { 
            padding: 6px; 
            width: 100%; 
            box-sizing: border-box;
        }
        .item-epi { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 5px; 
        }
        .item-epi input { 
            width: 60px; 
            text-align: center; 
        }
        button { 
            background: #008080; 
            color: white; 
            width: 100%; 
            padding: 10px; 
            font-size: 16px; 
            border: none; 
            border-radius: 5px;
            cursor: pointer; 
            margin-top: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Nova Entrega de Kit (RFID)</h2>
    <form action="logica.php" method="POST">
        
        <div class="campo">
            <label>Nome do Funcionário:</label>
            <input type="text" name="nome" value="" required>
        </div>

        <div class="campo">
            <label>Matrícula:</label>
            <input type="text" name="matricula" value="" required>
        </div>

        <div class="campo">
            <label>Setor:</label>
            <select name="setor">
                <option value="Solda" >Solda</option>
                <option value="Pintura" >Pintura</option>
                <option value="Montagem">Montagem</option>
            </select>
        </div>

        <h3>Selecione a Quantidade dos EPIs:</h3>

        <?php foreach($listaepi as $posicao => $nome_epi): ?>
            <div class="item-epi">
                <span><?php echo $nome_epi; ?></span>
                <input type="number" name="qtd[<?php echo $posicao; ?>]" value="0" min="0">
            </div>
        <?php endforeach; ?>

        <button type="submit">Processar e Validar Entrega</button>
    </form>
</div>

</body>
</html>