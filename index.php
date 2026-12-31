
<?php
require 'connect.php';

// INSERT DATA
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $bus_name = $_POST['bus_name'];
    $seats = $_POST['seats'];
    $city_id = $_POST['city_id'];

    $sql = "INSERT INTO exam_buses
            (bus_name, seats, city_id)
            VALUES
            (:name, :seats, :city)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $bus_name,
        ':seats' => $seats,
        ':city' => $city_id
    ]);

    header('Location: index.php');
    exit;
}

// SELECT DATA USING INNER JOIN
$sql = "SELECT
            exam_buses.bus_name,
            exam_buses.seats,
            exam_cities.city_name

        FROM exam_buses

        INNER JOIN exam_cities

        ON exam_buses.city_id = exam_cities.city_id";

$stmt = $pdo->query($sql);

$bus_names = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Buses</title>
</head>

<body>

<h1>Buses</h1>

<form method="POST">

    <label>bus_name:</label>
    <input type="text" name="bus_name" required>

    <label>seats:</label>
    <input type="number" name="seats" required>

    <label>city:</label>

    <select name="city_id" required>
        <option value="1">Kathmandu</option>
        <option value="2">Pokhara</option>
        <option value="3">Chitwan</option>
        <option value="4">Dharan</option>
        <option value="5">Butwal</option>
    </select>

    <button type="submit">Add</button>

</form>

<h2>Bus Records</h2>

<table border="1">

    <tr>
        <th>bus_name</th>
        <th>seats</th>
        <th>cityname</th>
    </tr>

    <?php foreach ($bus_names as $names): ?>

    <tr>

        <td>
            <?= htmlspecialchars($names['bus_name']) ?>
        </td>

        <td>
            <?= htmlspecialchars($names['seats']) ?>
        </td>

        <td>
            <?= htmlspecialchars($names['city_name']) ?>
        </td>

    </tr>

    <?php endforeach; ?>

</table>

</body>
</html>
