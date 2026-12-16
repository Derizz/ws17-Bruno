
1 - Quais são os tipos escalares do PHP e o que muda com
declare(strict_types=1)?

 existem 4 tipos:

1 booleano/bool: 1 ou 0, true ou false
2 int/inteiros: Numeros Inteiros, ou numeros positivos ou negativos
3 float: numeros flutuantes, numeros com casas decimais
4 string: uma sequencia de caracteres ou texto

declare(strict_type=1) serve para deixar estrito a um tipo de dado

2 - Qual a diferença entre == e ===, e entre isset, empty e ???

a diferença de == para === :

== : se usa para comparar valor 
=== : se usa para comparar o valor e tipo

isset: verifica se a variavel existe ou não (mesmo se tiver null da false)

empty(): verifica se a varivel nao existe ou se o valor dela considerado "vazio" ex: "", 0.0, false, null...

?? = serve para entregar o inverso daquele valor

3 - Quando usar match em vez de switch? Como percorrer um array com foreach
usando chave e valor?

 usar match quando for querer um valor em especifico em meio de tantos valores, swith serve para comparar uma variavel com varios valores diferentes. vai ser com foreach ($array as $chave => $valor)


4 - Como rodar um script pelo terminal (php arquivo.php) e subir o servidor
embutido (php -S)?

1 verificaremos se o php esta instalado, usamos o comando: php -v
2 depois navegaremos até a pasta com o "cd" usando esse comando: cd caminho/pasta
3 dentro da pasta é só aplicar o seguinte comando e rodara: php arquivo.php

para subir na web é só entregar o seguinte comando: php -S localhost:8080 
e para definir uma pasta publica é só escrever "-t public/" na fentre do 8080, exemplo: php -S localhost:8080 -t public

5 - Por que guardar dinheiro como float é um problema? O que usar no lugar?
por que ele usa aproximações binárias (padrão IEE 754) em vez decimais exatos, podemos usar int(inteiros).