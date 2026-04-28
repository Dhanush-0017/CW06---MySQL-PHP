<?php

require_once "db_connect.php";

$message   = "";
$msg_class = "";

// ---- POST: actually delete ----------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emp_id = $_POST["emp_id"] ?? "";

    if ($emp_id === "") {
        $message   = "No employee ID provided.";
        $msg_class = "error";
    } else {
        $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = ?");
        if ($stmt === false) {
            $message   = "Prepare failed: " . htmlspecialchars($conn->error);
            $msg_class = "error";
        } else {
            $stmt->bind_param("i", $emp_id);
            if ($stmt->execute()) {
                $affected  = $stmt->affected_rows;
                $message   = $affected > 0
                    ? "Employee #" . htmlspecialchars($emp_id) . " deleted."
                    : "No employee found with that ID.";
                $msg_class = $affected > 0 ? "success" : "info";
            } else {
                $message   = "Delete failed: " . htmlspecialchars($stmt->error);
                $msg_class = "error";
            }
            $stmt->close();
        }
    }
}

// ---- Pull current list to display ---------------------------------------
$result = $conn->query("SELECT emp_id, emp_name, job_name, department_name
                        FROM employees ORDER BY emp_id ASC");
$rows = [];
if ($result) {
    while ($r = $result->fetch_assoc()) { $rows[] = $r; }
    $result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Employee | CW-06</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Delete Employee</h1>
            <p class="subtitle">DELETE ... WHERE emp_id = ?</p>
        </header>

        <?php if ($message !== ""): ?>
            <div class="alert <?php echo htmlspecialchars($msg_class); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <?php if (empty($rows)): ?>
                <p class="muted">No employees to delete.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Job</th>
                                <th>Department</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($r["emp_id"]); ?></td>
                                <td><?php echo htmlspecialchars($r["emp_name"]); ?></td>
                                <td><?php echo htmlspecialchars($r["job_name"]); ?></td>
                                <td><?php echo htmlspecialchars($r["department_name"]); ?></td>
                                <td>
                                    <form method="POST" action="delete_employee.php"
                                          onsubmit="return confirm('Delete employee #<?php echo (int)$r['emp_id']; ?>? This cannot be undone.');"
                                          style="margin:0;">
                                        <input type="hidden" name="emp_id" value="<?php echo htmlspecialchars($r['emp_id']); ?>">
                                        <button type="submit" class="nav-btn danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <div class="nav-grid">
            <a class="nav-btn primary" href="create_employee.php">+ Add New</a>
            <a class="nav-btn"          href="read_employees.php">View All</a>
            <a class="nav-btn ghost"    href="index.php">Home</a>
        </div>
    </div>
</body>
</html>
