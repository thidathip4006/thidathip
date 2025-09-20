<?php
// Include your database connection file
// Make sure this path is correct.
require_once 'connectdb.php';

// Initialize a message variable
$message = '';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve POST data
    // Using mysqli_real_escape_string to prevent SQL injection
    $s_id = mysqli_real_escape_string($conn, $_POST['s_id']);
    $s_name = mysqli_real_escape_string($conn, $_POST['s_name']);
    $s_address = mysqli_real_escape_string($conn, $_POST['s_address']);
    $s_gpax = mysqli_real_escape_string($conn, $_POST['s_gpax']);
    $f_id = mysqli_real_escape_string($conn, $_POST['f_id']);

    // Check for duplicate student ID
    $check_sql = "SELECT s_id FROM student WHERE s_id = '$s_id'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $message = '<div class="alert alert-danger" role="alert"><strong>ข้อผิดพลาด!</strong> รหัสนิสิตนี้มีอยู่ในระบบแล้ว</div>';
    } else {
        // SQL query to insert data into the student table
        $sql = "INSERT INTO student (s_id, s_name, s_address, s_gpax, f_id) 
                VALUES ('$s_id', '$s_name', '$s_address', '$s_gpax', '$f_id')";
        
        // Execute the query and check for success
        if (mysqli_query($conn, $sql)) {
            $message = '<div class="alert alert-success" role="alert"><strong>สำเร็จ!</strong> เพิ่มข้อมูลนิสิตเรียบร้อยแล้ว</div>';
        } else {
            // Provide a detailed error message if the query fails
            $message = '<div class="alert alert-danger" role="alert"><strong>ข้อผิดพลาด!</strong> ไม่สามารถเพิ่มข้อมูลได้: ' . mysqli_error($conn) . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ฟอร์มเพิ่มข้อมูลนิสิต ธิดาทิพย์ ฤกใหญ่ (เนย)</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts (Kanit) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background: linear-gradient(to right, #e9ecef, #f8f9fa);
        }
        .container {
            max-width: 700px;
        }
        .card {
            border: none;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            border-radius: 15px;
            overflow: hidden; /* Ensures the gradient in the header respects the border-radius */
        }
        .card-header {
            background: linear-gradient(45deg, #0d6efd, #0a58ca);
            color: white;
            font-weight: 500;
            padding: 1.25rem;
        }
        .btn-primary {
            background: linear-gradient(45deg, #0d6efd, #0a58ca);
            border: none;
            transition: all 0.3s ease-in-out;
            padding: 0.75rem;
            font-size: 1.1rem;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">แบบฟอร์มเพิ่มข้อมูลนิสิต</h4>
        </div>
        <div class="card-body">
            <!-- Display success or error message -->
            <?php echo $message; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div class="mb-3">
                    <label for="s_id" class="form-label">รหัสนิสิต</label>
                    <input type="text" class="form-control" id="s_id" name="s_id" maxlength="11" required>
                </div>
                <div class="mb-3">
                    <label for="s_name" class="form-label">ชื่อ-สกุล</label>
                    <input type="text" class="form-control" id="s_name" name="s_name" required>
                </div>
                <div class="mb-3">
                    <label for="s_address" class="form-label">ที่อยู่</label>
                    <textarea class="form-control" id="s_address" name="s_address" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="s_gpax" class="form-label">เกรดเฉลี่ย (GPAX)</label>
                    <input type="number" class="form-control" id="s_gpax" name="s_gpax" step="0.01" min="0" max="4.00" required>
                </div>
                <div class="mb-3">
                    <label for="f_id" class="form-label">คณะ</label>
                    <select class="form-select" id="f_id" name="f_id" required>
                        <option selected disabled value="">--- กรุณาเลือกคณะ ---</option>
                        <?php
                        // SQL query to fetch faculties
                        $faculty_sql = "SELECT * FROM faculty ORDER BY f_name";
                        $faculty_result = mysqli_query($conn, $faculty_sql);

                        // Check if there are results and create options
                        if (mysqli_num_rows($faculty_result) > 0) {
                            while ($row = mysqli_fetch_assoc($faculty_result)) {
                                echo '<option value="' . $row['f_id'] . '">' . $row['f_name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">บันทึกข้อมูล</button>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>