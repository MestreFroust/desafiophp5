<?php

$campanha = "";
$premio = "";
$valor = "";
$data = "";
$quantidade = "";
$imagemData = "";

if (isset($_POST['campanha'])) {
    $campanha = $_POST['campanha'];
}

if (isset($_POST['premio'])) {
    $premio = $_POST['premio'];
}

if (isset($_POST['valor'])) {
    $valor = $_POST['valor'];
}

if (isset($_POST['data'])) {
    $data = $_POST['data'];
}

if (isset($_POST['quantidade'])) {
    $quantidade = $_POST['quantidade'];
}

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['imagem']['tmp_name'];
    $type = mime_content_type($tmpName);
    if (strpos($type, 'image/') === 0) {
        $imagemData = 'data:' . $type . ';base64,' . base64_encode(file_get_contents($tmpName));
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Rifas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f7fb;
            color: #1f2937;
        }

        h2 {
            margin-bottom: 16px;
            color: #0f172a;
        }

        form {
            background: #ffffff;
            padding: 20px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            max-width: 520px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        form div {
            margin-bottom: 14px;
        }

        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        form input[type="text"],
        form input[type="date"],
        form input[type="number"],
        form input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #f8fafc;
            box-sizing: border-box;
        }

        form input[type="submit"],
        .print-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            padding: 12px 18px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: background-color 0.18s ease;
        }

        form input[type="submit"]:hover,
        .print-button:hover {
            background-color: #1d4ed8;
        }

        .ticket {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
            max-width: 520px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .ticket-details {
            flex: 1;
            font-size: 14px;
            line-height: 1.5;
        }

        .ticket-details strong {
            display: block;
            margin-bottom: 4px;
            color: #0f172a;
        }

        .ticket img {
            width: 80px;
            height: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            object-fit: contain;
        }

        @media print {
            .print-button,
            form {
                display: none;
            }

            body {
                background: #fff;
            }
        }
    </style>
</head>
<body>
    <h2>Gerador de Rifas</h2>

    <form method="post" enctype="multipart/form-data">
        Nome da Campanha: <br> <input type="text" name="campanha" value="<?= $campanha ?>"><br><br>
        Prêmio: <br> <input type="text" name="premio" value="<?= $premio ?>"><br><br>
        Valor da Rifa: <br> <input type="text" name="valor" value="<?= $valor ?>"><br><br>
        Data do Sorteio: <br> <input type="date" name="data" value="<?= $data ?>"><br><br>
        Quantidade de Rifas: <br> <input type="number" min="50" max="500" name="quantidade" value="<?= $quantidade ?>"><br><br>
        Imagem do Prêmio (opcional): <br> <input type="file" name="imagem" accept="image/*"><br><br>
        <input type="submit" value="Gerar Rifas">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo "<h3>Rifas Geradas:</h3>";
        echo "<button type=\"button\" class=\"print-button\" onclick=\"window.print()\">Imprimir Bilhetes</button>";
        echo "<div style=\"margin-top: 15px;\">";
        for ($i = 1; $i <= $quantidade; $i++) {
            $numero = str_pad($i, 3, "0", STR_PAD_LEFT);
            echo "<div class=\"ticket\">";
            echo "<div class=\"ticket-details\">";
            echo "<strong>Rifa #$numero</strong><br>";
            echo "Campanha: $campanha<br>";
            echo "Prêmio: $premio<br>";
            echo "Valor: R$ $valor<br>";
            echo "Data do Sorteio: $data<br>";
            echo "</div>";
            if ($imagemData) {
                echo "<img src=\"$imagemData\" alt=\"Prêmio\">";
            }
            echo "</div>";
        }
        echo "</div>";
    }
    ?>

</body>
</html>