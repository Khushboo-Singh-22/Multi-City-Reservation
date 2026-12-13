
<?php
function cityFare($city) {
    $fares = [
        "Delhi" => 4000,
        "Mumbai" => 3500,
        "Dubai" => 12000,
        "London" => 25000
    ];

    return $fares[$city] ?? 0;
}

function calculateLayover($numCities) {
    if ($numCities > 1) {
        return ($numCities - 1) * 2000;
    }

    return 0;
}

$total = 0;
$layoverCost = 0;
$baseFare = 0;
$selectedCities = [];
$addons = [];
$name = "";
$notes = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $type = "One-Way Multi-City";
    $addons = $_POST["addons"] ?? [];
    $selectedCities = $_POST["cities"] ?? [];
    $notes = trim($_POST["notes"] ?? "");

    // Validate passenger name
    if ($name == "") {
        $error = "Please enter passenger name.";
    } elseif (count($selectedCities) < 1 || count($selectedCities) > 3) {
        $error = "Please select minimum 1 and maximum 3 cities.";
    } else {

        // Calculate city fares
        foreach ($selectedCities as $city) {
            $baseFare += cityFare($city);
        }

        // Calculate layover cost
        $layoverCost = calculateLayover(count($selectedCities));

        // Final fare
        $total = $baseFare + $layoverCost;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Multi-City Reservation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Multi-City Reservation</h2>

    <form method="POST">

        <label>Passenger Name:</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($name) ?>" required>

        <label>Flight Type:</label>
        <input type="text" value="One-Way Multi-City" readonly>

        <label>Add-ons:</label>
        <div class="options">
            <label>
                <input type="checkbox" name="addons[]" value="Meal"
                <?= in_array("Meal", $addons) ? "checked" : "" ?>>
                Meal
            </label>

            <label>
                <input type="checkbox" name="addons[]" value="Wi-Fi"
                <?= in_array("Wi-Fi", $addons) ? "checked" : "" ?>>
                Wi-Fi
            </label>
        </div>

        <label>Select up to 3 cities:</label>
        <div class="options">
            <?php
            $cityList = ["Delhi", "Mumbai", "Dubai", "London"];

            foreach ($cityList as $city) {
                $checked = in_array($city, $selectedCities) ? "checked" : "";
                echo "<label>
                    <input type='checkbox' name='cities[]'
                    value='" . htmlspecialchars($city) . "' $checked>
                    " . htmlspecialchars($city) . "
                </label>";
            }
            ?>
        </div>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Notes:</label>
        <textarea name="notes"><?= htmlspecialchars($notes) ?></textarea>

        <button type="submit">Calculate Reservation Fare</button>

    </form>

    <?php if ($error != ""): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && $error == ""): ?>

        <div class="result">

            <h3>Reservation Details</h3>

            <p><b>Passenger Name:</b>
                <?= htmlspecialchars($name) ?></p>

            <p><b>Flight Type:</b> One-Way Multi-City</p>

            <p><b>Add-ons:</b>
                <?= !empty($addons)
                    ? htmlspecialchars(implode(", ", $addons))
                    : "Not selected" ?>
            </p>

            <p><b>Selected Cities:</b>
                <?= htmlspecialchars(implode(", ", $selectedCities)) ?>
            </p>

            <p><b>Notes:</b>
                <?= htmlspecialchars($notes) ?></p>

            <hr>

            <p>City Fare: ₹<?= number_format($baseFare) ?></p>

            <p>Layover Cost: ₹<?= number_format($layoverCost) ?></p>

            <h3>Final Total: ₹<?= number_format($total) ?></h3>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
