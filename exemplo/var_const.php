<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Const_var</title>
</head>
<body>
    <?php
    /*int = numero,
      string = caractere,
      boleano = true/ false,
      float = 0.0*/

    $aluno = "Arnoldo";
    $idade = "130";
    // const instituicao= "Cetam";
    // const inicia com a palavra "Define" 
    // entre aspas duplas 
    // 1º constante
    // 2º valor 
    define("instituicao", "Cetro de Educação Tecnico do Amazonas");
    echo "Ola aluno, $aluno $idade bem vindo ao " . instituicao;


    ?>
    
</body>
</html>