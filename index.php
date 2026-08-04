<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Body Prime</title>
</head>
<body>
    <h1>Body Prime</h1>
    <p>Melhor academia para você e sua família</p>
   <?php 
            $empresa = "Body Prime"; 
            $ValorMen = 159.99;  
            $DiasFun = 7; 
            echo "O nome da Academia ideal para você é: $empresa<br>";
            echo "O valor da nossa mensalidade mensal é de: $ValorMen<br>";
            echo "Dias que a academia está funcionando/ativa: $DiasFun<br>";
   ?>     
    <br>
    <h1>Cálculos da empresa</h1>
    <?php 
        $anoAtual = 2026; //Ano atual
        $anoFundacao = 2000;  //Ano da fundação

        $FunContrat = 30;  //Quantidade de funcionários contratados
        $FunDemit = 10; //Quantidade de funcionários demitidos

        $idadeEmpresa = $anoAtual - $anoFundacao;

        $QuantFuncionarios = $FunContrat - $FunDemit;
        
        //Calculo aritmétrico com concatenação sobre quantos anos a empresa tem
        echo "A empresa tem: ". $anoAtual - $anoFundacao. " anos<br>";

        //Calculo artmétrico com concatenação sobre quantos funcionários tem atualmente
        echo "Teria: ". $FunContrat + $FunDemit. " funcionários na empresa caso não tivesse ocorridos demissões:<br>";
        
        //Comparação
        echo $QuantFuncionarios > 5 ? "Mais que 5":"Menor que 5";
        
    
    ?>
 </body>
</html>