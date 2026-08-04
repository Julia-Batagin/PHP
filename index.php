<?php 
$empresa = "JB Nails";
echo "Nome da empresa: $empresa<br>";
var_dump($empresa); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Como usar $ como variável<br> Como usar "var_dump </title>
</head>
<body>
    <pre>
        <?php 
            $empresa = "JB Nails"; //Isso é uma string
            $NumFun = 10;  //Isso é um inteiro
            $ValorMer = 3456.87;  //Isso é um float
            $ativa = true;  //Isso é um booleano //Booleano é verdadeiro/falso
            var_dump($empresa); //var_dump é utilizado para exibir o tipo e o conteúdo da variável utilizado para análises e testes;
            var_dump($NumFun);
            var_dump($ValorMer);
            var_dump($ativa);
            // %empresa = "XYA", //Posso mudar o nome da variável, por ser uma variável
            // echo 'Python é "Sabor" progamação!'; //Para aparecer as aspas é preciso colocar aspa sozinha na mensagem inteira
            echo "O nome da empresa é: $empresa<br>";
            echo "Quantidade de Funcionários: $NumFun<br>";
            echo "Empresa ativa?: $ativa<br>";
            echo "Valor de mercado R$; $ValorMer<br>";
            echo "Empresa Ativa?: " , $ativa ? "Sim": "Não" , 
            "<br>"; //Ternário ","  Concatena , variável ? Verdadeiro:Falso
            define("nomeEmpresa","MinhaEmpresaMinhaVida")
        ?> 

    </pre>
</body>
</html>
