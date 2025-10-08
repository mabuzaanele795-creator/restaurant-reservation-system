<?php
// Simulated database of tables
$GLOBALS['tables'] = [
    ["tableId" => "T001", "capacity" => 4, "location" => "Window", "available" => true],
    ["tableId" => "T002", "capacity" => 2, "location" => "Patio",  "available" => true],
    ["tableId" => "T003", "capacity" => 6, "location" => "Center", "available" => true],
];

// Return details of a single table
function getTableAvailability($tableId) {
    global $tables;
    foreach ($tables as $table) {
        if ($table["tableId"] === $tableId) {
            return $table;
        }
    }
    return ["error" => "Table not found"];
}

// Update a table's availability (true/false)
function updateTableAvailability($tableId, $available) {
    global $tables;
    foreach ($tables as &$table) {
        if ($table["tableId"] === $tableId) {
            $table["available"] = (bool)$available;
            return ["success" => true, "table" => $table];
        }
    }
    return ["error" => "Table not found"];
}
