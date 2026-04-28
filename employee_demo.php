<?php

require_once "db_connect.php";

$message    = "";
$msg_class  = "";
$inserted_id = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emp_name        = trim($_POST["emp_name"]        ?? "");
    $job_name        = trim($_POST["job_name"]        ?? "");
    $salary          = $_POST["salary"]               ?? "";
    $hire_date       = $_POST["hire_date"]            ?? "";
    $department_id   = $_POST["department_id"]        ?? "";
    $department_name = trim($_POST["department_name"] ?? "");

    if ($emp_name === "" || $job_name === "" || $salary === "" ||
        $hire_date === "" || $department_id === "" || $department_name === "") {
        $message   = "Please fill in every field before submitting.";
        $msg_class = "error";
    } else {
        $sql  = "INSERT INTO employees
                 (emp_name, job_name, salary, hire_date, department_id, department_name)
                 VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $message   = "Prepare failed: " . htmlspecialchars($conn->error);
            $msg_class = "error";
        } else {
            $stmt->bind_param(
                "ssdsis",
                $emp_name, $job_name, $salary, $hire_date,
                $department_id, $department_name
            );

            if ($stmt->execute()) {
                $inserted_id = $stmt->insert_id;
                $message     = "Success — new employee saved with ID #" . $inserted_id . ".";
                $msg_class   = "success";
            } else {
                $message   = "Database error: " . htmlspecialchars($stmt->error);
                $msg_class = "error";
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee | Demo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="hero">
            <h1>Employee Onboarding</h1>
            <p class="subtitle">A working PHP + MariaDB demo &middot; CW-06</p>
        </header>

        <?php if ($message !== ""): ?>
            <div class="alert <?php echo htmlspecialchars($msg_class); ?>">
                <strong>
                    <?php echo $msg_class === "success" ? "✓" : "!"; ?>
                </strong>
                <?php echo htmlspecialchars($message); ?>
                <?php if ($inserted_id !== null): ?>
                    <a href="read_employees.php" class="alert-link">View all records →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <h2>Add a new employee</h2>
            <p class="muted">All fields are required. Salary supports cents.</p>

            <form method="POST" action="employee_demo.php" class="form-grid" autocomplete="off">
                <label>Full Name
                    <input type="text" name="emp_name" required maxlength="100"
                           placeholder="e.g. Jordan Rivera">
                </label>
                <label>Job Title
                    <input type="text" name="job_name" required maxlength="50"
                           placeholder="e.g. Software Engineer">
                </label>
                <label>Salary (USD)
                    <input type="number" name="salary" step="0.01" min="0" required
                           placeholder="e.g. 75000.00">
                </label>
                <label>Hire Date
                    <input type="date" name="hire_date" required>
                </label>
                <label>Department ID
                    <input type="number" name="department_id" min="1" required
                           placeholder="e.g. 10">
                </label>
                <label>Department Name
                    <input type="text" name="department_name" required maxlength="50"
                           placeholder="e.g. Engineering">
                </label>
                <div class="form-actions">
                    <button type="submit" class="nav-btn primary">Save Employee</button>
                    <a href="read_employees.php" class="nav-btn ghost">View All Records</a>
                    <a href="index.php" class="nav-btn ghost">Home</a>
                </div>
            </form>
        </section>

        <footer>
            <p>Built with PHP, MariaDB, and prepared statements &middot; Dhanush Nagarajan</p>
        </footer>
    </div>
</body>
</html>
