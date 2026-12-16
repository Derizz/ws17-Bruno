# Dia 01: calculadora de pedido
- Início: 13:45   Fim: 16:45   Horas no exercício: 3
- Como rodar: 
php -S localhost:8080
  Acesse http://localhost:8080/pedido.php no navegador

| Requisito | Feito? sim | Observação |
| --- | --- | --- | 
| R1 - Assinatura de funções com tipos estritos | sim | |
| R2 - Parâmetros opcionais com valor padrão | sim | |
| R3 - Tratamento de retorno nullable (?array) | parcial | Retorna array vazio em vez de null quando o filtro não encontra itens |
| R4 - Validação de entrada vazia | não | Faltou tempo para cobrir campos com apenas espaços em branco |

- Bloqueios (o que travou e por quanto tempo): Erro de TypeError ao passar null para um parâmetro sem "?" (cerca de 25 minutos até identificar a assinatura da função).
- O que pesquisei para resolver: PHP 8 nullable types, diferença entre ?string e string|null, comportamento de declare(strict_types=1).