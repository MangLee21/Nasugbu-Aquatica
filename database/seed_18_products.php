<?php
require_once __DIR__ . '/../config/db_con.php';

$products = [
    [1, 1, 'Halfmoon Betta – Blue', 'Vibrant blue Halfmoon Betta fish with a wide 180-degree spread tail fin. Thrives in warm, filtered freshwater setups.', 180.00, 24, '', 'Active'],
    [2, 1, 'Neon Tetra (Pack of 6)', 'Active, peaceful schooling freshwater fish boasting iridescent blue and radiant red lateral stripes. Ideal for planted tanks.', 120.00, 40, '', 'Active'],
    [3, 1, 'Fancy Guppy Pair', 'Pair of lively, colorful fancy guppies (male and female) featuring flowing dorsal and caudal fins.', 90.00, 55, '', 'Active'],
    [4, 1, 'Oranda Goldfish', 'Classic fancy goldfish recognized by its prominent raspberry-like cranial growth (wen). Gentle swimmer for coldwater aquariums.', 250.00, 8, '', 'Active'],
    [5, 2, 'Java Fern', 'Hardy, low-maintenance aquatic fern (Microsorum pteropus). Best attached to driftwood or rock rather than planted in substrate.', 85.00, 30, '', 'Active'],
    [6, 2, 'Amazon Sword Plant', 'Robust, lush green background plant with broad, lanceolate leaves. Heavy root feeder that creates natural hiding cover.', 150.00, 18, '', 'Active'],
    [7, 2, 'Anubias Nana', 'Slow-growing, shade-tolerant epiphytic plant with tough, dark green oval leaves. Perfect for nano tanks and cichlid setups.', 120.00, 4, '', 'Active'],
    [8, 3, 'Premium Fish Flakes 100g', 'Nutritionally balanced, multi-ingredient flake food enriched with vitamins and spirulina for color enhancement.', 165.00, 60, '', 'Active'],
    [9, 3, 'Betta Pellets 50g', 'High-protein floating micro-pellets formulated specifically to satisfy the dietary requirements of labyrinth fish.', 95.00, 35, '', 'Active'],
    [10, 3, 'Frozen Bloodworm Cubes', 'Flash-frozen premium midge larvae providing high-protein live-food alternative that stimulates natural feeding behaviors.', 140.00, 0, '', 'Active'],
    [11, 4, 'Sponge Filter Set', 'Dual-chamber bio-sponge air-driven filter that offers gentle biological and mechanical filtration for shrimp and fry tanks.', 320.00, 15, '', 'Active'],
    [12, 4, 'LED Aquarium Light 60cm', 'Slim full-spectrum LED fixture with adjustable brackets for freshwater planted tanks and fish viewing.', 1250.00, 9, '', 'Active'],
    [13, 4, 'Submersible Heater 100W', 'Shock-resistant quartz glass heater with precise thermostat control (18°C–34°C) suitable for 50–100 liter tanks.', 780.00, 5, '', 'Active'],
    [14, 4, 'Dual Outlet Air Pump', 'Ultra-quiet diaphragm aerator with two adjustable flow dials delivering strong oxygenation and steady air pressure.', 540.00, 12, '', 'Active'],
    [15, 5, 'Driftwood Centerpiece', 'Natural cured bogwood featuring intricate branch structures and organic curves. Releases beneficial natural tannins.', 450.00, 7, '', 'Active'],
    [16, 5, 'Mini Castle Ornament', 'Non-toxic resin medieval fortress with swim-through arches and cave passages for shy aquatic pets.', 380.00, 11, '', 'Active'],
    [17, 6, 'Water Conditioner 250ml', 'Fast-acting tap water dechlorinator that neutralizes toxic chlorine, chloramines, and heavy metals instantly.', 210.00, 45, '', 'Active'],
    [18, 6, 'Freshwater pH Test Kit', 'Complete liquid reagent drop test kit with glass test tube and calibrated color chart measuring pH levels from 6.0 to 7.6.', 360.00, 3, '', 'Active']
];

$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE products");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$stmt = $conn->prepare("INSERT INTO products (id, category_id, name, description, price, stock, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($products as $p) {
    $stmt->bind_param("iisdssss", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7]);
    if ($stmt->execute()) {
        echo "Inserted {$p[0]}: {$p[2]}\n";
    } else {
        echo "Error {$p[0]}: " . $stmt->error . "\n";
    }
}
$stmt->close();

echo "Done seeding 18 products with empty image placeholders!\n";
