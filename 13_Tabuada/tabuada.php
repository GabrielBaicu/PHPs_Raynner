<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuadas</title>
</head>
<body>
    <h3>Gerador de tabuada</h3>
    <form method="post">
        <label>Numero de início: <br><input type="text" name="n1" required></label>
        <p></p>
        <label>Numero do final: <br><input type="text" name="n2" required></label>
        <p></p>
        <input type="submit" value="Gerar tabuada">
    </form>

    <?php

    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];

        for ($e = $n1; $e <= $n2; $e++) {
        echo "<br>";
        echo "Tabuada do número $e <br>";
            for ($i = 1; $i <= 10; $i++) {
            $resul = $i * $e;
            echo "$i X $e = $resul <br>";
            }
        }
        
    }

    ?>
</body>
</html>