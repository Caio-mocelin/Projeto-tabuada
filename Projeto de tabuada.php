<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada em PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-size: 18px;
        }

        input[type="number"] {
            padding: 10px;
            margin-top: 10px;
            width: 80%;
            font-size: 16px;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #0056b3;
        }

        .resultado {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .resultado p {
            font-size: 18px;
            margin: 5px 0;
            color: #333;
        }
    </style>
<div class="container">
</head>
<body>
        <h1>Calculadora de Tabuada</h1>
        <form method="post">
            <label for="numero">Digite um número:</label><br>
            <input type="number" name="numero" id="numero" required min=1>
            <br>
            <input type="submit" value="Calcular Tabuada">
        </form>
        <?php
        
                $numero = $_POST["numero"];
                echo "<div class='resultado'>";
                echo "<h2>Tabuada do $numero</h2>";
                for ($i = 1; $i <= 10; $i++) {
                    $resultado = $numero * $i;
                    echo "<p>$numero x $i = $resultado</p>";
                }
                echo "</div>";
        ?>
    </div>
</body>
</html>
