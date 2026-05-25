<?php
require_once "db.php";
require_once "mail_config.php";

// TODAY DATE
$today = date('Y-m-d');

// FETCH DUE TASKS (NOT SENT YET)
$sql = "
SELECT 
    t.id,
    t.title,
    t.project_name,
    t.due_date,
    u.email,
    u.name
FROM tasks t
JOIN users u ON t.user_id = u.id
WHERE t.due_date = ?
AND t.reminder_sent = 0
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {

    $subject = "⏰ Task Due Today!";
    $message = "Hello {$row['name']},

This is a reminder that your task is due today.

📌 Task: {$row['title']}
📁 Project: {$row['project_name']}
📅 Due Date: {$row['due_date']}

Please complete it on time 🚀
— Chill Guyss Team";

    // SEND EMAIL
    if (sendMail($row['email'], $subject, $message)) {

        // MARK AS SENT
        $update = $conn->prepare(
            "UPDATE tasks SET reminder_sent = 1 WHERE id = ?"
        );
        $update->bind_param("i", $row['id']);
        $update->execute();
    }
}
