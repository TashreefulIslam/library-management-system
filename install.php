<?php
// Run this once after putting files into htdocs to add password columns and create default admin.
require_once __DIR__ . '/config/db.php';

function column_exists($conn, $table, $column) {
    $sql = "SHOW COLUMNS FROM `$table` LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $column);
    $stmt->execute();
    $res = $stmt->get_result();
    $exists = $res->num_rows > 0;
    $stmt->close();
    return $exists;
}

// Add Password column to Users if not exists
if (!column_exists($conn, 'Users', 'Password')) {
    $conn->query("ALTER TABLE Users ADD Password VARCHAR(255) NOT NULL DEFAULT '' AFTER Email");
    echo "Added Password column to Users.<br>";
} else echo "Users.Password already exists.<br>";

// Add Password column to Librarians if not exists
if (!column_exists($conn, 'Librarians', 'Password')) {
    $conn->query("ALTER TABLE Librarians ADD Password VARCHAR(255) NOT NULL DEFAULT '' AFTER Email");
    echo "Added Password column to Librarians.<br>";
} else echo "Librarians.Password already exists.<br>";

// Create default admin (if not exists)
$admin_email = 'admin@library.local';
$admin_pass_plain = 'admin123';

$stmt = $conn->prepare("SELECT LibrarianID FROM Librarians WHERE Email = ?");
$stmt->bind_param('s', $admin_email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    $hashed = password_hash($admin_pass_plain, PASSWORD_DEFAULT);
    $ins = $conn->prepare("INSERT INTO Librarians (FullName, Email, Phone, HireDate, Role, Password) VALUES (?, ?, ?, ?, ?, ?)");
    $name = 'Site Administrator'; $phone = '0000000000'; $hire = date('Y-m-d'); $role = 'Administrator';
    $ins->bind_param('ssssss', $name, $admin_email, $phone, $hire, $role, $hashed);
    $ins->execute();
    echo "Default admin created: $admin_email / $admin_pass_plain<br>";
    $ins->close();
} else echo "Default admin already exists.<br>";
$stmt->close();

echo "<br>Install finished. For security, open install.php once, then delete or protect it.<br>";
?>