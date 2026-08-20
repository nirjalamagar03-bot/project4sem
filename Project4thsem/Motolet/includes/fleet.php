<?php
if (!isset($conn)) {
    include 'db.php';
}

if (!isset($result)) {
    $fleet_sql = "SELECT wid, wname, type, displacement, fuel, image FROM wheeler WHERE availability = 'Available' LIMIT 4";
    $result = $conn->query($fleet_sql);
}
?>

<section id="fleet" class="container" style="padding: 40px 20px; max-width: 1200px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 40px;">
        <span style="color: #e74c3c; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Our Selection</span>
        <h2 style="font-size: 32px; margin-top: 10px; color: #fff;">FEATURED BIKES</h2>
        <div style="width: 60px; height: 3px; background: #e74c3c; margin: 15px auto 0;"></div>
    </div>

    <style>
        .fleet-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .bike-card {
            background: #1c1e22;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #333;
            transition: transform 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
        }
        .bike-card:hover {
            transform: translateY(-5px);
            border-color: #e74c3c;
        }
        .bike-img-box {
            background: #fff;
            padding: 15px;
            text-align: center;
            height: 170px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .bike-img-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .bike-info {
            padding: 15px;
            color: #fff;
        }
        .bike-info h3 {
            margin: 0 0 10px 0;
            font-size: 18px;
            color: #fff;
        }
        .bike-info p {
            color: #bbb;
            font-size: 13px;
            margin: 4px 0;
        }
        .bike-info i {
            color: #e74c3c;
            width: 18px;
            margin-right: 4px;
        }
        .btn-view {
            display: block;
            text-align: center;
            background: #e74c3c;
            color: #fff;
            padding: 10px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            border-radius: 5px;
            margin: 0 15px 15px 15px;
            transition: background 0.2s;
        }
        .btn-view:hover {
            background: #c0392b;
        }

        @media (max-width: 1024px) {
            .fleet-grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 580px) {
            .fleet-grid-4 { grid-template-columns: 1fr; }
        }
    </style>

    <div class="fleet-grid-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): 
                $link = "index.php?view=details&id=" . $row['wid'];
            ?>
                <div class="bike-card" onclick="window.location.href='<?php echo $link; ?>'">
                    <div>
                        <div class="bike-img-box">
                            <img src="<?php echo htmlspecialchars(!empty($row['image']) ? $row['image'] : 'images/bikes/default.jpg'); ?>" alt="<?php echo htmlspecialchars($row['wname']); ?>">
                        </div>
                        <div class="bike-info">
                            <h3><?php echo htmlspecialchars($row['wname']); ?></h3>
                            <p><i class="fa-solid fa-motorcycle"></i><?php echo htmlspecialchars(!empty($row['type']) ? $row['type'] : 'Standard'); ?></p>
                            <p><i class="fa-solid fa-gauge-high"></i><?php echo htmlspecialchars(!empty($row['displacement']) ? $row['displacement'] : 'N/A'); ?></p>
                            <p><i class="fa-solid fa-gas-pump"></i><?php echo htmlspecialchars(!empty($row['fuel']) ? $row['fuel'] : 'Petrol'); ?></p>

                        </div>
                    </div>
                    <div>
                        <a href="<?php echo $link; ?>" class="btn-view" onclick="event.stopPropagation();">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="grid-column: span 4; text-align: center; color: #aaa;">No vehicles available at the moment.</p>
        <?php endif; ?>
    </div>
</section>