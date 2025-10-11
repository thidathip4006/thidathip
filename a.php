<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "Mbs12345";
$dbname = "computer_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to utf8mb4 for proper Thai language support
$conn->set_charset("utf8mb4");

// Query to get monthly order counts
$sql = "SELECT 
            DATE_FORMAT(order_date, '%Y-%m') AS month, 
            COUNT(order_id) AS total_orders 
        FROM orders 
        GROUP BY 
            DATE_FORMAT(order_date, '%Y-%m') 
        ORDER BY 
            month";

$result = $conn->query($sql);

$months = [];
$orderCounts = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Format the month for display
        $dateObj   = DateTime::createFromFormat('!Y-m', $row['month']);
        $monthName = $dateObj->format('F Y'); // e.g., January 2025
        
        $months[] = $monthName;
        $orderCounts[] = $row['total_orders'];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Sales Orders</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f9;
        }
        .chart-container {
            width: 80%;
            max-width: 900px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="chart-container">
        <canvas id="monthlyOrdersChart"></canvas>
    </div>

    <script>
        // Get the data from PHP
        const monthlyData = {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Number of Orders',
                data: <?php echo json_encode($orderCounts); ?>,
                fill: true, // This enables the background color under the line
                backgroundColor: 'rgba(255, 99, 132, 0.2)', // Red background with transparency
                borderColor: 'rgba(255, 99, 132, 1)',     // Solid red line
                borderWidth: 2, // A slightly thicker line
                tension: 0.1 // Makes the line slightly curved
            }]
        };

        // Chart configuration
        const config = {
            type: 'line', // Chart type is line
            data: monthlyData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Monthly Sales Order Summary',
                        font: {
                            size: 20
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Orders'
                        }
                    }
                }
            }
        };

        // Create the chart
        const myChart = new Chart(
            document.getElementById('monthlyOrdersChart'),
            config
        );
    </script>

</body>

</html>
