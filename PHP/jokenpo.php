<?php

$opcaoApp = "";
$imagemApp = "gemAlert.webp";
$imgDir = "../Img/";
$txtResult = "Escolha uma opção abaixo para jogar!";

if (isset($_POST['opcao'])) {
    $opcaoSelecionada = $_POST['opcao'];

    $opcoes = ["pedra", "papel", "tesoura"];
    $opcaoApp = $opcoes[array_rand($opcoes)];

    switch ($opcaoApp) {
        case "pedra":
            $imagemApp = "pedra.png";
            break;
        case "papel":
            $imagemApp = "papel.png";
            break;
        case "tesoura":
            $imagemApp = "tesoura.png";
            break;
    }

    if (($opcaoApp == "tesoura" && $opcaoSelecionada == "papel") ||
        ($opcaoApp == "papel" && $opcaoSelecionada == "pedra") ||
        ($opcaoApp == "pedra" && $opcaoSelecionada == "tesoura")) {
        $txtResult = "Você PERDEU";
    } elseif (($opcaoSelecionada == "tesoura" && $opcaoApp == "papel") ||
              ($opcaoSelecionada == "papel" && $opcaoApp == "pedra") ||
              ($opcaoSelecionada == "pedra" && $opcaoApp == "tesoura")) {
        $txtResult = "Você GANHOU";
    } else {
        $txtResult = "Vocês EMPATARAM";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jokenpô</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            max-width: 500px;
            margin: 30px auto;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .img-app {
            width: 150px;
            height: 150px;
            object-fit: contain;
            margin: 20px 0;
        }
        .resultado {
            font-size: 1.4rem;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 30px;
        }
        .opcoes-container {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .btn-escolha {
            width: 100px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            background: none;
            border: 2px solid transparent;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s;
            padding: 8px;
            border-radius: 12px;
        }
        .btn-escolha:hover {
            transform: scale(1.05);
            border-color: #007bff;
        }
        .btn-escolha img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        .btn-escolha .label-opcao {
            margin-top: 8px;
            font-size: 0.9rem;
            color: #333;
            text-transform: capitalize;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Jokenpô</h1>
    <p>Escolha do App:</p>
    
    <img src="<?php echo $imgDir . $imagemApp; ?>" alt="Escolha do App" class="img-app">

    <div class="resultado"><?php echo $txtResult; ?></div>

    <form action="" method="POST" class="opcoes-container">
        <button type="submit" name="opcao" value="pedra" class="btn-escolha">
            <img src="<?php echo $imgDir . "pedra.png"; ?>" alt="Pedra">
            <span class="label-opcao">Pedra</span>
        </button>
        <button type="submit" name="opcao" value="papel" class="btn-escolha">
            <img src="<?php echo $imgDir . "papel.png"; ?>" alt="Papel">
            <span class="label-opcao">Papel</span>
        </button>
        <button type="submit" name="opcao" value="tesoura" class="btn-escolha">
            <img src="<?php echo $imgDir . "tesoura.png"; ?>" alt="Tesoura">
            <span class="label-opcao">Tesoura</span>
        </button>
    </form>
</div>

</body>
</html>