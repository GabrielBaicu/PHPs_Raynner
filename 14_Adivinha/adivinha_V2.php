<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['R1'], $_POST['R2'], $_POST['E1'], $_POST['E2'])) {
    $valoresEnviados = [
        'R1' => (int) $_POST['R1'],
        'R2' => (int) $_POST['R2'],
        'E1' => (int) $_POST['E1'],
        'E2' => (int) $_POST['E2'],
    ];

    if ($valoresEnviados['E1'] > $valoresEnviados['E2']) {
        $erro = 'O primeiro número do intervalo deve ser menor ou igual ao segundo.';
    } elseif ($valoresEnviados['R1'] < $valoresEnviados['E1'] || $valoresEnviados['R1'] > $valoresEnviados['E2']) {
        $erro = 'O número escolhido deve estar dentro do intervalo informado.';
    } else {
        $_SESSION['adivinha_copy_resultado'] = $valoresEnviados;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

$resultado = $_SESSION['adivinha_copy_resultado'] ?? null;
unset($_SESSION['adivinha_copy_resultado']);
$valoresFormulario = $resultado ?? $valoresEnviados ?? [];
$E1 = $valoresFormulario['E1'] ?? -500;
$E2 = $valoresFormulario['E2'] ?? 500;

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
            <label>Escolha o intervalo de numeros para o computado adivinhar.</label>
            <p></p>
            <label>Primeiro o menor numero:</label>
            <p></p><input type="number" id="E1" name="E1"  step="1" value="<?php echo $E1; ?>" required>
            <p></p><label>Segundo o maior numero:</label>
            <p></p><input type="number" id="E2" name="E2"  step="1" value="<?php echo $E2; ?>" required>
            <p></p>

            
            <label>Escolha um numero <b>inteiro</b> entre
                <span id="limite-inferior"><?php echo $E1; ?></span> e
                <span id="limite-superior"><?php echo $E2; ?></span>:
                <p></p><input type="number" id="R1" name="R1" min="<?php echo $E1; ?>" max="<?php echo $E2; ?>"
                    step="1" placeholder="Ex: Número de Graham" required>
            </label>
            <?php if (isset($erro)): ?>
                <p role="alert"><?php echo $erro; ?></p>
            <?php endif; ?>
            <p></p>
            <?php
            // mostra o numero escolido
            if ($resultado !== null) {
                echo "Seu numero: " . $resultado['R1'];
            }
            ?>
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
                    $E1 = $resultado['E1'];
                    $E2 = $resultado['E2'];

                    // for que repete ate achar o seu numero
                    for ($i = $E1; $i <= $E2; $i++) {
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
    <script>
        const limiteInferior = document.getElementById('E1');
        const limiteSuperior = document.getElementById('E2');
        const numeroParaProcurar = document.getElementById('R1');

        function atualizarIntervalo() {
            document.getElementById('limite-inferior').textContent = limiteInferior.value;
            document.getElementById('limite-superior').textContent = limiteSuperior.value;
            numeroParaProcurar.min = limiteInferior.value;
            numeroParaProcurar.max = limiteSuperior.value;
        }

        limiteInferior.addEventListener('input', atualizarIntervalo);
        limiteSuperior.addEventListener('input', atualizarIntervalo);
    </script>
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