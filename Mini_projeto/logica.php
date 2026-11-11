<?php
$nome = $_POST['nome'];
$matricula = $_POST['matricula'];
$setor = $_POST['setor'];
$quantidades = $_POST['qtd'];

$precos = [95.00, 22.00, 48.00, 65.00, 4.50, 12.00, 18.00, 3.50];
$nomes_epis = [
    "Máscara de solda", "Luva de raspa (par)", "Avental de raspa", 
    "Respirador semifacial", "Luva nitrílica (par)", "Óculos de proteção", 
    "Luva de vaqueta (par)", "Protetor auricular"
];

$obrigatorios = [
    "Solda" => ["Máscara de solda", "Luva de raspa (par)", "Avental de raspa"],
    "Pintura" => ["Respirador semifacial", "Luva nitrílica (par)", "Óculos de proteção"],
    "Montagem" => ["Luva de vaqueta (par)", "Óculos de proteção", "Protetor auricular"]
];

function calcularValorItem($quantidade, $preco) {
    return $quantidade * $preco;
}

function verificarFaltantes($lista_obrigatoria, $itens_entregues) {
    $faltando = [];
    foreach ($lista_obrigatoria as $item_obrigado) {
        // o (in_array) verifica se um item obrigatório não foi entregue, 
        // e caso não esteja na lista de entregas, adiciona-o a um array de pendências
        if (!in_array($item_obrigado, $itens_entregues)) {
            $faltando[] = $item_obrigado;
        }
    }
    return $faltando;
}

$itens_relatorio = [];
$itens_entregues_nomes = [];
$custo_total = 0;
$precisa_aprovacao = false;

foreach ($quantidades as $posicao => $qtd) {
    // o (intval) converte o valor passado para um número inteiro (integer)
    $qtd = intval($qtd);
    if ($qtd > 0) {
        $preco_unitario = $precos[$posicao];
        $valor_item = calcularValorItem($qtd, $preco_unitario);
        
        $custo_total += $valor_item;
        $itens_entregues_nomes[] = $nomes_epis[$posicao];

        if ($qtd > 3) {
            $precisa_aprovacao = true;
        }

        $itens_relatorio[] = [
            'nome' => $nomes_epis[$posicao],
            'qtd' => $qtd,
            'preco' => $preco_unitario,
            'valor' => $valor_item
        ];
    }
}

if ($custo_total > 400) {
    $precisa_aprovacao = true;
}

$faltantes = verificarFaltantes($obrigatorios[$setor], $itens_entregues_nomes);

require_once "view_relatorio.php";
?>