<?php

$f3 = require('lib/base.php');

// Tambahkan 'lib/' ke daftar autoload. 
// Ini akan membuat F3 bisa melihat folder 'db' di dalamnya.
$f3->set('AUTOLOAD', 'app/controllers/|app/models/|lib/');

// Sekarang F3 bisa menemukan class \DB\SQL karena dia tahu 
// harus mencari di lib/db/sql.php
$db = new \DB\SQL(
    'mysql:host=localhost;port=3306;dbname=klinik_zahra',
    'root',
    ''
);

$f3->set('DB', $db);
// ... sisa kode kamu

$f3->route('GET /', 'MainController->render');
$f3->run();