<?php

$stocks = [
    [
        "name" => "AT&T",
        "ticker" => "T"
    ],
    [
        "name" => "NVIDIA",
        "ticker" => "NVDA"
    ],
    [
        "name" => "Kirkstone Metals Corp.",
        "ticker" => "KSM.V"
    ],
];

function stocklink($stock)
{
    $ticker = $stock['ticker'];
    return "https://ca.finance.yahoo.com/quote/$ticker";
}


require path_to('views/ex-01/index.view.php');
