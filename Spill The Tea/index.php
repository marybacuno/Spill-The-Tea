<?php
// index.php - dashboard + menu + order form
// All the data comes from includes/data.php
require 'includes/data.php';

$page_title = $shop_name . " - Dashboard";
include 'includes/header.php';
?>

<h2 class="section-title">Today's Brew Board</h2>

<?php
// drink picked on the dashboard (from a card or a best seller button)
$view = isset($_GET["view"]) ? $_GET["view"] : "";
?>

<!-- Stat cards (the first and last cards are clickable) -->
<div class="stats">
    <a class="stat" href="index.php?view=<?php echo $special_code; ?>#details">
        <div class="big"><?php echo $special_name; ?></div>
        <div class="small"><?php echo $special_note; ?></div>
    </a>
    <div class="stat <?php echo strtolower($shop_status); ?>">
        <div class="big"><?php echo $shop_status; ?></div>
        <div class="small"><?php echo $status_note; ?></div>
    </div>
    <a class="stat" href="index.php?filter=all#menu">
        <div class="big"><?php echo $total_items; ?></div>
        <div class="small">Flavors on menu</div>
    </a>
</div>

<!-- Menu tip (the link shows the next tip) -->
<div class="tip" id="tips">
    <strong>Menu tip (<?php echo $tip_day; ?>):</strong> <?php echo $daily_tip; ?>
    <a class="link" href="index.php?tip=<?php echo $next_tip; ?>#tips">Next tip &raquo;</a>
</div>

<!-- Best sellers (each one shows the drink details) -->
<div class="best-box">
    <strong>BEST SELLERS (<?php echo $best_count; ?>)</strong>
    <div class="best-links">
        <?php
        foreach ($all_items as $drink) {
            if ($drink["best"] == true) {
                $active = ($view == $drink["code"]) ? " active" : "";
                echo '<a class="best-link' . $active . '" href="index.php?view=' . $drink["code"] . '#details">' . $drink["name"] . '</a>';
            }
        }
        ?>
    </div>
</div>

<?php
// drink details (shows when a card or best seller button is clicked)
if (isset($all_items[$view])) {
    $v = $all_items[$view];
?>
<div class="detail" id="details">
    <h3>
        <?php echo $v["name"]; ?>
        <?php
        if ($v["best"] == true) {
            echo '<span class="best-tag">BEST SELLER</span>';
        }
        ?>
    </h3>
    <p class="small-note"><?php echo $v["category"]; ?> | Menu No. <?php echo $v["code"]; ?></p>
    <p><?php echo $v["description"]; ?></p>
    <div class="price-row">
        <div><small>Small</small><br>&#8369;<?php echo number_format($v["price"] + $sizes["S"]["extra"], 2); ?></div>
        <div><small>Medium</small><br>&#8369;<?php echo number_format($v["price"] + $sizes["M"]["extra"], 2); ?></div>
        <div><small>Large</small><br>&#8369;<?php echo number_format($v["price"] + $sizes["L"]["extra"], 2); ?></div>
    </div>
    <p>
        Stock:
        <?php
        if ($v["stock"] == 0) {
            echo '<span class="sold-out">SOLD OUT</span>';
        } elseif ($v["stock"] <= 5) {
            echo '<span class="low-stock">Only ' . $v["stock"] . ' left</span>';
        } else {
            echo $v["stock"] . " cups";
        }
        ?>
    </p>
    <a class="link" href="index.php">Close</a>
</div>
<?php
}
?>


<!-- ================= MENU ================= -->
<h2 class="section-title" id="menu">Milktea Menu</h2>

<?php
// which filter button was clicked? (all, best, or a category name)
$filter = isset($_GET["filter"]) ? $_GET["filter"] : "all";
if ($filter != "all" && $filter != "best" && !isset($menu[$filter])) {
    $filter = "all";   // unknown filter, show everything
}

// flavor picked using the "Order" button in the menu
$picked = isset($_GET["item"]) ? $_GET["item"] : "";
?>

<!-- filter buttons -->
<div class="filters">
    <?php
    // "All" and "Best Sellers" buttons
    $active = ($filter == "all") ? " active" : "";
    echo '<a class="filter' . $active . '" href="index.php?filter=all#menu">All</a>';
    $active = ($filter == "best") ? " active" : "";
    echo '<a class="filter' . $active . '" href="index.php?filter=best#menu">Best Sellers</a>';

    // one button for each category
    foreach ($menu as $category => $items) {
        $active = ($filter == $category) ? " active" : "";
        echo '<a class="filter' . $active . '" href="index.php?filter=' . urlencode($category) . '#menu">' . $category . '</a>';
    }
    ?>
</div>
<p class="small-note">Click a filter to change the menu, then press "Order" on a drink to pick it in the order form.</p>

<?php
// one table per category (only the ones that match the filter)
foreach ($menu as $category => $items) {
    if ($filter == "all" || $filter == "best" || $filter == $category) {
?>
    <h3 class="cat-title"><?php echo $category; ?></h3>
    <div class="table-wrap">
    <table class="menu-table">
        <tr>
            <th>Menu No.</th>
            <th>Flavor</th>
            <th>Description</th>
            <th>Small</th>
            <th>Medium</th>
            <th>Large</th>
            <th>Stock</th>
            <th>Order</th>
        </tr>
        <?php
        foreach ($items as $drink) {
            // in "best" mode, only the best sellers are shown
            if ($filter != "best" || $drink["best"] == true) {
        ?>
        <tr>
            <td><?php echo $drink["code"]; ?></td>
            <td>
                <?php echo $drink["name"]; ?>
                <?php
                // best seller tag
                if ($drink["best"] == true) {
                    echo '<span class="best-tag">BEST SELLER</span>';
                }
                ?>
            </td>
            <td><?php echo $drink["description"]; ?></td>
            <td>&#8369;<?php echo number_format($drink["price"] + $sizes["S"]["extra"], 2); ?></td>
            <td>&#8369;<?php echo number_format($drink["price"] + $sizes["M"]["extra"], 2); ?></td>
            <td>&#8369;<?php echo number_format($drink["price"] + $sizes["L"]["extra"], 2); ?></td>
            <td>
                <?php
                // stock badge
                if ($drink["stock"] == 0) {
                    echo '<span class="sold-out">SOLD OUT</span>';
                } elseif ($drink["stock"] <= 5) {
                    echo '<span class="low-stock">Only ' . $drink["stock"] . ' left</span>';
                } else {
                    echo $drink["stock"] . " cups";
                }
                ?>
            </td>
            <td>
                <?php
                // order button (not for sold out drinks)
                if ($drink["stock"] == 0) {
                    echo "-";
                } else {
                    echo '<a class="order-btn" href="index.php?filter=' . urlencode($filter) . '&amp;item=' . $drink["code"] . '#order">Order</a>';
                }
                ?>
            </td>
        </tr>
        <?php
            }
        }
        ?>
    </table>
    </div>
<?php
    }
}
?>

<!-- Add-ons table -->
<h3 class="cat-title">Add-ons / Toppings</h3>
<div class="table-wrap">
<table>
    <tr>
        <th>Add-on</th>
        <th>Price</th>
    </tr>
    <?php foreach ($addons as $addon) { ?>
    <tr>
        <td><?php echo $addon["name"]; ?></td>
        <td>+&#8369;<?php echo number_format($addon["price"], 2); ?></td>
    </tr>
    <?php } ?>
</table>
</div>
<p class="small-note">Medium is &#8369;<?php echo $sizes["M"]["extra"]; ?> more than Small and Large is &#8369;<?php echo $sizes["L"]["extra"]; ?> more. Order 5 or more cups and get an extra 5% off!</p>

<!-- Pearl timer (do...while loop) - pick how many seconds -->
<h3 class="cat-title" id="timer">Pearl timer (tapioca is cooking)</h3>
<?php
// how many seconds to count down from (3, 5 or 10)
$start = isset($_GET["timer"]) ? (int) $_GET["timer"] : 5;
if ($start != 3 && $start != 5 && $start != 10) {
    $start = 5;
}
?>
<div class="filters">
    <?php
    foreach ([3, 5, 10] as $choice) {
        $active = ($start == $choice) ? " active" : "";
        echo '<a class="filter' . $active . '" href="index.php?timer=' . $choice . '#timer">' . $choice . ' seconds</a>';
    }
    ?>
</div>
<p class="timer">
<?php
$seconds = $start;
do {
    echo $seconds . "s... ";
    $seconds--;
} while ($seconds >= 1);
?>
</p>
<p class="good"><strong>PEARLS READY, ORDER NOW!</strong></p>

<!-- ================= ORDER FORM ================= -->
<h2 class="section-title" id="order">Build Your Order</h2>

<?php
// message when a drink was picked from the menu
if (isset($all_items[$picked])) {
    echo '<p class="picked">You picked <strong>' . $all_items[$picked]["name"] . '</strong> from the menu. Finish the form below.</p>';
}
?>

<form action="receipt.php" method="post" class="order-form">

    <p class="small-note">Fields marked with <span class="req">*</span> are required.</p>

    <fieldset>
        <legend>Step 1: Who is ordering?</legend>
        <div class="two-col">
            <div>
                <label for="customer_name">Name <span class="req">*</span></label>
                <input type="text" id="customer_name" name="customer_name" required>
            </div>
            <div>
                <label for="customer_type">Customer type <span class="req">*</span></label>
                <select id="customer_type" name="customer_type" required>
                    <option value="">-- Choose customer type --</option>
                    <?php foreach ($customer_types as $key => $type) { ?>
                        <option value="<?php echo $key; ?>"><?php echo $type["label"]; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
    </fieldset>

    <fieldset>
        <legend>Step 2: Pick your tea</legend>
        <label for="item_code">Flavor <span class="req">*</span></label>
        <select id="item_code" name="item_code" required>
            <option value="">-- Choose a flavor --</option>
            <?php
            foreach ($menu as $category => $items) {
                echo '<optgroup label="' . $category . '">';
                foreach ($items as $drink) {
                    // build the option text
                    $label = $drink["code"] . " - " . $drink["name"] . " - Php " . $drink["price"] . " (M)";
                    if ($drink["best"] == true) {
                        $label .= " [Best Seller]";
                    }
                    // disable the option if sold out
                    $disabled = "";
                    $selected = ($drink["code"] == $picked) ? "selected" : "";
                    if ($drink["stock"] == 0) {
                        $disabled = "disabled";
                        $label .= " (sold out)";
                    }
                    echo '<option value="' . $drink["code"] . '" ' . $disabled . ' ' . $selected . '>' . $label . '</option>';
                }
                echo '</optgroup>';
            }
            ?>
        </select>

        <label>Size <span class="req">*</span></label>
        <div class="chips">
            <?php foreach ($sizes as $key => $size) {
                // show + or - before the price difference
                $sign = ($size["extra"] < 0) ? "-" : "+";
                echo '<label class="chip"><input type="radio" name="size" value="' . $key . '" required> ' . $size["label"] . ' (' . $sign . 'Php ' . abs($size["extra"]) . ')</label>';
            } ?>
        </div>
    </fieldset>

    <fieldset>
        <legend>Step 3: Make it yours</legend>

        <label>Sugar level <span class="req">*</span></label>
        <div class="chips">
            <?php foreach ($sugar_levels as $key => $label) {
                echo '<label class="chip"><input type="radio" name="sugar" value="' . $key . '" required> ' . $label . '</label>';
            } ?>
        </div>

        <label>Ice level <span class="req">*</span></label>
        <div class="chips">
            <?php foreach ($ice_levels as $key => $label) {
                echo '<label class="chip"><input type="radio" name="ice" value="' . $key . '" required> ' . $label . '</label>';
            } ?>
        </div>

        <label>Add-ons (optional)</label>
        <div class="chips">
            <?php foreach ($addons as $key => $addon) { ?>
                <label class="chip"><input type="checkbox" name="addons[]" value="<?php echo $key; ?>"> <?php echo $addon["name"]; ?> (+Php <?php echo $addon["price"]; ?>)</label>
            <?php } ?>
        </div>
    </fieldset>

    <fieldset>
        <legend>Step 4: Cups and payment</legend>
        <div class="two-col">
            <div>
                <label for="quantity">Cups (max <?php echo $max_qty; ?>) <span class="req">*</span></label>
                <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $max_qty; ?>" required>
            </div>
            <div>
                <label for="budget">Budget (PHP) <span class="req">*</span></label>
                <input type="number" id="budget" name="budget" min="1" step="0.01" required>
            </div>
        </div>
        <label for="notes">Notes (optional)</label>
        <input type="text" id="notes" name="notes" placeholder="ex. extra straw, separate pearls">
    </fieldset>

    <button type="submit" name="submit_order">PLACE ORDER</button>

</form>

<?php include 'includes/footer.php'; ?>
