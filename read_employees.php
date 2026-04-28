<?php

require_once "db_connect.php";

$sql    = "SELECT emp_id, emp_name, job_name, salary, hire_date,
                  department_id, department_name
           FROM employees
           ORDER BY emp_id ASC";
$result = $conn->query($sql);

$rows = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Employees | CW-06</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>All Employees</h1>
            <p class="subtitle">Total records: <?php echo count($rows); ?></p>
        </header>

        <section class="card">
            <div class="nav-grid" style="margin-bottom:1rem;">
                <a class="nav-btn primary" href="create_employee.php">+ Add New</a>
                <a class="nav-btn"          href="update_employee.php">Update</a>
                <a class="nav-btn"          href="delete_employee.php">Delete</a>
                <a class="nav-btn ghost"    href="index.php">Home</a>
            </div>

            <?php if (empty($rows)): ?>
                <p class="muted">No employees found. Add one to get started.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Job</th>
                                <th>Salary</th>
                                <th>Hire Date</th>
                                <th>Dept ID</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($r["emp_id"]); ?></td>
                                <td><?php echo htmlspecialchars($r["emp_name"]); ?></td>
                                <td><?php echo htmlspecialchars($r["job_name"]); ?></td>
                                <td>$<?php echo htmlspecialchars(number_format((float)$r["salary"], 2)); ?></td>
                                <td><?php echo htmlspecialchars($r["hire_date"]); ?></td>
                                <td><?php echo htmlspecialchars($r["department_id"]); ?></td>
                                <td><?php echo htmlspecialchars($r["department_name"]); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
