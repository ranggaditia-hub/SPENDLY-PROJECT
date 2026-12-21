<?php
session_start();
require_once 'koneksi.php';

if ($_SESSION['nama'] == "") {
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPENDLY | Transactions</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main class="app-main">

        <!-- Page Header -->
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Transactions</h3>
                <p class="text-muted mb-0">
                    Manage and track your income and expenses.
                </p>
            </div>
        </div>

        <!-- Page Content -->
        <div class="app-content">
            <div class="container-fluid">

                
<!-- TRANSACTION SUMMARY -->
<div class="row g-3 mb-4">

    <!-- TOTAL INCOME -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Income</span>
                    <div class="rounded-3 p-2" style="background:#e8f8ef;">
                        <i class="bi bi-wallet2 fs-4" style="color:#16a36a;"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1" id="totalIncome">Rp0</h4>
                <small class="text-muted">Total money received</small>
            </div>
        </div>
    </div>

    <!-- TOTAL EXPENSE -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Expense</span>
                    <div class="rounded-3 p-2" style="background:#fff0f1;">
                        <i class="bi bi-cart3 fs-4" style="color:#e45b72;"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1" id="totalExpense">Rp0</h4>
                <small class="text-muted">Total money spent</small>
            </div>
        </div>
    </div>

    <!-- NET BALANCE -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Net Balance</span>
                    <div class="rounded-3 p-2" style="background:#f3ebff;">
                        <i class="bi bi-wallet-fill fs-4" style="color:#7828e8;"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1" id="netBalance">Rp0</h4>
                <small class="text-muted">Income minus expenses</small>
            </div>
        </div>
    </div>

    <!-- TOTAL TRANSACTIONS -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Transactions</span>
                    <div class="rounded-3 p-2" style="background:#fff5e6;">
                        <i class="bi bi-receipt fs-4" style="color:#e5a12a;"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1" id="totalTransactions">0</h4>
                <small class="text-muted">Recorded transactions</small>
            </div>
        </div>
    </div>

</div>


<!-- TRANSACTION ACTION -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h5 class="fw-bold mb-1">Transaction History</h5>
        <p class="text-muted mb-0">
            View and manage all your transactions.
        </p>
    </div>

    <button class="btn text-white rounded-3 px-4"
            style="background:#7828e8;"
            data-bs-toggle="modal"
            data-bs-target="#addTransactionModal">

        <i class="bi bi-plus-lg me-2"></i>
        Add Transaction

    </button>

</div>


<!-- TRANSACTION TABLE -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted">
                        <th>Description</th>
                        <th>Category</th>
                        <th>Wallet</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody id="transactionList">
                    <tr id="emptyTransaction">
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                            No transactions yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- ADD TRANSACTION MODAL -->
<div class="modal fade" id="addTransactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-header border-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold">Add Transaction</h5>
                    <p class="text-muted small mb-0">
                        Record your income or expense.
                    </p>
                </div>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-4 pb-4">

                <form id="transactionForm">

                    <!-- Transaction Type -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Transaction Type</label>
                        <select class="form-select" id="transactionType" required>
                            <option value="">Choose type</option>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" class="form-control"
                               id="transactionDescription"
                               placeholder="e.g. Monthly salary" required>
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount (Rp)</label>
                        <input type="number" class="form-control"
                               id="transactionAmount"
                               placeholder="Enter amount"
                               min="1" step="1" required>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select class="form-select" id="transactionCategory" required>
                            <option value="">Choose category</option>
                            <option value="Salary">Salary</option>
                            <option value="Food & Drinks">Food & Drinks</option>
                            <option value="Transportation">Transportation</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Entertainment">Entertainment</option>
                            <option value="Bills">Bills</option>
                            <option value="Health">Health</option>
                            <option value="Education">Education</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Wallet -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Wallet</label>
                        <select class="form-select" id="transactionWallet" required>
                            <option value="">Choose wallet</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank Account">Bank Account</option>
                            <option value="E-Wallet">E-Wallet</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date</label>
                        <input type="date" class="form-control"
                               id="transactionDate" required>
                    </div>

                    <!-- Notes -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes (Optional)</label>
                        <textarea class="form-control"
                                  id="transactionNotes"
                                  rows="2"
                                  placeholder="Add some notes..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button"
                                class="btn btn-light rounded-3"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn text-white rounded-3 px-4"
                                style="background:#7828e8;"
                                id="saveTransactionBtn">
                            Save Transaction
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


            </div>
        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/adminlte.js"></script>

<script>
// ===================================
// TRANSACTION SYSTEM
// ===================================

// Ambil data transaksi dari LocalStorage
let transactions = JSON.parse(
    localStorage.getItem('spendlyTransactions') || '[]'
);

// Format Rupiah
function formatRupiah(amount) {
    return 'Rp' + Number(amount).toLocaleString('id-ID');
}

// Simpan transaksi
function saveTransactions() {
    localStorage.setItem(
        'spendlyTransactions',
        JSON.stringify(transactions)
    );
}

// Tampilkan transaksi
function renderTransactions() {

    const transactionList = document.getElementById('transactionList');

    transactionList.innerHTML = '';

    let totalIncome = 0;
    let totalExpense = 0;

    transactions.forEach(transaction => {

        if (transaction.type === 'income') {
            totalIncome += transaction.amount;
        } else {
            totalExpense += transaction.amount;
        }

        const row = document.createElement('tr');

        const description = document.createElement('td');
        description.textContent = transaction.description;

        const category = document.createElement('td');
        category.textContent = transaction.category;

        const wallet = document.createElement('td');
        wallet.textContent = transaction.wallet;

        const date = document.createElement('td');
        date.textContent = transaction.date;

        const amount = document.createElement('td');
        amount.textContent =
            (transaction.type === 'income' ? '+' : '-') +
            formatRupiah(transaction.amount);

        amount.style.color =
            transaction.type === 'income' ? '#16a36a' : '#e45b72';

        amount.style.fontWeight = 'bold';

        const type = document.createElement('td');

        const badge = document.createElement('span');
        badge.className = transaction.type === 'income'
            ? 'badge rounded-pill bg-success-subtle text-success'
            : 'badge rounded-pill bg-danger-subtle text-danger';

        badge.textContent =
            transaction.type === 'income' ? 'Income' : 'Expense';

        type.appendChild(badge);

// Action buttons
const action = document.createElement('td');
action.className = 'text-center';

action.innerHTML = `
    <button class="btn btn-sm btn-light text-primary me-1"
            onclick="editTransaction(${transactions.indexOf(transaction)})">
        <i class="bi bi-pencil-square"></i>
    </button>

    <button class="btn btn-sm btn-light text-danger"
            onclick="deleteTransaction(${transactions.indexOf(transaction)})">
        <i class="bi bi-trash"></i>
    </button>
`;

row.append(
    description,
    category,
    wallet,
    date,
    amount,
    type,
    action
);

        transactionList.appendChild(row);

    });

    // Tampilkan pesan jika belum ada transaksi
    if (transactions.length === 0) {

        transactionList.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                    No transactions yet.
                </td>
            </tr>
        `;
    }

    // Update summary cards
    document.getElementById('totalIncome').textContent =
        formatRupiah(totalIncome);

    document.getElementById('totalExpense').textContent =
        formatRupiah(totalExpense);

    document.getElementById('netBalance').textContent =
        formatRupiah(totalIncome - totalExpense);

    document.getElementById('totalTransactions').textContent =
        transactions.length;
}


// ===================================
// ADD NEW TRANSACTION
// ===================================

document.getElementById('transactionForm')
.addEventListener('submit', function(event) {

    event.preventDefault();

    const transaction = {

        type: document.getElementById('transactionType').value,

        description: document.getElementById('transactionDescription').value,

        amount: Number(
            document.getElementById('transactionAmount').value
        ),

        category: document.getElementById('transactionCategory').value,

        wallet: document.getElementById('transactionWallet').value,

        date: document.getElementById('transactionDate').value,

        notes: document.getElementById('transactionNotes').value

    };

    // Tambahkan transaksi baru
    transactions.push(transaction);

    // Simpan ke LocalStorage
    saveTransactions();

    // Perbarui tampilan
    renderTransactions();

    // Reset form
    this.reset();

    // Tutup modal
    const modalElement =
        document.getElementById('addTransactionModal');

    bootstrap.Modal.getOrCreateInstance(modalElement).hide();

});


// Tampilkan data ketika halaman dibuka
renderTransactions();
</script>

</body>
</html>


