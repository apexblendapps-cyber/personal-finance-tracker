<?php
session_start();
require_once './config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

$requestPayload = file_get_contents('php://input');
$request = json_decode($requestPayload, true);

// =========================
// API ENDPOINTS
// =========================
if (isset($request['action'])) {
    header('Content-Type: application/json');
    
    // ADD TRANSACTION
    if ($request['action'] === 'add_transaction') {
        $type = $request['type'];
        $fromAccount = !empty($request['from_account']) ? (int)$request['from_account'] : null;
        $toAccount = !empty($request['to_account']) ? (int)$request['to_account'] : null;
        $amount = (float)$request['amount'];
        $description = trim($request['description']);
        $category = trim($request['category'] ?? '');

        if ($amount <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid amount']);
            exit();
        }

        $allowedIncome = ['Salary', 'Freelance', 'Investments', 'Gift', 'Other'];
        $allowedExpense = ['Food', 'Rent', 'Utilities', 'Transport', 'Entertainment', 'Healthcare', 'Shopping', 'Other'];

        if ($type === 'income' && !in_array($category, $allowedIncome)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid income category']);
            exit();
        } elseif ($type === 'expense' && !in_array($category, $allowedExpense)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid expense category']);
            exit();
        } elseif ($type === 'transfer') {
            $category = 'Transfer';
        }

        // Get External Account for income/expense if not selected
        $external_stmt = $conn->prepare("SELECT account_id FROM account WHERE user_id = ? AND account_type_id = 3 LIMIT 1");
        $external_stmt->bind_param("i", $userId);
        $external_stmt->execute();
        $externalAccountId = $external_stmt->get_result()->fetch_assoc()['account_id'] ?? null;

        $typeMap = ['income' => 1, 'expense' => 2, 'transfer' => 3];
        $tTypeId = $typeMap[$type];

        if ($type === 'income') {
            $fromAccount = $externalAccountId;
            if (!$toAccount) { echo json_encode(['status' => 'error', 'message' => 'Select destination account']); exit(); }
            $conn->query("UPDATE account SET balance = balance + $amount WHERE account_id = $toAccount");
        } elseif ($type === 'expense') {
            $toAccount = $externalAccountId;
            if (!$fromAccount) { echo json_encode(['status' => 'error', 'message' => 'Select source account']); exit(); }
            $conn->query("UPDATE account SET balance = balance - $amount WHERE account_id = $fromAccount");
        } elseif ($type === 'transfer') {
            if (!$fromAccount || !$toAccount) { echo json_encode(['status' => 'error', 'message' => 'Select both accounts']); exit(); }
            if ($fromAccount == $toAccount) { echo json_encode(['status' => 'error', 'message' => 'Accounts cannot be same']); exit(); }
            $conn->query("UPDATE account SET balance = balance - $amount WHERE account_id = $fromAccount");
            $conn->query("UPDATE account SET balance = balance + $amount WHERE account_id = $toAccount");
        }

        $stmt = $conn->prepare("INSERT INTO transaction (user_id, from_account_id, to_account_id, amount, description, t_type_id, category) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiidsis", $userId, $fromAccount, $toAccount, $amount, $description, $tTypeId, $category);
        
        if ($stmt->execute()) echo json_encode(['status' => 'success']);
        else echo json_encode(['status' => 'error', 'message' => $stmt->error]);
        exit();
    }
    
    // CREATE CUSTOM ACCOUNT
    if ($request['action'] === 'create_account') {
        $accName = trim($request['account_name']);
        if(empty($accName)) { echo json_encode(['status' => 'error', 'message' => 'Name required']); exit(); }
        // Create as savings type (2) custom named
        $stmt = $conn->prepare("INSERT INTO account (user_id, account_type_id, account_name) VALUES (?, 2, ?)");
        $stmt->bind_param("is", $userId, $accName);
        if ($stmt->execute()) echo json_encode(['status' => 'success']);
        else echo json_encode(['status' => 'error']);
        exit();
    }

    // SAVE BUDGET
    if ($request['action'] === 'save_budget') {
        $budgetAmount = (float)$request['budget'];
        if ($budgetAmount <= 0) { echo json_encode(['status' => 'error', 'message' => 'Invalid budget']); exit(); }
        $currentMonth = date('Y-m');
        
        $check = $conn->prepare("SELECT budget_id FROM budget WHERE user_id = ? AND month_year = ?");
        $check->bind_param("is", $userId, $currentMonth);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            $update = $conn->prepare("UPDATE budget SET monthly_budget = ?, last_reset = CURRENT_TIMESTAMP WHERE user_id = ? AND month_year = ?");
            $update->bind_param("dis", $budgetAmount, $userId, $currentMonth);
            $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO budget (user_id, monthly_budget, month_year) VALUES (?, ?, ?)");
            $insert->bind_param("ids", $userId, $budgetAmount, $currentMonth);
            $insert->execute();
        }
        echo json_encode(['status' => 'success']);
        exit();
    }

    // INITIAL SETUP ACCOUNTS
    if ($request['action'] === 'setup_accounts') {
        $conn->query("INSERT INTO account (user_id, account_type_id) VALUES ($userId, 1), ($userId, 2), ($userId, 3)");
        echo json_encode(['status' => 'success']);
        exit();
    }
}

// =========================
// FETCH DATA FOR DASHBOARD
// =========================
$currentMonth = date('Y-m');

// Check if user has accounts
$hasAccounts = $conn->query("SELECT 1 FROM account WHERE user_id = $userId LIMIT 1")->num_rows > 0;

// Accounts
$account_data = [];
$totalBalance = 0;
$acc_result = $conn->query("SELECT a.account_id, a.account_type_id, a.account_name, a.balance, t.type_name FROM account a JOIN accounttype t ON a.account_type_id = t.type_id WHERE a.user_id = $userId");
while ($row = $acc_result->fetch_assoc()) {
    $name = $row['account_name'] ? $row['account_name'] : ucfirst($row['type_name']);
    $account_data[] = ['id' => $row['account_id'], 'type' => $row['account_type_id'], 'name' => $name, 'balance' => $row['balance']];
    if($row['account_type_id'] != 3) $totalBalance += $row['balance'];
}

// Stats
$totalIncome = $conn->query("SELECT SUM(amount) as s FROM transaction WHERE user_id = $userId AND t_type_id = 1")->fetch_assoc()['s'] ?? 0;
$totalExpense = $conn->query("SELECT SUM(amount) as s FROM transaction WHERE user_id = $userId AND t_type_id = 2")->fetch_assoc()['s'] ?? 0;

// Budget
$budgetData = $conn->query("SELECT monthly_budget, last_reset FROM budget WHERE user_id = $userId AND month_year = '$currentMonth' LIMIT 1")->fetch_assoc();
$totalBudget = $budgetData['monthly_budget'] ?? 0;
$budgetResetDate = $budgetData['last_reset'] ?? 'Not set';
$remainingBudget = $totalBudget - $totalExpense;
$budgetPercentage = $totalBudget > 0 ? min(($totalExpense / $totalBudget) * 100, 100) : 0;

// Transactions
$recentTransactions = [];
$catExpenses = [];
$tr_result = $conn->query("SELECT tr.amount, tr.description, tr.created_at, tr.category, tt.type_name FROM transaction tr JOIN transactiontype tt ON tr.t_type_id = tt.t_type_id WHERE tr.user_id = $userId ORDER BY tr.created_at DESC LIMIT 10");
while ($row = $tr_result->fetch_assoc()) {
    $recentTransactions[] = $row;
    if ($row['type_name'] === 'expense') {
        $cat = $row['category'] ?: 'Other';
        $catExpenses[$cat] = ($catExpenses[$cat] ?? 0) + $row['amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Tracker - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --primary: #2563eb; --sidebar: #0f172a; --bg: #f8fafc; --text: #1e293b; --muted: #64748b; --card: #fff; --success: #10b981; --danger: #ef4444; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg); color: var(--text); display: flex; height: 100vh; overflow: hidden; }
        
        /* Splash Screen */
        #splash { position: fixed; inset: 0; background: var(--sidebar); z-index: 9999; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; transition: opacity 0.5s; }
        .loader { border: 4px solid rgba(255,255,255,0.1); border-top: 4px solid var(--primary); border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin-top: 20px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Sidebar */
        .sidebar { width: 250px; background: var(--sidebar); color: white; display: flex; flex-direction: column; padding: 20px; transition: transform 0.3s; }
        .logo { font-size: 1.5rem; font-weight: 700; margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; }
        .nav-item { padding: 12px 15px; margin-bottom: 5px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 10px; color: #cbd5e1; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-close { display: none; }
        
        /* Main Content */
        .main-content { flex: 1; overflow-y: auto; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { font-size: 2rem; color: var(--sidebar); }
        .mobile-toggle { display: none; cursor: pointer; }
        .btn { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 500; display: inline-flex; align-items: center; gap: 5px; transition: 0.3s; }
        .btn:hover { background: #1d4ed8; }
        .btn-outline { background: transparent; border: 1px solid var(--primary); color: var(--primary); }

        /* Cards & Grid */
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card { background: var(--card); padding: 20px; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .card h3 { font-size: 0.9rem; color: var(--muted); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        .card .value { font-size: 1.8rem; font-weight: 700; }
        .val-success { color: var(--success); } .val-danger { color: var(--danger); }
        
        /* Tables & Lists */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { color: var(--muted); font-weight: 500; font-size: 0.9rem; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; background: #e2e8f0; }
        
        /* Forms */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 0.9rem; color: var(--text); }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem; }
        
        /* Sections */
        .section { display: none; animation: fadeIn 0.3s; }
        .section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        @media (max-width: 768px) {
            .sidebar { position: fixed; inset: 0; width: 100%; z-index: 100; transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .mobile-toggle, .sidebar-close { display: block; }
            .grid-2 { grid-template-columns: 1fr; }
            .main-content { padding: 15px; }
        }
        @media (max-width: 480px) {
            .grid-4 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div id="splash">
        <h2>Finance Tracker</h2>
        <div class="loader"></div>
    </div>

    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fa-solid fa-building-columns"></i> Finance
            <i class="fa-solid fa-xmark sidebar-close" onclick="toggleSidebar()" style="margin-left:auto; cursor:pointer;"></i>
        </div>
        <div class="nav-item active" onclick="switchSection('dashboard')"><i class="fa-solid fa-chart-pie"></i> Dashboard</div>
        <div class="nav-item" onclick="switchSection('accounts')"><i class="fa-solid fa-wallet"></i> Accounts</div>
        <div class="nav-item" onclick="switchSection('transactions')"><i class="fa-solid fa-file-invoice-dollar"></i> Transactions</div>
        <div class="nav-item" onclick="switchSection('budget')"><i class="fa-solid fa-piggy-bank"></i> Budget</div>
        <div style="flex:1"></div>
        <div class="nav-item" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket"></i> Logout</div>
    </aside>

    <main class="main-content">
        <div class="header">
            <div style="display:flex; align-items:center; gap:15px;">
                <i class="fa-solid fa-bars mobile-toggle" onclick="toggleSidebar()"></i>
                <h1 id="pageTitle">Dashboard</h1>
            </div>
            <div>
                <a href="export.php" class="btn btn-outline"><i class="fa-solid fa-download"></i> Export</a>
            </div>
        </div>

        <?php if (!$hasAccounts): ?>
            <div class="card" style="text-align:center; padding: 50px;">
                <h2>Welcome to Finance Tracker!</h2>
                <p style="margin:20px 0;">Let's set up your default accounts to get started.</p>
                <button class="btn" onclick="setupAccounts()">Setup Accounts</button>
            </div>
        <?php else: ?>

        <!-- DASHBOARD SECTION -->
        <div id="dashboard" class="section active">
            <div class="grid-4">
                <div class="card"><h3>Total Balance</h3><div class="value">₹<?= number_format($totalBalance, 2) ?></div></div>
                <div class="card"><h3>Total Income</h3><div class="value val-success">₹<?= number_format($totalIncome, 2) ?></div></div>
                <div class="card"><h3>Total Expense</h3><div class="value val-danger">₹<?= number_format($totalExpense, 2) ?></div></div>
                <div class="card"><h3>Remaining Budget</h3><div class="value <?= $remainingBudget < 0 ? 'val-danger' : '' ?>">₹<?= number_format($remainingBudget, 2) ?></div></div>
            </div>

            <div class="grid-2">
                <div class="card">
                    <h3>Income vs Expense</h3>
                    <div style="position: relative; height: 200px; width: 100%;">
                        <canvas id="overviewChart"></canvas>
                    </div>
                </div>
                <div class="card">
                    <h3>Recent Transactions</h3>
                    <div style="overflow-x:auto;">
                        <?php if (empty($recentTransactions)): ?>
                            <p style="color:var(--muted); text-align:center; padding: 20px 0;">No transactions yet.</p>
                        <?php else: ?>
                        <table>
                            <tr><th>Date & Time</th><th>Desc</th><th>Amount</th><th>Type</th></tr>
                            <?php foreach(array_slice($recentTransactions, 0, 5) as $tr): ?>
                            <tr>
                                <td style="font-size:0.85rem; color:var(--muted);"><?= date('M d, Y h:i A', strtotime($tr['created_at'])) ?></td>
                                <td><?= htmlspecialchars($tr['description']) ?></td>
                                <td class="<?= $tr['type_name']=='expense' ? 'val-danger' : 'val-success' ?>">₹<?= number_format($tr['amount'], 2) ?></td>
                                <td><span class="badge"><?= ucfirst($tr['type_name']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ACCOUNTS SECTION -->
        <div id="accounts" class="section">
            <div style="display:flex; justify-content:space-between; margin-bottom: 20px;">
                <h2>Your Accounts</h2>
                <button class="btn" onclick="document.getElementById('newAccForm').style.display='block'">+ New Account</button>
            </div>
            
            <div id="newAccForm" class="card" style="display:none; margin-bottom:20px;">
                <form onsubmit="createAccount(event)">
                    <div class="form-group">
                        <label>Custom Account Name</label>
                        <input type="text" id="accName" class="form-control" required>
                    </div>
                    <button type="submit" class="btn">Create</button>
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('newAccForm').style.display='none'">Cancel</button>
                </form>
            </div>

            <div class="grid-4">
                <?php foreach($account_data as $acc): if($acc['type']==3) continue; ?>
                <div class="card">
                    <h3><?= htmlspecialchars($acc['name']) ?></h3>
                    <div class="value">₹<?= number_format($acc['balance'], 2) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- TRANSACTIONS SECTION -->
        <div id="transactions" class="section">
            <div class="grid-2">
                <div class="card">
                    <h3>Add Transaction</h3>
                    <form onsubmit="addTransaction(event)">
                        <div class="form-group">
                            <label>Type</label>
                            <select id="trType" class="form-control" onchange="toggleAccFields()" required>
                                <option value="expense">Expense</option>
                                <option value="income">Income</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                        <div class="form-group" id="fromAccDiv">
                            <label>From Account</label>
                            <select id="fromAcc" class="form-control">
                                <?php foreach($account_data as $acc): if($acc['type']!=3): ?>
                                <option value="<?= $acc['id'] ?>"><?= htmlspecialchars($acc['name']) ?> (₹<?= $acc['balance'] ?>)</option>
                                <?php endif; endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group" id="toAccDiv" style="display:none;">
                            <label>To Account</label>
                            <select id="toAcc" class="form-control">
                                <?php foreach($account_data as $acc): if($acc['type']!=3): ?>
                                <option value="<?= $acc['id'] ?>"><?= htmlspecialchars($acc['name']) ?> (₹<?= $acc['balance'] ?>)</option>
                                <?php endif; endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount (₹)</label>
                            <input type="number" step="0.01" id="trAmount" class="form-control" required>
                        </div>
                        <div class="form-group" id="categoryDiv">
                            <label>Category</label>
                            <select id="trCat" class="form-control" required></select>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" id="trDesc" class="form-control" required>
                        </div>
                        <button type="submit" class="btn">Add Transaction</button>
                    </form>
                </div>
                
                <div class="card">
                    <h3>Transaction History</h3>
                    <div style="overflow-x:auto; max-height:400px; overflow-y:auto;">
                        <?php if (empty($recentTransactions)): ?>
                            <p style="color:var(--muted); text-align:center; padding: 20px 0;">No transactions yet.</p>
                        <?php else: ?>
                        <table>
                            <tr><th>Date & Time</th><th>Category</th><th>Amount</th></tr>
                            <?php foreach($recentTransactions as $tr): ?>
                            <tr>
                                <td style="font-size:0.85rem; color:var(--muted);"><?= date('M d, Y h:i A', strtotime($tr['created_at'])) ?></td>
                                <td><?= htmlspecialchars($tr['category'] ?: $tr['description']) ?></td>
                                <td class="<?= $tr['type_name']=='expense' ? 'val-danger' : 'val-success' ?>">₹<?= number_format($tr['amount'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- BUDGET SECTION -->
        <div id="budget" class="section">
            <div class="grid-2">
                <div class="card">
                    <h3>Set Monthly Budget</h3>
                    <p style="margin-bottom:15px; color:var(--muted); font-size:0.9rem;">
                        Last Reset: <?= $budgetResetDate !== 'Not set' ? date('M d, Y h:i A', strtotime($budgetResetDate)) : 'Never' ?>
                    </p>
                    <form onsubmit="saveBudget(event)">
                        <div class="form-group">
                            <label>Budget Amount (₹)</label>
                            <input type="number" step="0.01" id="budgetAmount" class="form-control" value="<?= $totalBudget ?>" required>
                        </div>
                        <button type="submit" class="btn">Update Budget</button>
                    </form>
                    
                    <div style="margin-top:30px;">
                        <h4 style="margin-bottom:10px;">Budget Usage</h4>
                        <div style="background:#e2e8f0; height:12px; border-radius:6px; overflow:hidden;">
                            <div style="background:var(--primary); height:100%; width:<?= $budgetPercentage ?>%;"></div>
                        </div>
                        <p style="text-align:right; font-size:0.85rem; margin-top:5px; color:var(--muted);"><?= number_format($budgetPercentage, 1) ?>% Used</p>
                    </div>
                </div>
                
                <div class="card">
                    <h3>Expense Breakdown</h3>
                    <?php if(empty($catExpenses)): ?>
                        <p style="color:var(--muted);">No expenses yet.</p>
                    <?php else: ?>
                        <div style="position: relative; height: 200px; width: 100%;">
                            <canvas id="expenseChart"></canvas>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php endif; ?>
    </main>

    <script>
        // Splash Screen
        window.onload = function() {
            setTimeout(() => {
                document.getElementById('splash').style.opacity = '0';
                setTimeout(() => document.getElementById('splash').style.display = 'none', 500);
            }, 800);
            
            <?php if ($hasAccounts): ?>
            initCharts();
            if (document.getElementById('trType')) {
                toggleAccFields();
            }
            <?php endif; ?>
        };

        // Navigation
        function switchSection(id) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            event.currentTarget.classList.add('active');
            document.getElementById('pageTitle').innerText = event.currentTarget.innerText.trim();
            if(window.innerWidth <= 768) toggleSidebar();
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        // Charts
        function initCharts() {
            const ctx1 = document.getElementById('overviewChart');
            if(ctx1) {
                new Chart(ctx1, {
                    type: 'doughnut',
                    data: {
                        labels: ['Income', 'Expense'],
                        datasets: [{
                            data: [<?= $totalIncome ?>, <?= $totalExpense ?>],
                            backgroundColor: ['#10b981', '#ef4444'],
                            borderWidth: 0
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '70%' }
                });
            }

            const ctx2 = document.getElementById('expenseChart');
            if(ctx2) {
                const catLabels = <?= json_encode(array_keys($catExpenses)) ?>;
                const catData = <?= json_encode(array_values($catExpenses)) ?>;
                new Chart(ctx2, {
                    type: 'pie',
                    data: {
                        labels: catLabels,
                        datasets: [{
                            data: catData,
                            backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#ec4899', '#14b8a6', '#64748b'],
                            borderWidth: 0
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }
        }

        // API Calls
        async function postData(data) {
            try {
                const res = await fetch('dashboard_p.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                return await res.json();
            } catch(e) { return {status:'error'}; }
        }

        function setupAccounts() {
            postData({action: 'setup_accounts'}).then(r => window.location.reload());
        }

        const incomeCategories = ['Salary', 'Freelance', 'Investments', 'Gift', 'Other'];
        const expenseCategories = ['Food', 'Rent', 'Utilities', 'Transport', 'Entertainment', 'Healthcare', 'Shopping', 'Other'];

        function toggleAccFields() {
            const type = document.getElementById('trType').value;
            document.getElementById('fromAccDiv').style.display = type === 'income' ? 'none' : 'block';
            document.getElementById('toAccDiv').style.display = type === 'expense' ? 'none' : 'block';
            
            const catSelect = document.getElementById('trCat');
            const catDiv = document.getElementById('categoryDiv');
            if (!catSelect || !catDiv) return;
            
            catSelect.innerHTML = '';
            
            if (type === 'income') {
                catDiv.style.display = 'block';
                incomeCategories.forEach(cat => {
                    const opt = document.createElement('option');
                    opt.value = cat;
                    opt.textContent = cat;
                    catSelect.appendChild(opt);
                });
            } else if (type === 'expense') {
                catDiv.style.display = 'block';
                expenseCategories.forEach(cat => {
                    const opt = document.createElement('option');
                    opt.value = cat;
                    opt.textContent = cat;
                    catSelect.appendChild(opt);
                });
            } else {
                // transfer
                catDiv.style.display = 'none';
                const opt = document.createElement('option');
                opt.value = 'Transfer';
                opt.textContent = 'Transfer';
                catSelect.appendChild(opt);
            }
        }

        async function addTransaction(e) {
            e.preventDefault();
            const data = {
                action: 'add_transaction',
                type: document.getElementById('trType').value,
                amount: document.getElementById('trAmount').value,
                category: document.getElementById('trCat').value,
                description: document.getElementById('trDesc').value,
                from_account: document.getElementById('fromAcc')?.value,
                to_account: document.getElementById('toAcc')?.value
            };
            const res = await postData(data);
            if(res.status==='success') {
                Swal.fire('Success', 'Transaction added', 'success').then(()=>window.location.reload());
            } else Swal.fire('Error', res.message||'Failed', 'error');
        }

        async function createAccount(e) {
            e.preventDefault();
            const data = { action: 'create_account', account_name: document.getElementById('accName').value };
            const res = await postData(data);
            if(res.status==='success') window.location.reload();
            else Swal.fire('Error', 'Failed to create account', 'error');
        }

        async function saveBudget(e) {
            e.preventDefault();
            const data = { action: 'save_budget', budget: document.getElementById('budgetAmount').value };
            const res = await postData(data);
            if(res.status==='success') {
                Swal.fire('Saved', 'Budget has been updated', 'success').then(()=>window.location.reload());
            } else Swal.fire('Error', res.message, 'error');
        }

        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of your session.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Yes, logout'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = 'logout.php';
            });
        }
    </script>
</body>
</html>