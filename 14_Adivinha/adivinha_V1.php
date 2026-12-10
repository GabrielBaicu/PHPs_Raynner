<?php
session_start();

// verifica se o formulário foi enviado e se os valores R1 e R2 estão definidos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['R1'], $_POST['R2'])) {
    $_SESSION['adivinha_resultado'] = [
        'R1' => (int) $_POST['R1'],
        'R2' => (int) $_POST['R2'],
    ];

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// pega o resultado da sessão, usa ele e depois remove
$resultado = $_SESSION['adivinha_resultado'] ?? null;
unset($_SESSION['adivinha_resultado']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adivinhador</title>
    <link rel="stylesheet" href="../_css/Adivinha.css">
</head>

<body>
    <?php

    ?>
    <fieldset>
        <legend>Adivinhador</legend>
        <form method="post">
            <!-- Primeira pergunta -->
            <label>Escolha um numero <b>inteiro</b> entre -500 e +500 :<p></p><input type="number" min="-500" max="500"
                    placeholder="Ex: Número de Graham" name="R1" required></label>
            <p></p>
            <?php
            // mostra o numero escolido
            if ($resultado !== null) {
                echo "Seu numero: " . $resultado['R1'];
            }
            ?>
            <!-- segunda pergunta -->
            <p></p>
            <label>Seu numero existe?</label>
            <p></p>
            <label><input type="radio" name="R2" value="1" required> Sim </label>
            <p></p>
            <label><input type="radio" name="R2" value="0"> Não </label>
            <p></p>
            <input type="submit" value="Enviar respostas">
            <p></p>
            <label>Resposta: </label>
            <?php
            // verifica a resposta e mostra a mensagem correspondente
            if ($resultado !== null) {
                if ($resultado['R2'] === 1) {
                    echo "Tá certo, se você pensou nesse numero ele existe";
                } elseif ($resultado['R2'] === 0) {
                    echo "Mentira, se você pensou nesse numero ele existe";
                } else {
                    echo "     ";
                }

            }

            ?>

        </form>
    </fieldset>

    <section class="identificador">
        <!-- começa a identificar o numero -->
        <h1>Identificador</h1>
        <p></p>
        <!-- garantir que o formulario fique escondido -->
        <div id="iden" <?php if ($resultado !== null) {
            echo 'hidden';
        } ?>>
            <div class="adivinhacao">
                <?php
                // valida se a variavel tem algum valor
                if ($resultado !== null) {
                    $R1 = $resultado['R1'];

                    // for que repete ate achar o seu numero
                    for ($i = -500; $i <= 501; $i++) {
                        echo "Identificador: $i <br>";
                        if ($i == $R1) {
                            echo "Seu numero é: $i <br>";
                            echo "=====================================<br>";
                            break;
                        } else {
                            echo "Esse não é o seu numero <br>";
                            echo "=====================================<br>";
                        }
                    }
                }
                ?>
            </div>
        </div>
    </section>
    <!-- tempo de resposta ate aparecer o identificador -->
    <?php if ($resultado !== null): ?>
        <script>
            window.setTimeout(() => {
                document.getElementById('iden').hidden = false;
            }, 2500);
        </script>
    <?php endif; ?>
</body>

</html>