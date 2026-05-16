<?php

include("connection.php");
$stmt ="SELECT student. *, IFNULL(SUM(payments.amount),0) AS total_paid
FROM student 
LEFT JOIN payments ON student.student_id = payments.student_id GROUP BY student.student_id";
$result = mysqli_query($conn,$stmt);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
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
            --danger: #ff4a4a;
            --success: #4affa0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .page-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--border);
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: var(--text);
        }

        .page-title span {
            color: var(--accent);
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            letter-spacing: 0.3px;
        }

        .btn-accent {
            background: var(--accent);
            color: #0a0a0a;
        }

        .btn-accent:hover {
            background: #d4eb2e;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: transparent;
            border-color: var(--accent2);
            color: var(--accent2);
            padding: 6px 14px;
            font-size: 12px;
        }

        .btn-edit:hover {
            background: rgba(74, 255, 212, 0.1);
        }

        .btn-delete {
            background: transparent;
            border-color: var(--danger);
            color: var(--danger);
            padding: 6px 14px;
            font-size: 12px;
        }

        .btn-delete:hover {
            background: rgba(255, 74, 74, 0.1);
        }

        .table-wrapper {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--surface2);
        }

        th {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--muted);
            padding: 16px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            color: var(--text);
            border-bottom: 1px solid var(--border);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background 0.15s ease;
        }

        tbody tr:hover {
            background: var(--surface2);
        }

        .id-cell {
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            color: var(--muted);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }

        .status-present {
            background: rgba(74, 255, 160, 0.12);
            color: var(--success);
            border: 1px solid rgba(74, 255, 160, 0.25);
        }

        .status-absent {
            background: rgba(255, 74, 74, 0.12);
            color: var(--danger);
            border: 1px solid rgba(255, 74, 74, 0.25);
        }

        .actions-cell {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-logout {
            background: transparent;
            border-color: var(--danger);
            color: var(--danger);
            font-size: 13px;
            padding: 8px 18px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: rgba(255, 74, 74, 0.1);
        }
        /* ── Toast message ── */
        .toast {
            position: fixed;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            animation: slideUp 0.3s ease, fadeOut 0.4s ease 3s forwards;
            z-index: 999;
            white-space: nowrap;
        }

        .toast-added {
            background: rgba(74, 255, 160, 0.12);
            color: var(--success);
            border: 1px solid rgba(74, 255, 160, 0.3);
        }

        .toast-exists {
            background: rgba(255, 74, 74, 0.12);
            color: var(--danger);
            border: 1px solid rgba(255, 74, 74, 0.3);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateX(-50%) translateY(16px); }
            to   { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to   { opacity: 0; pointer-events: none; }
        }


        /* ── Search bar ── */
        .search-form {
            max-width: 900px;
            margin: 0 auto 24px;
            display: flex;
            gap: 0;
        }

        .search-form input[type="number"] {
            flex: 1;
            max-width: 320px;
            padding: 11px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-form input[type="number"]:focus {
            border-color: var(--accent);
        }

        .search-form input[type="number"]::placeholder {
            color: #444;
        }

        .search-form input[type="number"]::-webkit-inner-spin-button,
        .search-form input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
        }

        .search-form .btn-accent {
            border-radius: 0 10px 10px 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
        }
        
.btn-payment {
    background: transparent;
    border-color: var(--accent);
    color: var(--accent);
    padding: 6px 14px;
    font-size: 12px;
    display: inline-block;
    text-decoration: none;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid var(--accent);
    transition: all 0.2s ease;
    letter-spacing: 0.3px;
}


.btn-payment {
    background: transparent;
    border-color: var(--accent);
    color: var(--accent);
    padding: 6px 14px;
    font-size: 12px;
}

.btn-payment:hover {
    background: rgba(232, 255, 74, 0.1);
}
    </style>
</head>
<body>  
    <form method="GET" action="search.php" class="search-form">
        <input 
            type="number" 
            name="id" 
            placeholder="Enter Student ID"
            required
        >
        <button type="submit" class="btn btn-accent">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Search
        </button>
    </form>
    

    <div class="page-wrapper">
        <div class="page-header">
            <h1 class="page-title">Students <span>List</span></h1>
            <div style="display:flex; gap:12px; align-items:center;">
                <a href="Home.html" class="btn btn-accent">+ Add Student</a>
                <a href="logout.php" class="btn btn-logout">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Total Paid</th>
                        <th>Actions</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="id-cell">#<?= $row['student_id'] ?></td>
                        <td><?= $row['student_name'] ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower($row['status']) ?>">
                                <?= $row['status'] ?>
                            </span>

                        </td>
                        <td><?= $row['total_paid'] ?> EGP</td>
                        <td>
                            <div class="actions-cell">
                                <a href="edit.php?id=<?= $row['student_id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete.php?id=<?= $row['student_id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-delete">Delete</a>
                                <a href="payment.php?id=<?= $row['student_id'] ?>" class="btn btn-payment">Payment</a>
                               
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>


    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'added'): ?>
        <div class="toast toast-added">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Student added successfully!
        </div>
        <?php elseif ($_GET['msg'] === 'exists'): ?>
        <div class="toast toast-exists">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            ID already exists!
        </div>
        <?php endif; ?>
    <?php endif; ?>

</body>
</html>