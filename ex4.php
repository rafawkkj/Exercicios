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


        // ----------------------------------------------------
        // Exercício Exemplo: Quadrado de um número
        echo "<div class='exercicio'>";
        echo "<h3>Quadrado de um numero</h3>";
        $num1 = 15;
        $quad = pow($num1,2);
        echo "<p>Valor: <code>$num1</code></p>";
        echo "<div class='resultado'>O quadrado do numero é: <strong>$quad</strong></div>";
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
        ?>
    </div>
</body>
</html>
