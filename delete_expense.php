<?php

$expensesFile = "expenses.json";

$expenses = json_decode(

    file_get_contents($expensesFile),

    true

);


$id = $_GET["id"];


$expenses = array_filter(

    $expenses,

    function ($expense) use ($id) {

        return $expense["id"] != $id;

    }

);


file_put_contents(

    $expensesFile,

    json_encode(

        array_values($expenses),

        JSON_PRETTY_PRINT

    )

);


header("Location: index.php");

exit();

?>