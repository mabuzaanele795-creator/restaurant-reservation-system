<?php
require_once __DIR__ . '/table_availability.php';

$GLOBALS['waitlist'] = [];

// Handles a reservation or cancellation request
function handleReservationRequest($data) {
    global $tables, $waitlist;

    // Provide demo output for GET requests with no data
    if (empty($data)) {
        return [
            "message" => "Reservation service running",
            "usage" => [
                "POST /reservations" => [
                    "tableId" => "T001",
                    "customerId" => "C001",
                    "reservationType" => "reserve or cancel"
                ]
            ]
        ];
    }

    $tableId = $data["tableId"] ?? null;
    $customerId = $data["customerId"] ?? null;
    $type = strtolower($data["reservationType"] ?? "");

    if (!$tableId || !$customerId || !in_array($type, ["reserve", "cancel"])) {
        return ["error" => "Invalid request data"];
    }

    foreach ($tables as &$table) {
        if ($table["tableId"] === $tableId) {
            // Reserve table
            if ($type === "reserve") {
                if ($table["available"]) {
                    $table["available"] = false;
                    return [
                        "success" => true,
                        "message" => "Table {$tableId} successfully reserved for {$customerId}."
                    ];
                } else {
                    $waitlist[$tableId][] = $customerId;
                    return [
                        "success" => false,
                        "message" => "Table {$tableId} not available. Added {$customerId} to waitlist."
                    ];
                }
            }

            // Cancel reservation
            if ($type === "cancel") {
                $table["available"] = true;
                $fulfilled = null;

                // Auto-fulfill next from waitlist
                if (!empty($waitlist[$tableId])) {
                    $fulfilled = array_shift($waitlist[$tableId]);
                    $table["available"] = false;
                }

                return [
                    "success" => true,
                    "message" => "Reservation cancelled.",
                    "fulfilledFromWaitlist" => $fulfilled
                ];
            }
        }
    }

    return ["error" => "Table not found"];
}
