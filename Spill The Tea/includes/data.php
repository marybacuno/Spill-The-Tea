<?php
// ==================================================
// data.php - all the shop data lives in this file
// (menu, add-ons, customer types, shop status, etc.)
// It is required by index.php and receipt.php
// ==================================================

date_default_timezone_set('Asia/Manila');

// ---------- Basic shop info (variables) ----------
$shop_name     = "Spill the Tea";
$shop_tagline  = "The only tea you won’t regret spilling.";
$owner_line    = "MARY ANGELY M. BACUÑO - WD-201";
$activity_line = "PHP Control Statements";
$max_qty       = 10;   // max cups per order

// ---------- Shop status (depends on the hour) ----------
// open from 10:00 AM to 9:59 PM
$hour = (int) date('G');
if ($hour >= 10 && $hour < 22) {
    $shop_status = "OPEN";
    $status_note = "Open until 10:00 PM";
} else {
    $shop_status = "CLOSED";
    $status_note = "Pre-orders only (opens 10 AM)";
}

// ---------- Featured drink (first stat card) ----------
$special_name = "Matcha Milktea";
$special_note = "Our Best Seller";
$special_code = "MB1";   // menu number of the featured drink

// ---------- Menu tip (match expression) ----------
// Starts with today's tip. The "Next tip" link on the dashboard sends ?tip=0 to 6
$days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
$today_index = (int) date('N') - 1;   // N = 1 (Monday) to 7 (Sunday)
$tip_index = isset($_GET["tip"]) ? (int) $_GET["tip"] : $today_index;
if ($tip_index < 0 || $tip_index > 6) {
    $tip_index = $today_index;
}
$tip_day  = $days[$tip_index];
$next_tip = ($tip_index + 1) % 7;   // % goes back to 0 after Sunday

$daily_tip = match ($tip_day) {
    "Monday"    => "Matcha Milktea (MB1) with Egg Pudding is a smooth way to start the week.",
    "Tuesday"   => "Cookies and Cream Milktea (CR1) goes well with Egg Pudding.",
    "Wednesday" => "Wintermelon Milktea (CL2) + Nata de Coco = light and refreshing.",
    "Thursday"  => "Okinawa Milktea (CL3) tastes best with Black Pearls.",
    "Friday"    => "Panda Milktea (CR2) is limited, so order it early. Try it with Coffee Jelly.",
    "Saturday"  => "Brown Sugar Boba (MB2) with Tapioca Pearls at 25% sugar is the weekend treat.",
    default     => "Hokkaido Milktea (CR4) with Coffee Jelly is a rich Sunday cup.",
};

// ---------- Menu (associative arrays inside arrays) ----------
// Each drink: code, name, description, price (Medium), stock, best (best seller or not)
$menu = [
    "Classic Series" => [
        ["code" => "CL1", "name" => "Classic Pearl Milktea", "description" => "Roasted black tea, creamy milk, chewy pearls", "price" => 85, "stock" => 25, "best" => true],
        ["code" => "CL2", "name" => "Wintermelon Milktea",   "description" => "Light, sweet, refreshing",                    "price" => 80, "stock" => 18, "best" => false],
        ["code" => "CL3", "name" => "Okinawa Milktea",       "description" => "Roasted brown sugar and tea",                 "price" => 95, "stock" => 12, "best" => false],
    ],
    "Creamy Series" => [
        ["code" => "CR1", "name" => "Cookies and Cream Milktea", "description" => "Crushed cookies, creamy and sweet",         "price" => 100, "stock" => 20, "best" => true],
        ["code" => "CR2", "name" => "Panda Milktea",             "description" => "Black and white pearls, milky",              "price" => 110, "stock" => 3,  "best" => false],
        ["code" => "CR3", "name" => "Taro Milktea",              "description" => "Nutty and purple, very creamy",              "price" => 95,  "stock" => 0,  "best" => false],
        ["code" => "CR4", "name" => "Hokkaido Milktea",          "description" => "Rich milk and caramel notes",                "price" => 100, "stock" => 9,  "best" => false],
    ],
    "Matcha and Brown Sugar" => [
        ["code" => "MB1", "name" => "Matcha Milktea",     "description" => "Green tea, a little bitter, creamy",  "price" => 105, "stock" => 15, "best" => true],
        ["code" => "MB2", "name" => "Brown Sugar Boba",   "description" => "Warm brown sugar syrup, fresh milk",  "price" => 105, "stock" => 14, "best" => false],
    ],
];

// ---------- Add-ons / toppings ----------
$addons = [
    "pearls"  => ["name" => "Tapioca Pearls", "price" => 10],
    "black"   => ["name" => "Black Pearls",   "price" => 10],
    "white"   => ["name" => "White Pearls",   "price" => 15],
    "pudding" => ["name" => "Egg Pudding",    "price" => 15],
    "nata"    => ["name" => "Nata de Coco",   "price" => 10],
    "jelly"   => ["name" => "Coffee Jelly",   "price" => 15],
];

// ---------- Customer types (discount rate in percent) ----------
$customer_types = [
    "regular" => ["label" => "Regular Customer",           "rate" => 0],
    "student" => ["label" => "Student (10% off)",          "rate" => 10],
    "member"  => ["label" => "Boba Club Member (15% off)", "rate" => 15],
    "senior"  => ["label" => "Senior / PWD (20% off)",     "rate" => 20],
];

// ---------- Sizes, sugar levels, ice levels ----------
$sizes = [
    "S" => ["label" => "Small (12oz)",  "extra" => 0],
    "M" => ["label" => "Medium (16oz)", "extra" => 10],
    "L" => ["label" => "Large (22oz)",  "extra" => 15],
];

$sugar_levels = [
    "0"   => "0% (No sugar)",
    "25"  => "25% (Less sweet)",
    "50"  => "50% (Half)",
    "75"  => "75%",
    "100" => "100% (Normal)",
];

$ice_levels = [
    "none"   => "No ice",
    "less"   => "Less ice",
    "normal" => "Normal ice",
    "extra"  => "Extra ice",
];

// ---------- Loop through the menu to prepare other data ----------
// $all_items = flat list so receipt.php can find a drink by its code
$all_items  = [];
$total_items = 0;
$best_count  = 0;
$best_sellers_text = "";

foreach ($menu as $category => $items) {
    foreach ($items as $drink) {
        $drink["category"] = $category;
        $all_items[$drink["code"]] = $drink;
        $total_items++;

        // collect the best sellers into one string
        if ($drink["best"] == true) {
            if ($best_sellers_text != "") {
                $best_sellers_text .= " | ";
            }
            $best_sellers_text .= $drink["name"];
            $best_count++;
        }
    }
}
?>
