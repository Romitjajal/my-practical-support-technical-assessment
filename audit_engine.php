<?php

$raw_transactions = [
    [
        "ID" => "TX-101",
        "Platform" => "Selling Quicker",
        "Category" => "R&D Dev",
        "Description" => "Core Database Schema Architecture Hours",
        "Amount" => 12500,
        "GST_Status" => "Exempt"
    ],
    [
        "ID" => "TX-102",
        "Platform" => "My Practical Support",
        "Category" => "Insurance",
        "Description" => "Commercial Premium Underwriting Collection",
        "Amount" => 495,
        "GST_Status" => "Included"
    ],
    [
        "ID" => "TX-103",
        "Platform" => "Selling Quicker",
        "Category" => "R&D Dev",
        "Description" => "Marketing Consultant Adwords Campaign",
        "Amount" => 5500,
        "GST_Status" => "Included"
    ],
    [
        "ID" => "TX-104",
        "Platform" => "My Practical Support",
        "Category" => "Insurance",
        "Description" => "Automated Policy Issuance Invoicing",
        "Amount" => 0,
        "GST_Status" => "Included"
    ]
];

$total_rnd = 0;
$total_operational = 0;

function calculateNetAmount($amount, $gstStatus)
{
    return $gstStatus === "Included" ? round($amount / 1.1, 2) : $amount;
}

echo "<h2>Transaction Audit Report</h2>";

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>
        <th>ID</th>
        <th>Platform</th>
        <th>Category</th>
        <th>Description</th>
        <th>Original Amount</th>
        <th>Net Amount</th>
        <th>GST Status</th>
        <th>Status</th>
      </tr>";

foreach ($raw_transactions as $transaction) {
    $netAmount = calculateNetAmount($transaction["Amount"], $transaction["GST_Status"]);
    $status = "VALID";
    $rowStyle = "";

    if (
        $transaction["Category"] === "R&D Dev" &&
        (
            stripos($transaction["Description"], "Marketing") !== false ||
            stripos($transaction["Description"], "Adwords") !== false
        )
    ) {
        $status = "[COMPLIANCE INCONSISTENCY: Non-Eligible R&D Activity]";
        $total_operational += $netAmount;
        $rowStyle = "style='color: orange; font-weight: bold;'";
    } elseif (
        $transaction["Category"] === "Insurance" &&
        $transaction["Amount"] == 0
    ) {
        $status = "[CRITICAL EXCEPTION: Active Policy Billing Omission]";
        $rowStyle = "style='color: red; font-weight: bold;'";
    } else {
        if ($transaction["Category"] === "R&D Dev") {
            $total_rnd += $netAmount;
        } else {
            $total_operational += $netAmount;
        }
    }

    echo "<tr $rowStyle>";
    echo "<td>" . $transaction["ID"] . "</td>";
    echo "<td>" . $transaction["Platform"] . "</td>";
    echo "<td>" . $transaction["Category"] . "</td>";
    echo "<td>" . $transaction["Description"] . "</td>";
    echo "<td>$" . number_format($transaction["Amount"], 2) . "</td>";
    echo "<td>$" . number_format($netAmount, 2) . "</td>";
    echo "<td>" . $transaction["GST_Status"] . "</td>";
    echo "<td>" . $status . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Audit Totals</h3>";
echo "<p><strong>Total Eligible R&D:</strong> $" . number_format($total_rnd, 2) . "</p>";
echo "<p><strong>Total Operational:</strong> $" . number_format($total_operational, 2) . "</p>";

?>