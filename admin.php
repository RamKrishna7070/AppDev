<?php
require_once "db.php";

$selectedDate = $_GET['date'] ?? date('Y-m-d');

$lunch = "";
$dinner = "";

$stmt = $conn->prepare(
    "SELECT lunch_menu, dinner_menu
     FROM daily_menu
     WHERE menu_date = ?"
);

$stmt->bind_param("s", $selectedDate);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $lunch = $row['lunch_menu'];
    $dinner = $row['dinner_menu'];
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Godkery Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-yellow-50 min-h-screen p-4">

<div class="max-w-xl mx-auto">

    <div class="bg-white rounded-2xl shadow-xl p-6">

        <!-- Header -->

        <h1 class="text-3xl font-bold text-center text-green-700 mb-2">
            🍱 Godkery Admin
        </h1>

        <p class="text-center text-gray-600 mb-6">
            Daily Menu Management
        </p>


        <!-- Menu Form -->

        <form action="save_menu.php" method="POST">


            <!-- Date -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2">
                    📅 Menu Date
                </label>

                <input
                    type="date"
                    name="menu_date"
                    value="<?php echo htmlspecialchars($selectedDate); ?>"
                    required
                    class="border border-gray-300 rounded-lg p-3 w-full"
                >

            </div>


            <!-- Lunch -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2">
                    ☀️ Lunch Menu
                </label>

                <textarea
                    name="lunch_menu"
                    rows="4"
                    required
                    placeholder="Example: Roti, Aloo Sabji, Dal, Rice, Salad"
                    class="border border-gray-300 rounded-lg p-3 w-full"
                ><?php echo htmlspecialchars($lunch); ?></textarea>

            </div>


            <!-- Dinner -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2">
                    🌙 Dinner Menu
                </label>

                <textarea
                    name="dinner_menu"
                    rows="4"
                    required
                    placeholder="Example: Roti, Paneer Sabji, Dal, Rice, Salad"
                    class="border border-gray-300 rounded-lg p-3 w-full"
                ><?php echo htmlspecialchars($dinner); ?></textarea>

            </div>


            <!-- Save Button -->

            <button
                type="submit"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-full w-full"
            >
                💾 Save Menu
            </button>

        </form>

    </div>

</div>

</body>

</html>