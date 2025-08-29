<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora IMC</title>
</head>
<body>
    <h2>Calculadora de IMC</h2>
    <form method="post">
        <label for="peso">Peso (kg):</label>
        <input type="number" step="0.01" name="peso" id="peso" required><br><br>
        <label for="altura">Altura (m):</label>
        <input type="number" step="0.01" name="altura" id="altura" required><br><br>
        <input type="submit" value="Calcular IMC">
    </form>
</body>
</html>