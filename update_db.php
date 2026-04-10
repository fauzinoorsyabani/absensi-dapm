<?php
require 'c:\laragon\www\absensi-dapm\config\database.php';
$db = getDB();
// Add username & password columns
$db->query("ALTER TABLE karyawan ADD COLUMN username VARCHAR(50) UNIQUE AFTER id");
$db->query("ALTER TABLE karyawan ADD COLUMN password VARCHAR(255) AFTER username");

// Set default username and password for existing users based on their names
$res = $db->query("SELECT id, nama_karyawan FROM karyawan");
while ($row = $res->fetch_assoc()) {
    $id = $row['id'];
    $nama = strtolower(str_replace(' ', '', $row['nama_karyawan']));
    $username = $nama;

    // To prevent duplicate usernames
    $check = $db->prepare("SELECT id FROM karyawan WHERE username = ? AND id != ?");
    $check->bind_param("si", $username, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $username = $username . $id;
    }

    $password = password_hash($username, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("UPDATE karyawan SET username = ?, password = ? WHERE id = ?");
    $stmt->bind_param("ssi", $username, $password, $id);
    $stmt->execute();
}

echo "Database updated successfully.\n";
$db->close();
?>
