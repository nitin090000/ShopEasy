<?php
// Discount percentage between original price (MRP) and selling price
function discount_percent($price, $mrp) {
    $price = (float)$price;
    $mrp   = (float)$mrp;
    if ($mrp > $price && $mrp > 0) {
        return (int)round(($mrp - $price) / $mrp * 100);
    }
    return 0;
}

// Price with struck-out MRP and "% off" label
function price_html($price, $mrp = null) {
    $off  = discount_percent($price, $mrp);
    $html = '<span class="price">₹' . number_format((float)$price, 2) . '</span>';
    if ($off > 0) {
        $html .= ' <s class="mrp">₹' . number_format((float)$mrp, 2) . '</s> <span class="off-text">' . $off . '% off</span>';
    }
    return $html;
}

// Draws 5 stars (full, half or empty) for a rating like 4.3
function stars_html($rating) {
    $rating = (float)$rating;
    $out = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($rating >= $i)            $out .= '<i class="bi bi-star-fill"></i>';
        elseif ($rating >= $i - 0.5)  $out .= '<i class="bi bi-star-half"></i>';
        else                          $out .= '<i class="bi bi-star"></i>';
    }
    return '<span class="stars">' . $out . '</span>';
}
