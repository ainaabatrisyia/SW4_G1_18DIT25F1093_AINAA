<?php
/*
Full Name: Ainaa Batrisyia Bt Sobri
Student Reg. Number: 18DIT25F1093
Class: DIT4C
Track & Group: SW4_G1
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    public static function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {
        $courts = require __DIR__ . '/../../data/courts.php';

        if (!isset($courts[$courtId])) {
            throw new InvalidArgumentException('Invalid court ID: ' . $courtId);
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Booking hours must be from 1 to 4.');
        }

        if (!preg_match('/^(?:0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
            throw new InvalidArgumentException('Start time must be between 08:00 and 21:00.');
        }

        $startHour = (int) substr($startTime, 0, 2);
        $endHour = $startHour + $hours;

        if ($endHour > 22) {
            throw new InvalidArgumentException('Booking must end by 22:00.');
        }

        $court = $courts[$courtId];
        $fee = 0.0;

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            if ($hour >= 17 && $hour < 22) {
                $fee += (float) $court['peakRate'];
            } else {
                $fee += (float) $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $fee *= 0.90;
        }

        return round($fee, 2);
    }
}
