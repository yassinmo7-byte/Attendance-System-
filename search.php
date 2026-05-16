<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $amount = $_POST['amount'];

    if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
        die("INVALID ID");
    }

    if (!is_numeric($amount) || $amount <= 0) {
        die("Invalid amount");
    }

    $stmt = $conn->prepare("INSERT INTO payments (student_id, amount) VALUES (?,?)");
    $stmt->bind_param("id", $id, $amount);
    $stmt->execute();

    header("Location: search.php?id=" . $id . "&msg=payment_added");
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("INVALID ID");
}

$stmt = $conn->prepare("SELECT student.student_id, student.student_name, student.status,
    IFNULL(SUM(payments.amount),0) AS total_paid
    FROM student
    LEFT JOIN payments ON student.student_id = payments.student_id
    WHERE student.student_id = ?
    GROUP BY student.student_id");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$final = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Result</title>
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

        /* ── Header ── */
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
        }

        .page-title span { color: var(--accent); }

        /* ── Search bar ── */
        .search-form {
            display: flex;
            gap: 0;
            margin-bottom: 32px;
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

        .search-form input[type="number"]:focus { border-color: var(--accent); }
        .search-form input[type="number"]::placeholder { color: #444; }
        .search-form input[type="number"]::-webkit-inner-spin-button,
        .search-form input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; }

        .search-form .btn-accent {
            border-radius: 0 10px 10px 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
        }

        /* ── Buttons ── */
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

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            padding: 9px 18px;
            border-radius: 8px;
            border: 1px solid var(--border);
            color: var(--muted);
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            border-color: #555;
            color: var(--text);
        }

        /* ── Payment card ── */
        .payment-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 32px;
        }

        .payment-card-title {
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--muted);
            margin-bottom: 16px;
        }

        .payment-form-row {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .payment-id-badge {
            background: rgba(232, 255, 74, 0.08);
            border: 1px solid rgba(232, 255, 74, 0.2);
            color: var(--accent);
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .payment-input {
            flex: 1;
            padding: 10px 16px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .payment-input:focus { border-color: var(--accent); }
        .payment-input::placeholder { color: #444; }
        .payment-input::-webkit-inner-spin-button,
        .payment-input::-webkit-outer-spin-button { -webkit-appearance: none; }

        .btn-payment {
            background: transparent;
            border-color: var(--accent);
            color: var(--accent);
            padding: 10px 20px;
            font-size: 13px;
            white-space: nowrap;
        }

        .btn-payment:hover { background: rgba(232, 255, 74, 0.1); }

        /* ── Table ── */
        .table-wrapper {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead { background: var(--surface2); }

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

        tr:last-child td { border-bottom: none; }

        tbody tr { transition: background 0.15s ease; }
        tbody tr:hover { background: var(--surface2); }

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

        .total-paid {
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            color: var(--accent);
        }

        .no-result {
            padding: 40px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
        }

        /* ── Toast ── */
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
            background: rgba(74, 255, 160, 0.12);
            color: var(--success);
            border: 1px solid rgba(74, 255, 160, 0.3);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateX(-50%) translateY(16px); }
            to   { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to   { opacity: 0; pointer-events: none; }
        }
    </style>
</head>
<body>

<div class="page-wrapper">

    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Search <span>Student</span></h1>
        <a href="view_student.php" class="btn-back">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back
        </a>
    </div>

    <!-- Search form -->
    <form method="GET" action="search.php" class="search-form">
        <input type="number" name="id" placeholder="Enter Student ID" value="<?= htmlspecialchars($id) ?>" required>
        <button type="submit" class="btn btn-accent">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Search
        </button>
    </form>

    <!-- Payment form -->
    <?php if ($final): ?>
    <div class="payment-card">
        <p class="payment-card-title">Add Payment</p>
        <form method="POST" action="search.php?id=<?= htmlspecialchars($id) ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <div class="payment-form-row">
                <span class="payment-id-badge">#<?= htmlspecialchars($id) ?></span>
                <input type="number" name="amount" class="payment-input" placeholder="Enter amount" step="0.01" min="0.01" required>
                <button type="submit" class="btn btn-payment">Confirm</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Results table -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Total Paid</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($final): ?>
                <tr>
                    <td class="id-cell">#<?= htmlspecialchars($final['student_id']) ?></td>
                    <td><?= htmlspecialchars($final['student_name']) ?></td>
                    <td>
                        <span class="status-badge status-<?= strtolower($final['status']) ?>">
                            <?= htmlspecialchars($final['status']) ?>
                        </span>
                    </td>
                    <td class="total-paid"><?= htmlspecialchars($final['total_paid']) ?></td>
                </tr>
                <?php else: ?>
                <tr>
                    <td colspan="4" class="no-result">No student found with this ID</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Toast -->
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'payment_added'): ?>
<div class="toast">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
    Payment added successfully!
</div>
<?php endif; ?>

</body>
</html>