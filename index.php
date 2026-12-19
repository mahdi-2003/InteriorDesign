<?php
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $room = $_POST["room_type"] ?? "";
    $style = $_POST["design_style"] ?? "";
    $budget = $_POST["budget"] ?? "";
    $description = trim($_POST["description"] ?? "");

    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '') ||
        $name === "" || strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100 ||
        $phone === "" || strlen($phone) > 20 ||
        !in_array($room, ["Living Room", "Bedroom", "Kitchen", "Bathroom", "Office"], true) ||
        !in_array($style, ["Modern", "Minimalist", "Traditional", "Luxury"], true) ||
        !preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $budget) ||
        $description === "" || strlen($description) > 5000) {

        $message = "Please enter valid information.";

    } else {
        try {
            require "db.php";

            $sql = "INSERT INTO consultations
            (full_name, email, phone, room_type,
            design_style, budget, description)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $email, $phone, $room,
                $style, $budget, $description
            ]);

            $_SESSION['success'] = true;
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $message = "Unable to save your request.";
        }
    }
}

if (!empty($_SESSION['success'])) {
    $message = "Your consultation was successfully submitted!";
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modern Living Interiors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Modern Living Interiors</h1>
    <p>Transform your space into your dream home.</p>
</header>

<main>
    <h2>Request a Design Consultation</h2>
    <p>Tell us about your interior design project.</p>

    <?php if ($message): ?>
        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="token"
        value="<?= htmlspecialchars($_SESSION['token']) ?>">

        <label>Full Name
        <input type="text" name="full_name"
        maxlength="100" required>
        </label>

        <label>Email Address
        <input type="email" name="email"
        maxlength="100" required>
        </label>

        <label>Phone Number
        <input type="tel" name="phone"
        maxlength="20" required>
        </label>

        <label>Room Type
        <select name="room_type" required>
            <option>Living Room</option>
            <option>Bedroom</option>
            <option>Kitchen</option>
            <option>Bathroom</option>
            <option>Office</option>
        </select>
        </label>

        <label>Design Style
        <select name="design_style" required>
            <option>Modern</option>
            <option>Minimalist</option>
            <option>Traditional</option>
            <option>Luxury</option>
        </select>
        </label>

        <label>Estimated Budget ($)
        <input type="number" name="budget"
        min="0" max="9999999999.99"
        step="0.01" required>
        </label>

        <label>Project Description
        <textarea name="description"
        maxlength="5000" required></textarea>
        </label>

        <button type="submit">
            Submit Consultation
        </button>

    </form>
</main>

<footer>
    <p>2026 Modern Living Interiors</p>
</footer>

</body>
</html>
