
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; /* Para conter o box-shadow */
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
        ul, ol {
            padding-left: 20px;
        }
    </style>
</head>










<body>


    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>


        <?php
        // Bloco de código PHP começa aqui
    
echo "<div class='exercicio'>";
echo "<h3>Média de 3 Notas</h3>";

// Valores
$nota1 = 8;
$nota2 = 7;
$nota3 = 9;

// Cálculo da média
$media = ($nota1 + $nota2 + $nota3) / 3;

// Exibição
echo "<p>Notas:</p>";
echo "<p><code>Nota 1 = $nota1</code>, <code>Nota 2 = $nota2</code>, <code>Nota 3 = $nota3</code></p>";

echo "<div class='resultado'>";
echo "A média das notas é: <strong>" . number_format($media, 2, ',', '.') . "</strong>";
echo "</div>";

echo "</div>";

// Exercício: Área do Triângulo e do Quadrado
echo "<div class='exercicio'>";
echo "<h3>Área do Triângulo e do Quadrado</h3>";

// Valores
$base = 10;
$altura = 5;
$lado = 10;

// Cálculos
$areatriangulo = ($base * $altura) / 2;
$areaquadrado = $lado * $lado;

// Exibição
echo "<p>Valores:</p>";
echo "<p><code>Base = $base</code>, <code>Altura = $altura</code>, <code>Lado = $lado</code></p>";

echo "<div class='resultado'>";
echo "A área do triângulo é: <strong>$areatriangulo</strong><br>";
echo "A área do quadrado é: <strong>$areaquadrado</strong>";
echo "</div>";

echo "</div>";

// Exercício: Bhaskara
echo "<div class='exercicio'>";
echo "<h3>Formula de Bhaskara</h3>";

$a = 2;
$b = -3;
$c = -5;

$delta = pow($b, 2) - 4 * $a * $c;
$x1 = (-$b + sqrt($delta)) / (2 * $a);
$x2 = (-$b - sqrt($delta)) / (2 * $a);

echo "<p>Valores:</p>";
echo "<p><code>a = $a</code>, <code>b = $b</code>, <code>c = $c</code></p>";
echo "<p><code>Δ = $delta</code></p>";

echo "<div class='resultado'>";
echo "As raízes da equação são:<br>";
echo "<strong>x₁ = $x1</strong><br>";
echo "<strong>x₂ = $x2</strong>";
echo "</div>";

echo "</div>";

echo "<div class='exercicio'>";
echo "<h3>Quadrado de um número</h3>";
$num1 = 15;
$quad = pow($num1, 2);
echo "<p>Valor: <code>$num1</code></p>";
echo "<div class='resultado'>O quadrado do número é: <strong>$quad</strong></div>";
echo "</div>";


     
        // ----------------------------------------------------
        // Exercício Exemplo: Par ou Impar
        echo "<div class='exercicio'>";
        echo "<h3>Par ou Impar</h3>";
        $numeroCheck = 5;
        echo "<p>Número: <code>$numeroCheck</code></p>";
        $resultadoCheck = "";
        if ($numeroCheck % 2 == 0) {
            $resultadoCheck = "Par";
         } else {
            $resultadoCheck = "Impar";
        }
        echo "<div class='resultado'>O número é: <strong>$resultadoCheck</strong></div>";
        echo "</div>";


 






















    
        // ----------------------------------------------------
        // Exercício com: Switch
        echo "<div class='exercicio'>";
        echo "<h3>Cor Preferida (Switch)</h3>";
        $corNum = 2; // 1 = Azul
        echo "<p>Número da Cor Preferida: <code>$corNum</code></p>";
        $corNome = "";
        switch ($corNum) {
            case 1: $corNome = "Azul"; break;
            case 2: $corNome = "Verde"; break;
            case 3: $corNome = "Amarelo"; break;
            case 4: $corNome = "Laranja"; break;
            case 5: $corNome = "Branco"; break;
            case 6: $corNome = "Preto"; break;
            case 7: $corNome = "Lilás"; break;
            default: $corNome = "Cor inválida";
        }
        echo "<div class='resultado'>Cor Preferida: <strong>$corNome</strong></div>";
        echo "</div>";


     
        // ----------------------------------------------------
        // Lista dos pares entre 0 e 10 (For)
        echo "<div class='exercicio'>";
        echo "<h3>Lista de pares entre 0 e 10(For)</h3>";
        echo "<div class='resultado'>";
        for ($i = 0; $i <= 10; $i+=2) {
            echo "<strong>$i</strong> ";
        }
        echo "</div>";
        echo "</div>";


  
        // Fim do bloco PHP
        // Exercício 5 – Positivo ou Negativo
echo "<div class='exercicio'>";
echo "<h3>Positivo ou Negativo</h3>";
$num = -3;
echo "<p>Valor: <code>$num</code></p>";
if ($num > 0) {
    $resultado = "Positivo";
} elseif ($num < 0) {
    $resultado = "Negativo";
} else {
    $resultado = "Zero";
}
echo "<div class='resultado'>O número é: <strong>$resultado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 6 – Maioridade
echo "<div class='exercicio'>";
echo "<h3>Maioridade</h3>";
$idade = 17;
echo "<p>Idade: <code>$idade</code></p>";
$resultado = ($idade >= 18) ? "Maior de idade" : "Menor de idade";
echo "<div class='resultado'>Resultado: <strong>$resultado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 7 – Aprovação
echo "<div class='exercicio'>";
echo "<h3>Aprovação</h3>";
$media = 5.5;
echo "<p>Média final: <code>$media</code></p>";
$resultado = ($media >= 6.0) ? "Aprovado" : "Reprovado";
echo "<div class='resultado'>Status: <strong>$resultado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 8 – Maior de Dois
echo "<div class='exercicio'>";
echo "<h3>Maior de Dois</h3>";
$a = 12;
$b = 7;
echo "<p>Valores: <code>$a</code> e <code>$b</code></p>";
$maior = ($a > $b) ? $a : $b;
echo "<div class='resultado'>O maior número é: <strong>$maior</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 9 – Dia da Semana (Switch Case)
echo "<div class='exercicio'>";
echo "<h3>Dia da Semana</h3>";
$dia = 3;
echo "<p>Valor: <code>$dia</code></p>";
switch ($dia) {
    case 1: $nome = "Domingo"; break;
    case 2: $nome = "Segunda-feira"; break;
    case 3: $nome = "Terça-feira"; break;
    case 4: $nome = "Quarta-feira"; break;
    case 5: $nome = "Quinta-feira"; break;
    case 6: $nome = "Sexta-feira"; break;
    case 7: $nome = "Sábado"; break;
    default: $nome = "Número inválido";
}
echo "<div class='resultado'>Hoje é: <strong>$nome</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 10 – Vogal ou Consoante
echo "<div class='exercicio'>";
echo "<h3>Vogal ou Consoante</h3>";
$letra = 'E';
$letra = strtolower($letra);
echo "<p>Letra: <code>$letra</code></p>";
if (in_array($letra, ['a', 'e', 'i', 'o', 'u'])) {
    $tipo = "Vogal";
} else {
    $tipo = "Consoante";
}
echo "<div class='resultado'>A letra é: <strong>$tipo</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 11 – Status do Pedido
echo "<div class='exercicio'>";
echo "<h3>Status do Pedido</h3>";
$status = "em_preparacao";
echo "<p>Status: <code>$status</code></p>";
switch ($status) {
    case "aguardando": $msg = "Seu pedido está aguardando confirmação."; break;
    case "em_preparacao": $msg = "Seu pedido está sendo preparado."; break;
    case "enviado": $msg = "Seu pedido foi enviado."; break;
    case "concluido": $msg = "Pedido concluído com sucesso!"; break;
    default: $msg = "Status desconhecido.";
}
echo "<div class='resultado'>$msg</div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 12 – Contagem 1 a 10 (for)
echo "<div class='exercicio'>";
echo "<h3>Contagem de 1 a 10</h3>";
echo "<div class='resultado'>";
for ($i = 1; $i <= 10; $i++) {
    echo "$i ";
}
echo "</div></div>";

// ----------------------------------------------------
// Exercício 13 – Pares de 1 a 20 (for)
echo "<div class='exercicio'>";
echo "<h3>Números Pares de 1 a 20</h3>";
echo "<div class='resultado'>";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) echo "$i ";
}
echo "</div></div>";

// ----------------------------------------------------
// Exercício 14 – Tabuada
echo "<div class='exercicio'>";
echo "<h3>Tabuada</h3>";
$num = 7;
echo "<p>Número: <code>$num</code></p>";
echo "<div class='resultado'>";
for ($i = 1; $i <= 10; $i++) {
    echo "$num x $i = " . ($num * $i) . "<br>";
}
echo "</div></div>";

// ----------------------------------------------------
// Exercício 15 – Contagem Regressiva (while)
echo "<div class='exercicio'>";
echo "<h3>Contagem Regressiva</h3>";
$i = 10;
echo "<div class='resultado'>";
while ($i >= 1) {
    echo "$i ";
    $i--;
}
echo "</div></div>";

// ----------------------------------------------------
// Exercício 16 – Soma até 100 (while)
echo "<div class='exercicio'>";
echo "<h3>Soma de 1 até 100</h3>";
$i = 1;
$soma = 0;
while ($i <= 100) {
    $soma += $i;
    $i++;
}
echo "<div class='resultado'>A soma total é: <strong>$soma</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 17 – Sorteio Simples (do while)
echo "<div class='exercicio'>";
echo "<h3>Sorteio Simples</h3>";
$tentativas = 0;
do {
    $num = rand(1, 10);
    $tentativas++;
} while ($num != 5);
echo "<div class='resultado'>Número sorteado: <strong>$num</strong><br>Tentativas: <strong>$tentativas</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 18 – Lista de Frutas (array)
echo "<div class='exercicio'>";
echo "<h3>Lista de Frutas</h3>";
$frutas = ["Maçã", "Banana", "Laranja", "Uva", "Manga"];
echo "<ul class='resultado'>";
foreach ($frutas as $fruta) {
    echo "<li>$fruta</li>";
}
echo "</ul></div>";

// ----------------------------------------------------
// Exercício 19 – Soma de Array
echo "<div class='exercicio'>";
echo "<h3>Soma de Números em um Array</h3>";
$numeros = [4, 7, 10, 2, 5];
$soma = array_sum($numeros);
echo "<p>Números: <code>" . implode(', ', $numeros) . "</code></p>";
echo "<div class='resultado'>Soma total: <strong>$soma</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 20 – Array Associativo (Aluno)
echo "<div class='exercicio'>";
echo "<h3>Informações do Aluno</h3>";
$aluno = [
    "nome" => "Rafael",
    "idade" => 17,
    "curso" => "Informática"
];
echo "<div class='resultado'>";
echo "Nome: <strong>{$aluno['nome']}</strong><br>";
echo "Idade: <strong>{$aluno['idade']}</strong><br>";
echo "Curso: <strong>{$aluno['curso']}</strong>";
echo "</div></div>";
?>
    </div>
</body>
</html>