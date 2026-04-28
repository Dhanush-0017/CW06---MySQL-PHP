<?php

require_once "db_connect.php";

$message   = "";
$msg_class = "";
$emp       = null;

// ---- Handle POST (the actual update) ------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emp_id          = $_POST["emp_id"]               ?? "";
    $emp_name        = trim($_POST["emp_name"]        ?? "");
    $job_name        = trim($_POST["job_name"]        ?? "");
    $salary          = $_POST["salary"]               ?? "";
    $hire_date       = $_POST["hire_date"]            ?? "";
    $department_id   = $_POST["department_id"]        ?? "";
    $department_name = trim($_POST["department_name"] ?? "");

    if ($emp_id === "" || $emp_name === "" || $job_name === "" ||
        $salary === "" || $hire_date === "" || $department_id === "" ||
        $department_name === "") {
        $message   = "All fields are required.";
        $msg_class = "error";
    } else {
        $sql  = "UPDATE employees
                 SET emp_name = ?, job_name = ?, salary = ?, hire_date = ?,
                     department_id = ?, department_name = ?
                 WHERE emp_id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $message   = "Prepare failed: " . htmlspecialchars($conn->error);
            $msg_class = "error";
        } else {
            $stmt->bind_param(
                "ssdsisi",
                $emp_name, $job_name, $salary, $hire_date,
                $department_id, $department_name, $emp_id
            );

            if ($stmt->execute()) {
                $affected  = $stmt->affected_rows;
                $message   = $affected > 0
                    ? "Employee #" . htmlspecialchars($emp_id) . " updated successfully."
                    : "No changes made (row not found or values identical).";
                $msg_class = $affected > 0 ? "success" : "info";
            } else {
                $message   = "Update failed: " . htmlspecialchars($stmt->error);
                $msg_class = "error";
            }
            $stmt->close();
        }
    }
}

// ---- Handle GET ?id=N (pre-fill form) -----------------------------------
$selected_id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($selected_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE emp_id = ?");
    $stmt->bind_param("i", $selected_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $emp = $res->fetch_assoc();
    $stmt->close();
}

// ---- Always fetch the list so user can pick another row -----------------
$list_result = $conn->query("SELECT emp_id, emp_name, job_name FROM employees ORDER BY emp_id ASC");
$list = [];
if ($list_result) {
    while ($r = $list_result->fetch_assoc()) { $list[] = $r; }
    $list_result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Employee | CW-06</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Update Employee</h1>
            <p class="subtitle">UPDATE ... WHERE emp_id = ?</p>
        </header>

        <?php if ($message !== ""): ?>
            <div class="alert <?php echo htmlspecialchars($msg_class); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <h2>1. Choose an employee</h2>
            <?php if (empty($list)): ?>
                <p class="muted">No employees yet. <a href="create_employee.php">Add one</a>.</p>
            <?php else: ?>
                <ul class="pick-list">
                    <?php foreach ($list as $row): ?>
                        <li>
                            <a href="update_employee.php?id=<?php echo (int) $row['emp_id']; ?>">
                                #<?php echo htmlspecialchars($row['emp_id']); ?>
                                — <?php echo htmlspecialchars($row['emp_name']); ?>
                                (<?php echo htmlspecialchars($row['job_name']); ?>)
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <?php if ($emp !== null): ?>
        <section class="card">
            <h2>2. Edit employee #<?php echo htmlspecialchars($emp['emp_id']); ?></h2>
            <form method="POST" action="update_employee.php" class="form-grid">
                <input type="hidden" name="emp_id" value="<?php echo htmlspecialchars($emp['emp_id']); ?>">
                <label>Name
                    <input type="text" name="emp_name" required maxlength="100"
                           value="<?php echo htmlspecialchars($emp['emp_name']); ?>">
                </label>
                <label>Job Title
                    <input type="text" name="job_name" required maxlength="50"
                           value="<?php echo htmlspecialchars($emp['job_name']); ?>">
                </label>
                <label>Salary
                    <input type="number" name="salary" step="0.01" min="0" required
                           value="<?php echo htmlspecialchars($emp['salary']); ?>">
                </label>
                <label>Hire Date
                    <input type="date" name="hire_date" required
                           value="<?php echo htmlspecialchars($emp['hire_date']); ?>">
                </label>
                <label>Department ID
                    <input type="number" name="department_id" min="1" required
                           value="<?php echo htmlspecialchars($emp['department_id']); ?>">
                </label>
                <label>Department Name
                    <input type="text" name="department_name" required maxlength="50"
                           value="<?php echo htmlspecialchars($emp['department_name']); ?>">
                </label>
                <div class="form-actions">
                    <button type="submit" class="nav-btn primary">Save Changes</button>
                    <a class="nav-btn ghost" href="read_employees.php">Cancel</a>
                </div>
            </form>
        </section>
        <?php endif; ?>

        <div class="nav-grid">
            <a class="nav-btn ghost" href="read_employees.php">View All</a>
            <a class="nav-btn ghost" href="index.php">Home</a>
        </div>
    </div>
</body>
</html>
