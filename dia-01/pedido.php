<?php
declare(strict_types=1)
function formatarMoeda(int $centavos): string
{
    return 'R$ ' . number_format($centavos / 100, 2, ',', '.');
}

$pedido = 