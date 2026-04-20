<?php
// App/Models/ShiftSettingModel.php

class ShiftSettingModel extends BaseModel {
    
    // Get shift settings for a specific date
    public function getByDate(string $date): array|false {
        return $this->fetchOne(
            "SELECT * FROM shift_settings WHERE date = ?",
            [$date]
        );
    }
    
    // Get shift settings by week day (for recurring weekly)
    public function getByWeekDay(int $weekDay): array|false {
        return $this->fetchOne(
            "SELECT * FROM shift_settings WHERE recurring = 'weekly' AND week_day = ?",
            [$weekDay]
        );
    }

    // Get all recurring shift settings for a specific week day
    public function getAllByWeekDay(int $weekDay): array {
        return $this->fetchAll(
            "SELECT * FROM shift_settings WHERE recurring = 'weekly' AND week_day = ? ORDER BY created_at DESC",
            [$weekDay]
        );
    }

    // Get all recurring shift settings (all week days)
    public function getRecurringShifts(): array {
        return $this->fetchAll(
            "SELECT * FROM shift_settings WHERE recurring = 'weekly' ORDER BY week_day, created_at DESC"
        );
    }

    // Delete all recurring shifts with matching times
    public function deleteRecurringByTimes(string $timeInStart, string $timeInDeadline, string $timeOutStart): bool {
        return $this->execute(
            "DELETE FROM shift_settings WHERE recurring = 'weekly' AND time_in_start = ? AND time_in_deadline = ? AND time_out_start = ?",
            [$timeInStart, $timeInDeadline, $timeOutStart]
        );
    }
    
    // Create or update shift settings for a date
    public function setShiftTimes(string $date, string $timeInStart, string $timeInDeadline, string $timeOutStart, int $createdBy, string $recurring = 'none', int $weekDay = null): bool {
        // Check if shift settings already exist for this date
        $existing = $this->getByDate($date);
        // If existing, update; otherwise, create new
        if ($existing) {
            return $this->execute(
                "UPDATE shift_settings SET time_in_start = ?, time_in_deadline = ?, time_out_start = ?, recurring = ?, week_day = ? WHERE date = ?",
                [$timeInStart, $timeInDeadline, $timeOutStart, $recurring, $weekDay, $date]
            );
        } 
        // For recurring shifts, date should be NULL; for one-time shifts, use the provided date
        else {
            if ($recurring === 'weekly') {
                // Recurring shifts: store without date (use NULL)
                return $this->execute(
                    "INSERT INTO shift_settings (time_in_start, time_in_deadline, time_out_start, created_by, recurring, week_day) 
                     VALUES (?, ?, ?, ?, ?, ?)",
                    [$timeInStart, $timeInDeadline, $timeOutStart, $createdBy, $recurring, $weekDay]
                );
            } else {
                // One-time shifts: store with specific date
                return $this->execute(
                    "INSERT INTO shift_settings (date, time_in_start, time_in_deadline, time_out_start, created_by, recurring, week_day) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)",
                    [$date, $timeInStart, $timeInDeadline, $timeOutStart, $createdBy, $recurring, $weekDay]
                );
            }
        }
    }
    
    // Set recurring weekly shift times for multiple days
    public function setRecurringWeeklyShifts(array $weekDays, string $timeInStart, string $timeInDeadline, string $timeOutStart, int $createdBy): bool {
    // For each selected week day, create or update the recurring shift settings    
    foreach ($weekDays as $weekDay) {
            $this->execute(
                "INSERT INTO shift_settings (date, time_in_start, time_in_deadline, time_out_start, created_by, recurring, week_day) 
                 VALUES (?, ?, ?, ?, ?, 'weekly', ?)
                 ON DUPLICATE KEY UPDATE time_in_start = VALUES(time_in_start), time_in_deadline = VALUES(time_in_deadline), time_out_start = VALUES(time_out_start), recurring = 'weekly', week_day = VALUES(week_day)",
                [date('Y-m-d'), $timeInStart, $timeInDeadline, $timeOutStart, $createdBy, $weekDay]
            );
        }
        return true;
    }
    
    // Get all shift settings
    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM shift_settings ORDER BY date DESC");
    }
    
    // Delete shift settings for a date
    public function deleteByDate(string $date): bool {
        return $this->execute("DELETE FROM shift_settings WHERE date = ?", [$date]);
    }

    // Delete recurring shift settings for a week day
    public function deleteRecurringByWeekDay(int $weekDay): bool {
        return $this->execute("DELETE FROM shift_settings WHERE recurring = 'weekly' AND week_day = ?", [$weekDay]);
    }
}
