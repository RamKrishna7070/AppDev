<?php

require_once "db.php";

// Use India time
date_default_timezone_set("Asia/Kolkata");

// Today's date
$today = date("Y-m-d");

// Tomorrow's date
$tomorrow = date("Y-m-d", strtotime("+1 day"));

// Customer selected menu date
$selectedMenuDate = $_GET["menu_date"] ?? $today;

// Allow only Today or Tomorrow
if ($selectedMenuDate !== $today && $selectedMenuDate !== $tomorrow) {
    $selectedMenuDate = $today;
}

// Menu heading
if ($selectedMenuDate === $today) {
    $menuTitle = "Today's Menu";
    $menuDisplayDate = date("l, d F Y", strtotime($today));
} else {
    $menuTitle = "Tomorrow's Menu";
    $menuDisplayDate = date("l, d F Y", strtotime($tomorrow));
}

// Default menu
$lunchMenu = "Menu will be updated soon.";
$dinnerMenu = "Menu will be updated soon.";

// Get selected date menu
$stmt = $conn->prepare(
    "SELECT lunch_menu, dinner_menu
     FROM daily_menu
     WHERE menu_date = ?"
);

$stmt->bind_param("s", $selectedMenuDate);
$stmt->execute();

$result = $stmt->get_result();

if ($menu = $result->fetch_assoc()) {
    $lunchMenu = $menu["lunch_menu"];
    $dinnerMenu = $menu["dinner_menu"];
}

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Godkery Veg Tiffin Order</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-yellow-50 min-h-screen p-4">
  <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">

    <!-- Brand Image -->
    <div class="flex justify-center mt-4">
      <img src="Godkery foods.jpg" alt="Godkery Brand Banner" class="rounded-xl w-1/4 object-cover shadow-md">
    </div>

    <!-- Page Title -->
    <div class="p-6">
      <h1 class="text-3xl font-bold text-center text-green-700 mb-2">Godkery Veg Tiffin 🧑‍🍳</h1>
      <p class="text-lg text-center text-gray-700 mb-2">Order Now!</p>
      <p class="text-center text-sm text-red-600 mb-4 font-medium">Morning Lunch accepted before 8am and Evening Lunch accepted before 4pm</p>
      <div class="text-center mb-6">
        <a href="weekly-planner.jpg" target="_blank" class="text-blue-600 underline text-sm">View Weekly Planner</a>
      </div>
      <!-- Menu Selection -->
      <div class="mb-4">

        <div class="flex justify-center gap-2">

          <!-- Today -->
          <a
            href="?menu_date=<?php echo $today; ?>"
            class="px-4 py-2 rounded-full font-semibold text-sm
            <?php echo $selectedMenuDate === $today
              ? 'bg-green-600 text-white'
              : 'bg-gray-200 text-gray-700'; ?>"
          >
            Today
          </a>

          <!-- Tomorrow -->
          <a
            href="?menu_date=<?php echo $tomorrow; ?>"
            class="px-4 py-2 rounded-full font-semibold text-sm
            <?php echo $selectedMenuDate === $tomorrow
              ? 'bg-green-600 text-white'
              : 'bg-gray-200 text-gray-700'; ?>"
          >
            Tomorrow
          </a>

        </div>

      </div>


      <!-- Selected Menu -->
      <div class="mb-6 border-2 border-green-200 rounded-xl p-4 bg-green-50">

        <h2 class="text-2xl font-bold text-center text-green-700 mb-2">
          🍽️ <?php echo $menuTitle; ?>
        </h2>

        <p class="text-center text-gray-600 text-sm mb-4">
          <?php echo $menuDisplayDate; ?>
        </p>


        <!-- Lunch -->
        <div class="bg-white rounded-xl p-4 mb-3 shadow-sm">

          <h3 class="text-lg font-bold text-orange-600 mb-2">
            ☀️ Lunch
          </h3>

          <p class="text-gray-700">
            <?php echo htmlspecialchars($lunchMenu); ?>
          </p>

        </div>


        <!-- Dinner -->
        <div class="bg-white rounded-xl p-4 shadow-sm">

          <h3 class="text-lg font-bold text-purple-600 mb-2">
            🌙 Dinner
          </h3>

          <p class="text-gray-700">
            <?php echo htmlspecialchars($dinnerMenu); ?>
          </p>

        </div>

      </div>

      <!-- Address -->
      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-1">Address</label>
        <div class="flex flex-col sm:flex-row gap-4">
          <select id="sector" class="border p-2 rounded w-full sm:w-1/3">
            <option value="">Sector</option>
            <option value="R1">R1</option>
            <option value="R2">R2</option>
            <option value="R3">R3</option>
            <option value="R4">R4</option>
            <option value="R6">R6</option>
            <option value="R7">R7</option>
            <option value="R10">R10</option>
            <option value="R13">R13</option>
            <option value="R16">R16</option>
            <option value="R17">R17</option>
          </select>

          <select id="block" class="border p-2 rounded w-full sm:w-1/3">
            <option value="">Block</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
            <option value="E">E</option>
            <option value="F">F</option>
            <option value="G">G</option>
            <option value="H">H</option>
            <option value="I">I</option>
          </select>

          <input type="text" id="houseNumber" class="border p-2 w-full sm:w-1/3 rounded" placeholder="House No (e.g., 45)">
        </div>
      </div>

      <!-- Tiffin Options -->
      <div class="space-y-6">

        <!-- Premium -->
        <div class="border rounded-xl p-4 shadow-md">
          <h2 class="text-xl font-semibold mb-2">
            Premium Tiffin - ₹140 
            <span class="text-green-600 text-sm">(Buy 10 Get 1 Free 🎉)</span>
          </h2>
          <p class="text-sm text-gray-600 mb-2">Includes: 4 Roti/Paratha, Sabji, Dal/Kadhi, Rice, Papad, Salad</p>
          <input type="number" min="0" id="premiumQty" class="border p-2 w-full rounded mb-2">
          <p id="premiumOffer" class="text-green-600 text-sm"></p>
          <p class="font-medium">Total: ₹<span id="premiumTotal">0</span></p>
        </div>

        <!-- Basic -->
        <div class="border rounded-xl p-4 shadow-md">
          <h2 class="text-xl font-semibold mb-2">
            Basic Tiffin - ₹100 
            <span class="text-green-600 text-sm">(Buy 10 Get 1 Free 🎉)</span>
          </h2>
          <p class="text-sm text-gray-600 mb-2">Includes: 4 Roti/Paratha, Sabji</p>
          <input type="number" min="0" id="basicQty" class="border p-2 w-full rounded mb-2">
          <p id="basicOffer" class="text-green-600 text-sm"></p>
          <p class="font-medium">Total: ₹<span id="basicTotal">0</span></p>
        </div>
      </div>

      <!-- Delivery -->
      <div class="mt-6">
        <label class="flex items-center space-x-2">
          <input type="checkbox" id="addDelivery" class="form-checkbox h-5 w-5 text-green-600">
          <span>Add Delivery Charge (+₹20)</span>
        </label>
        <!-- ✅ R10 UI Message -->
        <p id="deliveryNoteUI" class="text-green-600 text-sm mt-2"></p>
      </div>

      <!-- Total -->
      <div class="mt-6 text-center border-t pt-4">
        <p class="text-xl font-bold">Grand Total: ₹<span id="grandTotal">0</span></p>
      </div>

      <!-- Button -->
      <div class="flex justify-center mt-6 mb-6">
        <a id="placeOrderBtn" target="_blank"
          class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full text-lg font-semibold">
          <i class="fab fa-whatsapp mr-2"></i>Place Order
        </a>
      </div>

    </div>
  </div>

<script>
const premiumInput = document.getElementById("premiumQty");
const basicInput = document.getElementById("basicQty");
const premiumTotal = document.getElementById("premiumTotal");
const basicTotal = document.getElementById("basicTotal");
const grandTotal = document.getElementById("grandTotal");
const placeOrderBtn = document.getElementById("placeOrderBtn");
const deliveryCheckbox = document.getElementById("addDelivery");
const sectorSelect = document.getElementById("sector");
const blockSelect = document.getElementById("block");
const houseNumberInput = document.getElementById("houseNumber");

function updateTotals() {
  const premiumQty = parseInt(premiumInput.value) || 0;
  const basicQty = parseInt(basicInput.value) || 0;

  const sector = sectorSelect.value;
  const block = blockSelect.value;
  const houseNumber = houseNumberInput.value.trim();

  // ✅ R10 DELIVERY LOGIC
  let deliveryCharge = 0;
  let deliveryNote = "";

  if (sector === "R10") {
    deliveryNote = "\nNo delivery charge for R10";
    deliveryCheckbox.checked = false;
    deliveryCheckbox.disabled = true;
    document.getElementById("deliveryNoteUI").textContent = "🎉 Free delivery for R10";
  } else {
    deliveryCheckbox.disabled = false;
    document.getElementById("deliveryNoteUI").textContent = "";
    if (deliveryCheckbox.checked) deliveryCharge = 20;
  }

  // ✅ BUY 10 GET 1 FREE
  const premiumFree = Math.floor(premiumQty / 11);
  const basicFree = Math.floor(basicQty / 11);

  const premiumPay = premiumQty - premiumFree;
  const basicPay = basicQty - basicFree;

  const premiumCost = premiumPay * 140;
  const basicCost = basicPay * 100;

  // UI offer
  document.getElementById("premiumOffer").textContent =
    premiumFree > 0 ? `🎉 You get ${premiumFree} FREE (Save ₹${premiumFree * 140})` : "";

  document.getElementById("basicOffer").textContent =
    basicFree > 0 ? `🎉 You get ${basicFree} FREE (Save ₹${basicFree * 100})` : "";

  const total = premiumCost + basicCost + deliveryCharge;

  premiumTotal.textContent = premiumCost;
  basicTotal.textContent = basicCost;
  grandTotal.textContent = total;

  let address = (sector && block && houseNumber)
    ? `\nAddress: ${sector}-${block}-${houseNumber}` : "";

  let message = "Good day, here is my order request:";

  if (premiumQty > 0) {
    message += `\nPremium Tiffins: ${premiumQty} (Pay ${premiumPay}) - ₹${premiumCost}`;
    if (premiumFree > 0) message += `\n🎉 FREE Premium: ${premiumFree}`;
  }

  if (basicQty > 0) {
    message += `\nBasic Tiffins: ${basicQty} (Pay ${basicPay}) - ₹${basicCost}`;
    if (basicFree > 0) message += `\n🎉 FREE Basic: ${basicFree}`;
  }

  if (sector === "R10") {
    message += deliveryNote;
  } else if (deliveryCharge > 0) {
    message += `\nDelivery: ₹${deliveryCharge}`;
  }

  if (address) message += address;

  if (premiumQty > 0 || basicQty > 0 || deliveryCharge > 0) {
    message += `\nTotal: ₹${total}`;
  }

  placeOrderBtn.href =
    `https://wa.me/918849018419?text=${encodeURIComponent(message)}`;
}

premiumInput.addEventListener("input", updateTotals);
basicInput.addEventListener("input", updateTotals);
deliveryCheckbox.addEventListener("change", updateTotals);
sectorSelect.addEventListener("change", updateTotals);
blockSelect.addEventListener("change", updateTotals);
houseNumberInput.addEventListener("input", updateTotals);
</script>

</body>
</html>