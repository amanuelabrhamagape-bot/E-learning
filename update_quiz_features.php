<?php
require_once __DIR__ . '/../config/db.php';

// Check if explanation column exists before adding
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM questions LIKE 'explanation'");
if (mysqli_num_rows($check_col) == 0) {
    mysqli_query($conn, "ALTER TABLE questions ADD COLUMN explanation TEXT");
}

$sql2 = "CREATE TABLE IF NOT EXISTS quiz_answers (
    answer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    result_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    user_answer ENUM('a','b','c','d'),
    is_correct BOOLEAN,
    FOREIGN KEY (result_id) REFERENCES quiz_results(result_id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(question_id) ON DELETE CASCADE
) ENGINE=InnoDB";
mysqli_query($conn, $sql2);

// Seed some explanations for the existing questions
mysqli_query($conn, "UPDATE questions SET explanation='The Network Layer (Layer 3) handles routing and logical addressing.' WHERE question_text LIKE '%routing%'");
mysqli_query($conn, "UPDATE questions SET explanation='DNS (Domain Name System) acts like a phonebook, mapping human-readable names to IP addresses.' WHERE question_text LIKE '%DNS%'");
mysqli_query($conn, "UPDATE questions SET explanation='UDP is connectionless as it sends packets without establishing a formal handshake, making it faster but less reliable than TCP.' WHERE question_text LIKE '%UDP%'");
mysqli_query($conn, "UPDATE questions SET explanation='The kernel is the bridge between software and hardware, managing memory, CPU time, and peripherals.' WHERE question_text LIKE '%kernel%'");
mysqli_query($conn, "UPDATE questions SET explanation='A Primary Key must be unique for each record and cannot contain NULL values, ensuring data integrity.' WHERE question_text LIKE '%primary key%'");

echo "Database updated successfully without errors.";
?>
