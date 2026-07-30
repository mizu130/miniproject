<?php

$expensesFile = "expenses.json";

$expenses = json_decode(
    file_get_contents($expensesFile),
    true
);

$title = $_POST["title"];

$amount = floatval($_POST["amount"]);

$category = $_POST["category"];

$date = $_POST["date"];


$icons = [

    "Food" => "🍔",

    "Transportation" => "🚗",

    "Shopping" => "🛍️",

    "Bills" => "💳",

    "Entertainment" => "🎮",

    "Others" => "📌"

];


$newExpense = [

    "id" => time(),

    "title" => $title,

    "amount" => $amount,

    "category" => $category,

    "date" => $date,

    "icon" => $icons[$category]

];


$expenses[] = $newExpense;


file_put_contents(

    $expensesFile,

    json_encode($expenses, JSON_PRETTY_PRINT)

);


header("Location: index.php");

exit();

?>