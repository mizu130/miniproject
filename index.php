<?php

$expensesFile = "expenses.json";

if (!file_exists($expensesFile)) {
    file_put_contents($expensesFile, "[]");
}

$expenses = json_decode(file_get_contents($expensesFile), true);

$totalExpenses = 0;

foreach ($expenses as $expense) {
    $totalExpenses += $expense["amount"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Expense Tracker</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <header>

            <div>
                <p class="subtitle">PERSONAL FINANCE</p>

                <h1>Expense Tracker</h1>

                <p class="description">
                    Manage and monitor your daily expenses.
                </p>
            </div>

            <a href="#add-expense" class="add-button">
                + Add Expense
            </a>

        </header>


        <section class="summary">

            <div class="summary-card">

                <div class="icon">💰</div>

                <div>
                    <p>Total Expenses</p>

                    <h2>
                        $<?php echo number_format($totalExpenses, 2); ?>
                    </h2>
                </div>

            </div>


            <div class="summary-card">

                <div class="icon">🧾</div>

                <div>
                    <p>Total Records</p>

                    <h2>
                        <?php echo count($expenses); ?>
                    </h2>
                </div>

            </div>

        </section>


        <section class="content">

            <div class="section-header">

                <div>
                    <h2>Recent Expenses</h2>

                    <p>
                        Your latest expense records
                    </p>
                </div>

            </div>


            <?php if (count($expenses) > 0) { ?>

                <div class="expense-list">

                    <?php foreach (array_reverse($expenses) as $expense) { ?>

                        <div class="expense-item">

                            <div class="expense-info">

                                <div class="category-icon">
                                    <?php echo $expense["icon"]; ?>
                                </div>

                                <div>

                                    <h3>
                                        <?php echo htmlspecialchars($expense["title"]); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($expense["category"]); ?>
                                        •
                                        <?php echo htmlspecialchars($expense["date"]); ?>
                                    </p>

                                </div>

                            </div>


                            <div class="expense-actions">

                                <strong>
                                    -$<?php echo number_format($expense["amount"], 2); ?>
                                </strong>

                                <a
                                    href="delete_expense.php?id=<?php echo $expense["id"]; ?>"
                                    onclick="return confirm('Delete this expense?');"
                                    class="delete-button"
                                >
                                    Delete
                                </a>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <div class="empty-state">

                    <div class="empty-icon">📊</div>

                    <h3>No expenses yet</h3>

                    <p>
                        Start tracking your expenses by adding your first record.
                    </p>

                </div>

            <?php } ?>

        </section>


        <section class="add-expense" id="add-expense">

            <div class="section-header">

                <div>
                    <h2>Add New Expense</h2>

                    <p>
                        Record your latest expense
                    </p>
                </div>

            </div>


            <form action="add_expense.php" method="POST">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Expense Name</label>

                        <input
                            type="text"
                            name="title"
                            placeholder="e.g. Lunch"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Amount</label>

                        <input
                            type="number"
                            name="amount"
                            step="0.01"
                            placeholder="0.00"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Category</label>

                        <select name="category" required>

                            <option value="">Select category</option>

                            <option value="Food">Food</option>

                            <option value="Transportation">
                                Transportation
                            </option>

                            <option value="Shopping">
                                Shopping
                            </option>

                            <option value="Bills">
                                Bills
                            </option>

                            <option value="Entertainment">
                                Entertainment
                            </option>

                            <option value="Others">
                                Others
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Date</label>

                        <input
                            type="date"
                            name="date"
                            required
                        >

                    </div>

                </div>


                <button type="submit" class="save-button">
                    Save Expense
                </button>

            </form>

        </section>

    </div>

</body>

</html>