  # Shift Times Display & Deletion Issues - Root Causes & Fixes

## Issues Found

### 1. **Shift Time Boxes Showing Empty After Deletion**
**Root Cause:** The `shift_settings` table was storing recurring weekly shifts with a `date` value (the date when they were set), instead of leaving the `date` column as NULL. This caused logic errors when checking for shift settings.

**Problem Flow:**
- User set recurring Mon-Fri shifts on 2024-01-08
- Records stored with: `date='2024-01-08'`, `recurring='weekly'`, `week_day=1-5`
- On 2024-01-15 (next Monday), `getByDate()` returned false, but `getByWeekDay(1)` still returned the old record
- The display showed the WRONG date (2024-01-08 instead of 2024-01-15)
- When user deleted, sometimes nothing happened because the deletion logic didn't handle recurring shifts properly

### 2. **Date Reverting to 1970**
**Root Cause:** When shift settings had NULL or invalid dates, PHP's `strtotime()` would fail or return epoch time.

```php
$shiftSettings['date'] = NULL;
date('F j, Y', strtotime(NULL))  // Returns 1970-01-01
```

### 3. **Deletion Not Working for Recurring Shifts**
**Root Cause:** The delete operation only called `deleteByDate()` which looks for records WHERE `date = ?`. Since recurring shifts now have NULL dates, the deletion never found them.

---

## Fixes Applied

### Fix 1: ShiftSettingModel.setShiftTimes() - Proper Date Handling
**File:** `MVC_PHP/App/Models/ShiftSettingModel.php`

**Change:** Updated to NOT store date for recurring shifts
```php
if ($recurring === 'weekly') {
    // Recurring shifts: store WITHOUT date (use NULL)
    return $this->execute(
        "INSERT INTO shift_settings (time_in_start, time_in_deadline, time_out_start, created_by, recurring, week_day) 
         VALUES (?, ?, ?, ?, ?, ?)",
        [$timeInStart, $timeInDeadline, $timeOutStart, $createdBy, $recurring, $weekDay]
    );
} else {
    // One-time shifts: store WITH specific date
    return $this->execute(
        "INSERT INTO shift_settings (date, time_in_start, time_in_deadline, time_out_start, created_by, recurring, week_day) 
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        [$date, $timeInStart, $timeInDeadline, $timeOutStart, $createdBy, $recurring, $weekDay]
    );
}
```

### Fix 2: daily-log.php - Handle NULL Dates Gracefully
**File:** `MVC_PHP/App/Views/attendance/daily-log.php`

**Before:**
```php
<?= date('F j, Y', strtotime($shiftSettings['date'])) ?>
```

**After:**
```php
<?= date('F j, Y', strtotime($shiftSettings['date'] ?? date('Y-m-d'))) ?>
```

This ensures NULL dates are replaced with today's date for display.

### Fix 3: EmployeeAttendanceController.deleteShiftTimes() - Delete Both Types
**File:** `MVC_PHP/App/Controllers/EmployeeAttendanceController.php`

**Before:**
```php
$this->shiftSettingModel->deleteByDate($date);
```

**After:**
```php
$date = $_POST['date'] ?? date('Y-m-d');
$weekDay = date('w', strtotime($date));

// Delete one-time shift settings for this specific date
$this->shiftSettingModel->deleteByDate($date);

// Also delete recurring shifts for this day of week
$this->shiftSettingModel->deleteRecurringByWeekDay($weekDay);
```

### Fix 4: New Method - ShiftSettingModel.deleteRecurringByWeekDay()
**File:** `MVC_PHP/App/Models/ShiftSettingModel.php`

**Added:**
```php
public function deleteRecurringByWeekDay(int $weekDay): bool {
    return $this->execute("DELETE FROM shift_settings WHERE recurring = 'weekly' AND week_day = ?", [$weekDay]);
}
```

---

## Database Cleanup (Important!)

If you have existing shift_settings records with incorrect dates (from before these fixes), run the cleanup script:

**File:** `cleanup_shift_settings.sql`

This script will:
1. Set date=NULL for all recurring shifts
2. Delete any corrupted records with impossible dates
3. Verify the corrected data

**Run this manually in phpmyadmin or MySQL:**
```bash
mysql -u username -p attendance_db < cleanup_shift_settings.sql
```

---

## Updated Flow

### Setting Shift Times

**One-Time (Specific Date Only):**
- date='2024-03-25', recurring='none', week_day=NULL
- Only applies to that one date

**Recurring Weekly:**
- date=NULL, recurring='weekly', week_day=0-6
- Automatically applies to all occurrences of that day

### Viewing Shift Times

1. Check for one-time shift: `getByDate(today)` → If found, display
2. If not found, check for recurring: `getByWeekDay(today's day)` → If found, display with today's date
3. If neither found, show "No shift times set"

### Deleting Shift Times

Deletes:
- Any one-time shift for the specific date
- Any recurring shift for that day of the week

Result: All shifts for that date/day are completely removed

---

## Testing

After applying these fixes:

1. **Set recurring shifts** for Mon-Fri → Should display your times every day
2. **Delete on a Monday** → Should remove shift times for ALL Mondays
3. **Set a one-time shift** for Tuesday → Overrides any recurring Monday shift for that day only
4. **Delete the one-time shift** → Tuesday goes back to recurring schedule (if set)

---

## Additional Notes

- The `realtime_helper.php` functions (`getCurrentTime()`, `getCurrentDate()`) provide consistent time/date values without -4 hour offset
- All views now properly validate that all three shift times are set before displaying them
- Date field in forms is read-only and always defaults to today
- Recurring shifts apply to all occurrences; one-time shifts override for specific dates

---

## Files Modified

1. ✅ `MVC_PHP/App/Models/ShiftSettingModel.php` - Fixed setShiftTimes(), added deleteRecurringByWeekDay()
2. ✅ `MVC_PHP/App/Controllers/EmployeeAttendanceController.php` - Updated deleteShiftTimes()
3. ✅ `MVC_PHP/App/Views/attendance/daily-log.php` - Handle NULL dates in display
4. 📄 `cleanup_shift_settings.sql` - Database cleanup script (run manually if needed)
5. 📄 `debug_shift_settings.php` - Diagnostic script (for troubleshooting)

---

## Troubleshooting

**Issue: Shift times still showing wrong date or 1970**
- Solution: Run the cleanup script (`cleanup_shift_settings.sql`) to fix corrupted records

**Issue: Delete button not working**
- Clear your browser cache (Ctrl+F5)
- Ensure the form's hidden date input has today's date value

**Issue: Recurring shifts not showing on different days**
- Check the database for records with date=NULL and recurring='weekly'
- Verify the week_day value matches the day you're viewing

