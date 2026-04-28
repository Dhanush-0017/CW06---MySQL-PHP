<?php

require_once "db_connect.php";

$message    = "";
$msg_class  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect inputs
    $emp_name        = trim($_POST["emp_name"]        ?? "");
    $job_name        = trim($_POST["job_name"]        ?? "");
    $salary          = $_POST["salary"]               ?? "";
    $hire_date       = $_POST["hire_date"]            ?? "";
    $department_id   = $_POST["department_id"]        ?? "";
    $department_name = trim($_POST["department_name"] ?? "");

    // Basic validation
    if ($emp_name === "" || $job_name === "" || $salary === "" ||
        $hire_date === "" || $department_id === "" || $department_name === "") {
        $message   = "All fields are required.";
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
            // s = string, d = double, i = int
            $stmt->bind_param(
                "ssdsis",
                $emp_name, $job_name, $salary, $hire_date,
                $department_id, $department_name
            );

            if ($stmt->execute()) {
                $message   = "Employee added successfully (ID: " . $stmt->insert_id . ").";
                $msg_class = "success";
            } else {
                $message   = "Insert failed: " . htmlspecialchars($stmt->error);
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
    <title>Create Employee | CW-06</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Create Employee</h1>
            <p class="subtitle">INSERT via prepared statement</p>
        </header>

        <?php if ($message !== ""): ?>
            <div class="alert <?php echo htmlspecialchars($msg_class); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="create_employee.php" class="form-grid">
                <label>Name
                    <input type="text" name="emp_name" required maxlength="100">
                </label>
                <label>Job Title
                    <input type="text" name="job_name" required maxlength="50">
                </label>
                <label>Salary
                    <input type="number" name="salary" step="0.01" min="0" required>
                </label>
                <label>Hire Date
                    <input type="date" name="hire_date" required>
                </label>
                <label>Department ID
                    <input type="number" name="department_id" min="1" required>
                </label>
                <label>Department Name
                    <input type="text" name="department_name" required maxlength="50">
                </label>
                <div class="form-actions">
                    <button type="submit" class="nav-btn primary">Add Employee</button>
                    <a class="nav-btn ghost" href="read_employees.php">View All</a>
                    <a class="nav-btn ghost" href="index.php">Home</a>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
