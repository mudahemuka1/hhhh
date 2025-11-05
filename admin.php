<?php
// create_admin.php - run once to create admin
require_once __DIR__ . '/models/UserModel.php';
$u = new UserModel();
$email = 'admin@institution.test';
if ($u->findByEmail($email)) {
    echo "Admin exists.";
    exit;
}
$pass = 'Admin@123';
$uid = $u->create('Admin User', $email, $pass, 'admin', 'IT', 'other');
echo $uid ? "Admin created (id $uid)" : "Failed";
