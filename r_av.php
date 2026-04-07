<?php $_SERVER['HTTP_HOST'] = 'localhost'; require 'admin/db.php'; init_db(); echo json_encode(get_db()->query('SELECT id, avatar FROM reviews')->fetchAll(PDO::FETCH_ASSOC));
