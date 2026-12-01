<?php
// receipt.php - the order slip page
// The receipt only shows up after the order form was submitted.
require 'includes/data.php';

$page_title = "Order Slip - " . $shop_name;
include 'includes/header.php';

// ---------- 1. Get the form inputs ----------
$order_sent = isset($_POST["submit_order"]);

$name   = isset($_POST["customer_name"]) ? trim($_POST["customer_name"]) : "";
$type   = isset($_POST["customer_type"]) ? $_POST["customer_type"] : "";
$code   = isset($_POST["item_code"])     ? $_POST["item_code"]     : "";
$size   = isset($_POST["size"])          ? $_POST["size"]          : "";
$sugar  = isset($_POST["sugar"])         ? $_POST["sugar"]         : "";
$ice    = isset($_POST["ice"])           ? $_POST["ice"]           : "";
$qty    = isset($_POST["quantity"])      ? (int) $_POST["quantity"]  : 0;
$budget = isset($_POST["budget"])        ? (float) $_POST["budget"]  : 0;
$notes  = isset($_POST["notes"])         ? trim($_POST["notes"])     : "";
$chosen_addons = isset($_POST["addons"]) ? $_POST["addons"] : [];

// ---------- 2. Validation ----------
$errors = [];

if ($order_sent == true) {
    if ($name == "") {
        $errors[] = "Please enter your name.";
    }
    if (!isset($customer_types[$type])) {
        $errors[] = "Please choose a customer type.";
    }
    if (!isset($all_items[$code])) {
        $errors[] = "Please choose a flavor from the menu.";
    } elseif ($all_items[$code]["stock"] == 0) {
        $errors[] = $all_items[$code]["name"] . " is sold out.";
    } elseif ($qty > $all_items[$code]["stock"]) {
        $errors[] = "Only " . $all_items[$code]["stock"] . " cups of " . $all_items[$code]["name"] . " left.";
    }
    if (!isset($sizes[$size]) || !isset($sugar_levels[$sugar]) || !isset($ice_levels[$ice])) {
        $errors[] = "Please choose a size, sugar level and ice level.";
    }
    if ($qty < 1 || $qty > $max_qty) {
        $errors[] = "Cups must be from 1 to " . $max_qty . ".";
    }
    if ($budget <= 0) {
        $errors[] = "Please enter your budget.";
    }
}

// ---------- 3. Computations (only if no errors) ----------
if ($order_sent == true && count($errors) == 0) {

    $drink = $all_items[$code];

    // receipt lines = array of arrays (text + amount)
    $lines = [];
    $lines[] = ["text" => $qty . " x " . $drink["name"], "amount" => $drink["price"] * $qty];

    // size line (upsize costs more, small costs less, medium has no line)
    if ($sizes[$size]["extra"] > 0) {
        $lines[] = ["text" => $qty . " x Upsize to " . $sizes[$size]["label"], "amount" => $sizes[$size]["extra"] * $qty];
    } elseif ($sizes[$size]["extra"] < 0) {
        $lines[] = ["text" => $qty . " x Small size discount", "amount" => $sizes[$size]["extra"] * $qty];
    }

    // add-on lines, plus one text for the cup tags
    $addon_total = 0;
    $addon_text  = "";
    foreach ($chosen_addons as $addon_code) {
        if (isset($addons[$addon_code])) {
            $addon_total += $addons[$addon_code]["price"];
            $lines[] = ["text" => $qty . " x " . $addons[$addon_code]["name"], "amount" => $addons[$addon_code]["price"] * $qty];
            if ($addon_text != "") {
                $addon_text .= ", ";
            }
            $addon_text .= $addons[$addon_code]["name"];
        }
    }
    if ($addon_text == "") {
        $addon_text = "no add-ons";
    }

    // price of ONE cup and the subtotal
    $cup_price = $drink["price"] + $sizes[$size]["extra"] + $addon_total;
    $subtotal  = $cup_price * $qty;

    // discount = customer type rate + group bonus (5+ cups)
    $rate = $customer_types[$type]["rate"];
    $bulk_bonus = 0;
    if ($qty >= 5) {
        $bulk_bonus = 5;
    }
    $discount_rate = $rate + $bulk_bonus;
    $discount = round($subtotal * $discount_rate / 100, 2);
    $total    = $subtotal - $discount;

    // budget check
    $change = $budget - $total;
    $enough = ($budget >= $total);

    // stamps: best sellers give double stamps
    $stamps = ($drink["best"] == true) ? $qty * 2 : $qty;

    // stock left after this order
    $stock_left = $drink["stock"] - $qty;

    // perk for each customer type (switch)
    switch ($type) {
        case "student":
            $perk = "Student perk: free extra straw and a tissue pack.";
            break;
        case "member":
            $perk = "Boba Club perk: your stamps go to your club card.";
            break;
        case "senior":
            $perk = "Senior / PWD perk: priority pick-up counter.";
            break;
        default:
            $perk = "Thank you for ordering!";
            break;
    }

    // pick-up info: waiting time depends on the number of cups
    $wait_minutes = 5 + ($qty * 2);
    if ($qty >= 5) {
        $wait_minutes += 5;   // big orders take longer
    }
    $ready_time = date('g:i A', time() + ($wait_minutes * 60));
    $queue_no   = "Q-" . rand(10, 99);

    // pick-up counter (match with true: the first condition that is true wins)
    $counter = match (true) {
        $type == "senior" => "Priority counter",
        $qty >= 5         => "Group order counter",
        $qty == 1         => "Express counter",
        default           => "Regular counter",
    };

    // tea fortune (match on the drink category)
    $fortune = match ($drink["category"]) {
        "Classic Series" => "Good things come to those who wait... and sip.",
        "Creamy Series"  => "Something sweet and smooth is coming your way today.",
        default          => "Stay calm and green. A fresh start is in your cup.",
    };

    // next-visit coupon (if / elseif / else, bigger orders get a better coupon)
    if ($total >= 500) {
        $coupon_text = "FREE add-on on any drink";
    } elseif ($total >= 300) {
        $coupon_text = "FREE upsize to Large";
    } elseif ($total >= 150) {
        $coupon_text = "10% OFF your next cup";
    } else {
        $coupon_text = "5% OFF your next cup";
    }
    $coupon_until = date('M j, Y', strtotime('+14 days'));

    // order number and date
    $order_no   = "ST-" . rand(1000, 9999);
    $order_date = date('F j, Y - g:i A');
}
?>

<h2 class="section-title">Your Order Slip</h2>

<?php
if ($order_sent == false) {
    // someone opened receipt.php directly, so there is nothing to show
?>
    <p>No order yet. Place an order first and your receipt will show up here.</p>
    <p><a class="link" href="index.php#order">Go to the order form</a></p>

<?php
} elseif (count($errors) > 0) {
    // something is wrong with the order
?>
    <p class="bad"><strong>ORDER NOT PROCESSED</strong></p>
    <ul class="errors">
        <?php foreach ($errors as $error) { ?>
            <li><?php echo $error; ?></li>
        <?php } ?>
    </ul>
    <p><a class="link" href="index.php#order">Back to the order form</a></p>

<?php
} else {
    // order is good, print the slip
?>
    <div class="slip">

    <!-- piece 1: the receipt (zigzag top, notches at the bottom) -->
    <div class="ticket first">
        <h3><?php echo htmlspecialchars($shop_name); ?></h3>
        <p class="center">Order slip no. <?php echo $order_no; ?></p>
        <p class="center"><?php echo $order_date; ?></p>

        <hr>
        <div class="row"><span>Customer</span><span><?php echo htmlspecialchars($name); ?></span></div>
        <div class="row"><span>Type</span><span><?php echo $customer_types[$type]["label"]; ?></span></div>

        <hr>
        <?php foreach ($lines as $line) { ?>
            <div class="row">
                <span><?php echo $line["text"]; ?></span>
                <span><?php echo number_format($line["amount"], 2); ?></span>
            </div>
        <?php } ?>
        <p class="sub"><?php echo $sizes[$size]["label"] . " | " . $sugar_levels[$sugar] . " sugar | " . $ice_levels[$ice]; ?></p>
        <?php if ($drink["best"] == true) { ?>
            <p class="sub">** BEST SELLER **</p>
        <?php } ?>

        <hr>
        <div class="row"><span>Subtotal</span><span><?php echo number_format($subtotal, 2); ?></span></div>
        <div class="row"><span>Discount (<?php echo $discount_rate; ?>%)</span><span>-<?php echo number_format($discount, 2); ?></span></div>
        <?php if ($bulk_bonus > 0) { ?>
            <p class="sub">Includes 5% group order bonus (5+ cups)</p>
        <?php } ?>
        <div class="row big"><span>TOTAL</span><span>PHP <?php echo number_format($total, 2); ?></span></div>

        <hr>
        <div class="row"><span>Budget</span><span><?php echo number_format($budget, 2); ?></span></div>
        <?php
        // budget vs total
        if ($enough == true) {
            echo '<div class="row"><span>Change</span><span>' . number_format($change, 2) . '</span></div>';
            echo '<div class="stamp paid">BUDGET OK - PAID</div>';
        } else {
            echo '<div class="row"><span>Short by</span><span>' . number_format($total - $budget, 2) . '</span></div>';
            echo '<div class="stamp unpaid">NOT ENOUGH BUDGET</div>';
        }
        ?>

        <hr>
        <p><?php echo $perk; ?></p>
        <p>Stamps earned: <?php echo $stamps; ?> | Cups left of this flavor: <?php echo $stock_left; ?></p>
        <?php if ($notes != "") { ?>
            <p>Notes: <?php echo htmlspecialchars($notes); ?></p>
        <?php } ?>

        <?php
        // final status message
        if ($enough == false) {
            echo '<p class="bad"><strong>ORDER ON HOLD. Add to your budget or lower your order.</strong></p>';
        } elseif ($drink["best"] == true) {
            echo '<p class="good"><strong>BEST SELLER PICK! You got double stamps.</strong></p>';
        } else {
            echo '<p class="good"><strong>ORDER CONFIRMED! Enjoy your milktea.</strong></p>';
        }
        ?>

    </div>

    <?php
    if ($enough == true) {
    ?>
    <!-- piece 2: pick-up stub (cut-outs on top and bottom) -->
    <div class="ticket mid">
        <h4 class="stub-title">PICK-UP STUB</h4>
        <p class="queue">Queue no. <?php echo $queue_no; ?></p>
        <p class="center">Ready in about <?php echo $wait_minutes; ?> minutes (<?php echo $ready_time; ?>)</p>

        <div class="counter"><?php echo $counter; ?></div>

        <!-- cup tray: one little cup for each drink (while loop) -->
        <p class="stub-label">Your tray (<?php echo $qty; ?> <?php echo ($qty == 1) ? "cup" : "cups"; ?>)</p>
        <div class="tray">
            <?php
            $c = 1;
            while ($c <= $qty) {
                echo '<span class="mini-cup"></span>';
                $c++;
            }
            ?>
        </div>

        <!-- tea fortune -->
        <p class="stub-label">Tea fortune</p>
        <p class="fortune">&ldquo;<?php echo $fortune; ?>&rdquo;</p>

        <!-- stamp card: 10 round stamps (for loop + if/else) -->
        <p class="stub-label">Stamp card (10 stamps = free drink)</p>
        <div class="stamp-grid">
            <?php
            for ($s = 1; $s <= 10; $s++) {
                if ($s <= $stamps) {
                    echo '<span class="dot on"></span>';
                } else {
                    echo '<span class="dot"></span>';
                }
            }
            ?>
        </div>
        <?php if ($stamps > 10) { ?>
            <p class="sub">+<?php echo $stamps - 10; ?> extra stamps saved for next time</p>
        <?php } ?>
    </div>

    <!-- piece 3: next-visit coupon (cut-outs on top, zigzag bottom) -->
    <div class="ticket last">
        <h4 class="stub-title">NEXT-VISIT COUPON</h4>
        <p class="offer"><?php echo $coupon_text; ?></p>
        <p class="center">Code: SPILL-<?php echo substr($order_no, 3); ?> | Valid until <?php echo $coupon_until; ?></p>

        <!-- barcode made with a for loop (bars with different widths) -->
        <div class="barcode">
            <?php
            for ($b = 1; $b <= 36; $b++) {
                $w = ($b % 4) + 1;
                echo '<span style="width: ' . $w . 'px;"></span>';
            }
            ?>
        </div>
        <p class="center"><?php echo $order_no; ?></p>
        <p class="thanks">Thank you for spilling the tea with us!</p>
    </div>
    <?php
    } else {
    ?>
    <!-- piece 2 (on hold): only one stub piece -->
    <div class="ticket last">
        <h4 class="stub-title">ON HOLD</h4>
        <p class="sub">Waiting for payment. Cups will not be prepared yet.</p>
    </div>
    <?php
    }
    ?>

    </div><!-- end of .slip -->

    <p class="back-link"><a class="link" href="index.php#order">Order again</a></p>

<?php
}
?>

<?php include 'includes/footer.php'; ?>
