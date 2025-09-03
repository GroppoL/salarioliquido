<?php

/*para rodar o php passo a passo
1)iniciar o apache
2)colocar a pasta dentro do xampp no htdocs
3) acessar o local host com o browmser acrescido da pasta do seu projeto 
*/


//echo $_POST;
//echo $_GET;

//mostra o conteudo da variavel
// var_dump($_POST);
// var_dump($_GET);

$horatrabalhada = filter_input(type: INPUT_GET, var_name: "horatrabalhada", filter: FILTER_VALIDATE_INT);
$valorhora = filter_input(type: INPUT_GET, var_name: "valorhora", filter: FILTER_VALIDATE_INT);
$imposto = "";
$salarioliquido = "";
$salbruto = "";

$salbruto = $horatrabalhada * $valorhora;

if ($salbruto >= 2000) {
    $imposto = $salbruto * 5/100;
}

else {
    $imposto = 0;
}

$salarioliquido = $salbruto - $imposto;
$mensagem =  "Seu salário bruto é de R$" . $salbruto . ", seu imposto é de R$" . $imposto . ", seu salário líquido é R$" . $salarioliquido;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>Salário</title>
</head>

<body>

    <div id="resultado">
        <h1>Salário</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>