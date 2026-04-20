<?php
/**
 * Real-time Helper Functions
 * Provides consistent date/time values in Asia/Manila timezone
 */

/**
 * Get current date in Asia/Manila timezone
 * @return string Current date in 'Y-m-d' format
 */
function getCurrentDate(): string {
    date_default_timezone_set('Asia/Manila');
    return date('Y-m-d');
}

/**
 * Get current time in Asia/Manila timezone
 * @return string Current time in 'H:i:s' format
 */
function getCurrentTime(): string {
    date_default_timezone_set('Asia/Manila');
    return date('H:i:s');
}

/**
 * Get current datetime in Asia/Manila timezone
 * @return string Current datetime in 'Y-m-d H:i:s' format
 */
function getCurrentDateTime(): string {
    date_default_timezone_set('Asia/Manila');
    return date('Y-m-d H:i:s');
}
?>
