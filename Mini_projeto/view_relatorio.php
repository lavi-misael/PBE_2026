<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resumo da Entrega</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #F8F9FA; 
            padding: 20px; 
        }
        .box { 
            background: white; 
            width: 550px;
            margin: 0 auto;
            padding: 20px; 
            border-radius: 8px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background: #008080; 
            color: white; 
        }
        .msg { 
            padding: 12px; 
            border-radius: 5px; 
            font-weight: bold; 
            margin-top: 10px; 
        }
        .vermelho { 
            background: #FDEDEC; 
            color: #C0392B; 
            border: 1px solid #C0392B; 
        }
        .amarelo { 
            background: #FEF9E7; 
            color: #D68910; 
            border: 1px solid #D68910; 
        }
        .verde { 
            background: #EAFAF1; 
            color: #1E8449; 
            border: 1px solid #1E8449; 
        }
        a { 
            display: inline-block; 
            margin-top: 15px; 
            color: #008080; 
            font-weight: bold; 
            text-decoration: none; 
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Resumo da Entrega do Kit</h2>
    <p><strong>Funcionário:</strong> <?php echo $nome; ?> | <strong>Matrícula:</strong> <?php echo $matricula; ?> | <strong>Setor:</strong> <?php echo $setor; ?></p>

    <table>
        <thead>
            <tr>
                <th>EPI</th>
                <th>Qtd</th>
                <th>Preço Unit.</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($itens_relatorio as $item): ?>
            <tr>
                <td><?php echo $item['nome']; ?></td>
                <td><?php echo $item['qtd']; ?></td>
                <td>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                <td>R$ <?php echo number_format($item['valor'], 2, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Custo Total do Kit: R$ <?php echo number_format($custo_total, 2, ',', '.'); ?></h3>

  
    <?php if (!empty($faltantes)): 
        //!empty significa "não está vazio" ou "possui um valor válido e preenchido"?>
        <div class="msg vermelho">
            🔴 Kit incompleto: falta(m) o(s) EPI(s) obrigatório(s) <?php echo implode(', ', $faltantes); ?>.
        </div>
    <?php endif; ?>

    <?php if ($precisa_aprovacao): ?>
        <div class="msg amarelo">
            🟡 Precisa de aprovação do supervisor (mais de 3 unidades de um EPI ou kit acima de R$ 400,00).
        </div>
    <?php endif; ?>

    <?php if (empty($faltantes) && !$precisa_aprovacao): ?>
        <div class="msg verde">
            🟢 Kit completo para o setor.
        </div>
    <?php endif; ?>

    <a href="view.php">← Fazer outra entrega</a>
</div>

</body>
</html>