<?php
// Initialize
$results_ready = false;
$error_message = null;
$power_wh = 0;
$power_kw = 0;
$rate_rm = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    // Validation
    $voltage = filter_input(INPUT_POST, 'voltage', FILTER_VALIDATE_FLOAT);
    $current = filter_input(INPUT_POST, 'current', FILTER_VALIDATE_FLOAT);
    $rate = filter_input(INPUT_POST, 'rate', FILTER_VALIDATE_FLOAT);

    if ($voltage === false || $current === false || $rate === false || $voltage < 0 || $current < 0 || $rate < 0) {
        $error_message = 'Please enter valid, non-negative numerical values.';
    } else {
        $power_wh = $voltage * $current;
        $power_kw = $power_wh / 1000;
        $rate_rm = $rate / 100;
        
        $results_ready = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <style>
        .container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .form-control {
            border-radius: 0.5rem;
        }
        .btn {
            border-radius: 2rem;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div style="max-width: 800px; width: 100%;">
            <h1 class="text-center mb-4">Calculator</h1>

            <form method="POST" action="">
                <div class="mb-4">
                    <div class="mb-4">
                        <label for="voltage" class="form-label">Voltage (V)</label>
                        <input type="number" id="voltage" name="voltage" step="0.01" required
                               class="form-control"
                               value="<?= isset($_POST['voltage']) ? htmlspecialchars($_POST['voltage']) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label for="current" class="form-label">Current (A)</label>
                        <input type="number" id="current" name="current" step="0.01" required
                               class="form-control"
                               value="<?= isset($_POST['current']) ? htmlspecialchars($_POST['current']) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label for="rate" class="form-label">Current Rate (sen/kWh)</label>
                        <input type="number" id="rate" name="rate" step="0.01" required
                               class="form-control"
                               value="<?= isset($_POST['rate']) ? htmlspecialchars($_POST['rate']) : '' ?>">
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary px-4">Calculate</button>
                </div>
            </form>

            <?php if ($results_ready): ?>
              
                <div class="card my-4">
                    <div class="card-body">
                        <div class="card-text">
                            <p><strong>POWER:</strong> <?= number_format($power_kw, 5) ?> kW</p>
                            <p><strong>RATE:</strong> RM<?= number_format($rate_rm, 3) ?></p>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Hour</th>
                                <th scope="col">Energy (kWh)</th>
                                <th scope="col">TOTAL (RM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 1; $i <= 24; $i++): ?>
                                <?php
                                    // Energy (kWh) = Power (Wh) * Hour / 1000
                                    $energy_kwh = ($power_wh * $i) / 1000;
                                    // Total (RM) = Energy (kWh) * Rate (RM/kWh)
                                    $total_charge = $energy_kwh * $rate_rm;
                                ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $i ?></td>
                                    <td><?= number_format($energy_kwh, 5) ?></td>
                                    <td><?= number_format($total_charge, 2) ?></td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($error_message): ?>
                <hr class="my-4">
                <div class="alert alert-danger text-center" role="alert">
                    <?= htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
</body>
</html>
