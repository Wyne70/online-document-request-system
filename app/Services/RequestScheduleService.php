<?php

namespace App\Services;

/**
 * Official document-request schedule (Asia/Manila, Philippine Time):
 *   Monday to Friday, 7:30 AM – 5:00 PM.
 *
 * New SUBMISSIONS are only accepted inside the window. Tracking, history,
 * account access, and administrator processing are never restricted.
 */
class RequestScheduleService
{
    public const TIMEZONE = 'Asia/Manila';

    /** Opening time (24h) in Manila time. */
    public const OPEN_HOUR = 7;
    public const OPEN_MINUTE = 30;

    /** Closing time (24h) — submissions at exactly 17:00 are rejected. */
    public const CLOSE_HOUR = 17;
    public const CLOSE_MINUTE = 0;

    /**
     * Whether new requests may be submitted right now.
     */
    public static function isOpen(): bool
    {
        $now = \Carbon\CarbonImmutable::now(self::TIMEZONE);

        if ($now->isWeekend()) {
            return false;
        }

        $time = $now->format('Hi');

        return $time >= sprintf('%02d%02d', self::OPEN_HOUR, self::OPEN_MINUTE)
            && $time < sprintf('%02d%02d', self::CLOSE_HOUR, self::CLOSE_MINUTE);
    }

    /**
     * Human-friendly message for students who try outside office hours.
     */
    public static function closedMessage(): string
    {
        return 'Document requests are accepted Monday to Friday, 7:30 AM – 5:00 PM (Philippine Time). '
            . 'You may submit again during office hours. You can still track your existing requests anytime.';
    }

    /**
     * The next available submission window, for display.
     */
    public static function nextWindowLabel(): string
    {
        $now = \Carbon\CarbonImmutable::now(self::TIMEZONE);
        $open = $now->setTime(self::OPEN_HOUR, self::OPEN_MINUTE);

        // Same day but before opening → today's opening.
        if (! $now->isWeekend() && $now->lt($open)) {
            return 'Today at 7:30 AM';
        }

        // Find the next weekday.
        $next = $now->addDay();
        while ($next->isWeekend()) {
            $next = $next->addDay();
        }

        return $next->isSameDay($now) ? 'today' : $next->format('l') . ' at 7:30 AM';
    }

    /**
     * Display string for the official schedule.
     */
    public static function scheduleLabel(): string
    {
        return 'Monday – Friday, 7:30 AM – 5:00 PM (Philippine Time)';
    }
}
