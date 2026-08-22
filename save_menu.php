<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$menuDate = $_POST["menu_date"] ?? "";
$lunchMenu = trim($_POST["lunch_menu"] ?? "");
$dinnerMenu = trim($_POST["dinner_menu"] ?? "");


if (!$menuDate) {
    die("Menu date is required.");
}

if (!$lunchMenu) {
    die("Lunch menu is required.");
}

if (!$dinnerMenu) {
    die("Dinner menu is required.");
}


/*
   INSERT new menu.

   If the date already exists,
   UPDATE the existing menu.
*/

$sql = "
    INSERT INTO daily_menu
        (menu_date, lunch_menu, dinner_menu)

    VALUES
        (?, ?, ?)

    ON DUPLICATE KEY UPDATE

        lunch_menu = VALUES(lunch_menu),
        dinner_menu = VALUES(dinner_menu)
";


$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sss",
    $menuDate,
    $lunchMenu,
    $dinnerMenu
);


if ($stmt->execute()) {

    header(
        "Location: admin.php?date=" .
        urlencode($menuDate) .
        "&saved=1"
    );

    exit;

} else {

    die("Unable to save menu.");

}

?>