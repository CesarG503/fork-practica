<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora IMC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2 class="title">Calculadora de IMC</h2>
        <form method="post" class="form-imc">
            <label for="peso" class="label">Peso (kg):</label>
            <input type="number" step="0.01" name="peso" id="peso" required class="input"><br>
            <label for="altura" class="label">Altura (m):</label>
            <input type="number" step="0.01" name="altura" id="altura" required class="input"><br>
            <input type="submit" value="Calcular IMC" class="button">
        </form>
    </div>
</body>
</html>