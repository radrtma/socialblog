<?php
require 'system/bootstrap.php';
$db = \Config\Database::connect();
$db->query("ALTER TABLE posts ADD COLUMN allow_comments TINYINT(1) DEFAULT 1;");
echo "Column allow_comments added successfully.";
