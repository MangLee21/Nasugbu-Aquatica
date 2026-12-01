<?php
const AQUATICA_FREE_DELIVERY_THRESHOLD = 1500.00;
const AQUATICA_STANDARD_DELIVERY_FEE = 50.00;

function aquaticaDeliveryFee(float $subtotal): float
{
    return $subtotal >= AQUATICA_FREE_DELIVERY_THRESHOLD ? 0.00 : AQUATICA_STANDARD_DELIVERY_FEE;
}
