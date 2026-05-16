<?php
declare(strict_types=1);

namespace utils\calculate_shipping;
function calculate_shipping(string $subscription_type, float $weight): int
{
    $price = match ($subscription_type) {
        "guest" => 500,
        "standard" => 300,
        "premium" => 0,
        default => throw new \InvalidArgumentException("Такого типа подписки нет")
    };
    if ($weight > 10 && $subscription_type != "premium") {
        $price += 200;
    }
    return $price;
}