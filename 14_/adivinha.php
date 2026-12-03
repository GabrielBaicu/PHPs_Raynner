<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adivinhador</title>
    <link rel="stylesheet" href="../_css/14_Adivinha.css">
</head>

<body>
    <?php

    ?>
    <fieldset>
        <legend>Adivinhador</legend>
        <form method="post">
            <label>Escolha um numero <b>inteiro</b> entre -5000 e +5000 :<p></p><input type="number"
                    placeholder="Ex: Número de Graham" name="R1" required></label>
            <p></p>
            <?php
            if (isset($_POST['R1'])) {
                $R1 = $_POST['R1'];
                echo "Seu numero: $R1";
            }
            ?>
            <p></p>
            <label>Seu numero existe?</label>
            <p></p>
            <label><input type="radio" name="R2" value="1" required> Sim </label>
            <p></p>
            <label><input type="radio" name="R2" value="0"> Não </label>
            <p></p>
            <input type="submit" value="Enviar primeira pergunta">
            <p></p>
            <label>Resposta: </label>
            <?php
            if (isset($_POST['R1'])) {
                $R2 = $_POST['R2'];

                if ($R2 == 1) {
                    echo "Mentira curió.Te digo verdade!";
                } elseif ($R2 == 0) {
                    echo "Mentira!";
                } else {
                    echo "     ";
                }

            }

            ?>

        </form>
    </fieldset>
    <div>
        <h1>Identificador</h1>
        <p></p>
        <div>
            <?php

            if (isset($_POST['R1'])) {
                $R1 = (int) $_POST['R1'];

                for ($i = -5000; $i <= 5000; $i++) {
                    echo "Identificador: $i <br>";
                    if ($i == $R1) {
                        echo "Seu numero é: $i <br>";
                        echo "==========================<br>";
                        break;
                    } else {
                        echo "Esse não é o seu numero <br>";
                        echo "==========================<br>";
                    }
                }
            }
            ?>
        </div>
    </div>
</body>

</html>