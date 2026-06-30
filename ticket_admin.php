<?php

/**
 * ticket_admin.php
 * ─────────────────────────────────────────────────────────────────
 * Simple admin panel to update ticket steps.
 * Password-protected. Place in same folder as tickets.json.
 *
 * USAGE: Open https://www.arkcanton.com/ticket_admin.php
 * PASSWORD: change ADMIN_PASSWORD below
 * ─────────────────────────────────────────────────────────────────
 */

define('ADMIN_PASSWORD', 'arkcanton2024');   // ← Change this!
define('TICKETS_FILE',   __DIR__ . '/tickets.json');

session_start();

/* ── Login ── */
if ($_POST['action'] ?? '' === 'login') {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['admin_ok'] = true;
    } else {
        $loginError = 'Wrong password.';
    }
}
if ($_POST['action'] ?? '' === 'logout') {
    unset($_SESSION['admin_ok']);
}

$isLoggedIn = !empty($_SESSION['admin_ok']);

/* ── Load tickets ── */
function loadTickets(): array
{
    if (!file_exists(TICKETS_FILE)) return [];
    $raw = file_get_contents(TICKETS_FILE);
    return $raw ? (json_decode($raw, true) ?: []) : [];
}

function saveTickets(array $data): void
{
    file_put_contents(TICKETS_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$message = '';

/* ── Update ticket step ── */
if ($isLoggedIn && ($_POST['action'] ?? '') === 'update_step') {
    $tid      = $_POST['ticket_id']   ?? '';
    $newStep  = (int)($_POST['new_step'] ?? 1);
    $engineer = trim($_POST['engineer'] ?? '');
    $tickets  = loadTickets();

    if (isset($tickets[$tid]) && $newStep >= 1 && $newStep <= 4) {
        $tickets[$tid]['current_step'] = $newStep;
        $now = date('d-M-Y  H:i') . ' IST';

        // Mark all steps up to newStep as done, current as active, rest pending
        foreach ($tickets[$tid]['steps'] as $i => &$step) {
            $sNum = $step['step'];
            if ($sNum < $newStep) {
                $step['status'] = 'done';
                if (!$step['timestamp']) {
                    $step['timestamp']     = time();
                    $step['timestamp_str'] = $now;
                }
            } elseif ($sNum === $newStep) {
                $step['status']        = ($newStep === 4) ? 'done' : 'active';
                $step['timestamp']     = time();
                $step['timestamp_str'] = $now;
                if ($engineer) $step['engineer'] = $engineer;
            } else {
                $step['status'] = 'pending';
            }
        }
        unset($step);

        saveTickets($tickets);
        $message = "✅ Ticket <strong>{$tid}</strong> updated to Step {$newStep}.";
    }
}

$tickets = $isLoggedIn ? loadTickets() : [];
$stepLabels = ['Ticket Received', 'Engineer Assigned', 'Work In Progress', 'Issue Resolved'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ticket Admin — Ark Canton</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            color: #0d1520;
            min-height: 100vh
        }

        .top {
            background: linear-gradient(135deg, #004e5c, #00b3a9);
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .top h1 {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: -.01em
        }

        .top-sub {
            color: rgba(255, 255, 255, .6);
            font-size: .8rem;
            margin-top: 2px
        }

        .logout {
            background: rgba(255, 255, 255, .15);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 6px;
            padding: 7px 16px;
            cursor: pointer;
            font-size: .82rem;
            font-weight: 600;
            transition: background .2s
        }

        .logout:hover {
            background: rgba(255, 255, 255, .28)
        }

        .main {
            max-width: 1100px;
            margin: 28px auto;
            padding: 0 20px
        }

        .msg {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: .9rem
        }

        /* Login */
        .login-box {
            max-width: 360px;
            margin: 80px auto;
            background: #fff;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, .12)
        }

        .login-box h2 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #0d1520
        }

        .login-box input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #dde8ef;
            border-radius: 8px;
            font-size: .92rem;
            margin-bottom: 14px;
            color: #0d1520
        }

        .login-box input:focus {
            outline: none;
            border-color: #00b3a9;
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .12)
        }

        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #006070, #00b3a9);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: .92rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s
        }

        .login-btn:hover {
            opacity: .88
        }

        .login-err {
            background: #ffebee;
            color: #c62828;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: .84rem;
            margin-bottom: 14px
        }


        
        /* Tickets table */
        .card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .07);
            overflow: hidden;
            margin-bottom: 28px
        }

        .card-head {
            background: linear-gradient(135deg, #f4f9fb, #eef5f7);
            padding: 16px 22px;
            border-bottom: 1px solid #e5eef3;
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .card-head h2 {
            font-size: 1rem;
            font-weight: 700;
            color: #0d1520
        }

        .card-head span {
            font-size: .78rem;
            color: #637585;
            background: rgba(0, 179, 169, .1);
            border: 1px solid rgba(0, 179, 169, .2);
            border-radius: 100px;
            padding: 3px 12px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th {
            text-align: left;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #637585;
            padding: 11px 16px;
            border-bottom: 1px solid #e5eef3;
            background: #f9fbfc
        }

        td {
            padding: 13px 16px;
            border-bottom: 1px solid #f0f4f6;
            font-size: .86rem;
            vertical-align: top
        }

        tr:last-child td {
            border-bottom: none
        }

        tr:hover td {
            background: #fafcfd
        }

        .tid {
            font-family: monospace;
            font-size: .82rem;
            font-weight: 700;
            color: #006070
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase
        }

        .badge--1 {
            background: rgba(0, 179, 169, .08);
            color: #006070;
            border: 1px solid rgba(0, 179, 169, .2)
        }

        .badge--2 {
            background: rgba(255, 193, 7, .1);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, .3)
        }

        .badge--3 {
            background: rgba(33, 150, 243, .1);
            color: #0d47a1;
            border: 1px solid rgba(33, 150, 243, .25)
        }

        .badge--4 {
            background: rgba(76, 175, 80, .1);
            color: #1b5e20;
            border: 1px solid rgba(76, 175, 80, .25)
        }

        select.step-sel {
            border: 1.5px solid #dde8ef;
            border-radius: 6px;
            padding: 6px 28px 6px 10px;
            font-size: .82rem;
            background: #fafbfc;
            cursor: pointer;
            color: #0d1520;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='7' viewBox='0 0 10 7'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%2300b3a9' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center
        }

        select.step-sel:focus {
            outline: none;
            border-color: #00b3a9;
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .1)
        }

        input.eng-inp {
            border: 1.5px solid #dde8ef;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: .82rem;
            background: #fafbfc;
            width: 100%;
            margin-top: 6px;
            color: #0d1520
        }

        input.eng-inp:focus {
            outline: none;
            border-color: #00b3a9;
            box-shadow: 0 0 0 3px rgba(0, 179, 169, .1)
        }

        .upd-btn {
            background: linear-gradient(135deg, #006070, #00b3a9);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 7px 16px;
            font-size: .78rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity .2s, transform .2s
        }

        .upd-btn:hover {
            opacity: .88;
            transform: translateY(-1px)
        }

        .empty {
            text-align: center;
            padding: 48px;
            color: #637585;
            font-size: .92rem
        }

        @media(max-width:700px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block
            }

            th {
                display: none
            }

            td {
                border-bottom: none;
                padding: 8px 16px
            }

            td::before {
                content: attr(data-label);
                font-size: .65rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #637585;
                display: block;
                margin-bottom: 3px
            }

            td:last-child {
                border-bottom: 1px solid #f0f4f6
            }
        }
    </style>
</head>

<body>

    <?php if (!$isLoggedIn): ?>
        <!-- LOGIN SCREEN -->
        <div class="top">
            <div>
                <h1>&#128203; Ark Canton — Ticket Admin</h1>
                <div class="top-sub">Secure access required</div>
            </div>
        </div>
        <div class="login-box">
            <h2>Admin Login</h2>
            <?php if (!empty($loginError)): ?>
                <div class="login-err"><?= htmlspecialchars($loginError) ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <input type="password" name="password" placeholder="Enter admin password" autofocus required>
                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>

    <?php else: ?>
        <!-- ADMIN PANEL -->
        <div class="top">
            <div>
                <h1>&#128203; Ticket Admin Panel</h1>
                <div class="top-sub">Ark Canton Enterprises — Service Desk</div>
            </div>
            <form method="POST" style="margin:0"><input type="hidden" name="action" value="logout"><button type="submit" class="logout">Logout</button></form>
        </div>

        <div class="main">

            <?php if ($message): ?>
                <div class="msg"><?= $message ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-head">
                    <h2>All Tickets</h2>
                    <span><?= count($tickets) ?> total</span>
                </div>

                <?php if (empty($tickets)): ?>
                    <div class="empty">No tickets logged yet. They will appear here once customers submit requests.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Logged</th>
                                <th>Contact</th>
                                <th>Device</th>
                                <th>Segment</th>
                                <th>Current Step</th>
                                <th>Update Step</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Sort newest first
                            $sorted = $tickets;
                            usort($sorted, fn($a, $b) => ($b['created_at'] ?? 0) - ($a['created_at'] ?? 0));
                            foreach ($sorted as $t):
                                $step = (int)($t['current_step'] ?? 1);
                            ?>
                                <tr>
                                    <td data-label="Ticket ID"><span class="tid"><?= htmlspecialchars($t['id']) ?></span></td>
                                    <td data-label="Logged"><?= htmlspecialchars($t['created_str'] ?? '') ?></td>
                                    <td data-label="Contact">
                                        <strong><?= htmlspecialchars($t['name'] ?? '') ?></strong><br>
                                        <span style="color:#637585;font-size:.78rem"><?= htmlspecialchars($t['phone'] ?? '') ?></span><br>
                                        <span style="color:#637585;font-size:.78rem"><?= htmlspecialchars($t['email'] ?? '') ?></span>
                                    </td>
                                    <td data-label="Device">
                                        <?= htmlspecialchars($t['brand'] ?? '') ?> <?= htmlspecialchars($t['model'] ?? '') ?><br>
                                        <span style="color:#637585;font-size:.78rem">S/N: <?= htmlspecialchars($t['serial'] ?? '') ?></span>
                                    </td>
                                    <td data-label="Segment"><?= htmlspecialchars($t['segment'] ?? '') ?></td>
                                    <td data-label="Current Step">
                                        <span class="badge badge--<?= $step ?>"><?= $step ?> — <?= htmlspecialchars($stepLabels[$step - 1] ?? '') ?></span>
                                    </td>
                                    <td data-label="Update">
                                        <form method="POST" style="min-width:170px">
                                            <input type="hidden" name="action" value="update_step">
                                            <input type="hidden" name="ticket_id" value="<?= htmlspecialchars($t['id']) ?>">
                                            <select name="new_step" class="step-sel">
                                                <?php for ($s = 1; $s <= 4; $s++): ?>
                                                    <option value="<?= $s ?>" <?= $s === $step ? 'selected' : '' ?>>
                                                        Step <?= $s ?>: <?= $stepLabels[$s - 1] ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                            <input type="text" name="engineer" class="eng-inp"
                                                placeholder="Engineer name (optional)"
                                                value="<?= htmlspecialchars($t['steps'][$step - 1]['engineer'] ?? '') ?>">
                                            <button type="submit" class="upd-btn">&#9998; Update</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

        </div>
    <?php endif; ?>

</body>

</html>