<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
include("connection.php");

$id = trim($_GET['id']);
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid ID");
}

$stmt = $conn->prepare("SELECT * FROM student WHERE student_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$final = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #0a0a0a;
            --surface: #111111;
            --surface2: #1a1a1a;
            --border: #2a2a2a;
            --accent: #e8ff4a;
            --accent2: #4affd4;
            --text: #f0f0f0;
            --muted: #888;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 36px;
        }

        .card-header {
            margin-bottom: 32px;
        }

        .card-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent2);
            margin-bottom: 8px;
            display: block;
        }

        h2 {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        .field {
            margin-bottom: 16px;
        }

        label.field-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 6px;
            letter-spacing: 0.3px;
        }

        input, select {
            width: 100%;
            padding: 12px 16px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
            appearance: none;
        }

        input:focus, select:focus {
            border-color: var(--accent2);
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23888' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            cursor: pointer;
        }

        select option {
            background: #1a1a1a;
            color: var(--text);
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 24px 0;
        }

        .btn-row {
            display: flex;
            gap: 12px;
        }

        button {
            flex: 1;
            padding: 14px;
            background: var(--accent);
            color: #0a0a0a;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        button:hover {
            background: #d4eb2e;
            transform: translateY(-1px);
        }

        .btn-cancel {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 14px 20px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-cancel:hover {
            border-color: #555;
            color: var(--text);
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="card-header">
            <span class="card-label">Edit Record</span>
            <h2>Edit Student</h2>
        </div>

        <form action="index.php" method="POST">
            <input type="hidden" name="student_id" value="<?= $final['student_id'] ?>">

            <div class="field">
                <label class="field-label">Student Name</label>
                <input type="text" name="student_name" placeholder="Full name" value="<?= $final['student_name'] ?>" required>
            </div>

            <div class="field">
                <label class="field-label">Attendance Status</label>
                <select name="status" required>
                    <option value="">Select Status</option>
                    <option value="present" <?= $final['status'] === 'present' ? 'selected' : '' ?>>Present</option>
                    <option value="absent" <?= $final['status'] === 'absent' ? 'selected' : '' ?>>Absent</option>
                </select>
            </div>

            <div class="divider"></div>

            <div class="btn-row">
                <button type="submit" name="update">Update</button>
                <a href="view_student.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>