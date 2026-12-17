# Dia 01: calculadora de pedido
- Início: 13:45   Fim: 16:45   Horas no exercício: 3
- Como rodar: 
- Como rodar: `php dia-01/pedido.php`
| Requisito | Feito? (sim, parcial, não) | Observação |
| --- | --- | --- |
| R1 | sim | `declare(strict_types=1);` e tipos na função |
| R2 | sim | Pedido A confere com os valores esperados |
| R3 | sim | Limites de 50000 e 100000 centavos com `>=` e `intdiv` |
| R4 | sim | Valores monetários em centavos inteiros e `number_format` |
| R5 | sim | `README.md` curto com motivo dos centavos e comando de execução |
- Bloqueios (o que travou e por quanto tempo): Nenhum.
- O que pesquisei para resolver: `intdiv`, `number_format` e `str_pad` em PHP.