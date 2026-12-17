<?php

declare(strict_types=1);

function formatarMoeda(int $centavos): string
{
    $reais = intdiv($centavos, 100);
    $resto = $centavos % 100;

    return 'R$ ' . number_format($reais, 0, ',', '.') . ',' . str_pad((string) $resto, 2, '0', STR_PAD_LEFT);
}

$pedidos = [
    'Pedido A' => [
        ['nome' => 'Teclado mecânico', 'preco' => 18990, 'qtd' => 2],
        ['nome' => 'Mouse', 'preco' => 7990, 'qtd' => 1],
        ['nome' => 'Monitor', 'preco' => 89900, 'qtd' => 1],
    ],
    'Pedido B' => [
        ['nome' => 'Headset', 'preco' => 25000, 'qtd' => 2],
        ['nome' => 'Webcam', 'preco' => 15900, 'qtd' => 1],
    ],
    'Pedido C' => [
        ['nome' => 'Cadeira', 'preco' => 115000, 'qtd' => 1],
        ['nome' => 'Hub USB', 'preco' => 12950, 'qtd' => 1],
    ],
];

foreach ($pedidos as $nomePedido => $itens) {
    $subtotal = 0;

    echo $nomePedido . PHP_EOL;

    foreach ($itens as $item) {
        $totalItem = $item['preco'] * $item['qtd'];
        $subtotal += $totalItem;
        echo $item['nome'] . ' ' . $item['qtd'] . ' x ' . formatarMoeda($item['preco']) . ' = ' . formatarMoeda($totalItem) . PHP_EOL;
    }

    $pct = $subtotal >= 100000 ? 10 : ($subtotal >= 50000 ? 5 : 0);
    $desconto = intdiv($subtotal * $pct, 100);
    $frete = 2500;
    $total = $subtotal - $desconto + $frete;

    echo 'Subtotal: ' . formatarMoeda($subtotal) . PHP_EOL;
    echo ($pct > 0 ? "Desconto ($pct%): " : 'Desconto: ') . formatarMoeda($desconto) . PHP_EOL;
    echo 'Frete: ' . formatarMoeda($frete) . PHP_EOL;
    echo 'Total: ' . formatarMoeda($total) . PHP_EOL . PHP_EOL;
}