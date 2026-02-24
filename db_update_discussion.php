<?php
require 'system/bootstrap.php';
$db = \Config\Database::connect();

// Create ctc table (comment to comment / replies)
$db->query("CREATE TABLE IF NOT EXISTS ctc (
    ctc_id INT AUTO_INCREMENT PRIMARY KEY,
    comment_id INT NOT NULL,
    member_id INT NOT NULL,
    reply_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (comment_id) REFERENCES comments(comment_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Create comment_likes table
$db->query("CREATE TABLE IF NOT EXISTS comment_likes (
    clike_id INT AUTO_INCREMENT PRIMARY KEY,
    comment_id INT NOT NULL,
    member_id INT NOT NULL,
    UNIQUE KEY (comment_id, member_id),
    FOREIGN KEY (comment_id) REFERENCES comments(comment_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

echo "Tables ctc and comment_likes created successfully.";
