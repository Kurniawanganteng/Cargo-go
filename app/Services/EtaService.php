<?php

namespace App\Services;

use App\Enums\ExceptionSeverity;
use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Recalculate delay for a shipment based on expected vs. estimated arrival.
     * Deterministic rule: if estimated_arrival > expected_arrival, mark as delayed.
     * Severity thresholds come from config/logistics.php (configurable per group).
     */
    public function recalculateDelay(Shipment $shipment): Shipment
    {
        $expected = $shipment->expected_arrival;
        $estimated = $shipment->estimated_arrival;

        // If either date is missing, we can't calculate delay
        if (!$expected || !$estimated) {
            $shipment->update([
                'is_delayed' => false,
                'delay_hours' => null,
                'delay_severity' => null,
            ]);
            return $shipment;
        }

        $expectedCarbon = $expected instanceof Carbon ? $expected : Carbon::parse($expected);
        $estimatedCarbon = $estimated instanceof Carbon ? $estimated : Carbon::parse($estimated);

        if ($estimatedCarbon->greaterThan($expectedCarbon)) {
            $delayHours = $expectedCarbon->diffInMinutes($estimatedCarbon) / 60;
            $severity = $this->classifySeverity($delayHours);

            $shipment->update([
                'is_delayed' => true,
                'delay_hours' => round($delayHours, 2),
                'delay_severity' => $severity->value,
            ]);
        } else {
            $shipment->update([
                'is_delayed' => false,
                'delay_hours' => null,
                'delay_severity' => null,
            ]);
        }

        return $shipment->fresh();
    }

    /**
     * Classify delay severity based on configurable thresholds.
     * Thresholds from config('logistics.delay_thresholds').
     * Default: 0–6h = LOW, >6–24h = MEDIUM, >24h = HIGH.
     */
    public function classifySeverity(float $delayHours): ExceptionSeverity
    {
        $thresholds = cache()->get('logistics_delay_thresholds', config('logistics.delay_thresholds', [
            'low' => 6,
            'medium' => 24,
        ]));

        $lowThreshold = (float) ($thresholds['low'] ?? 6);
        $mediumThreshold = (float) ($thresholds['medium'] ?? 24);

        if ($delayHours <= $lowThreshold) {
            return ExceptionSeverity::LOW;
        }

        if ($delayHours <= $mediumThreshold) {
            return ExceptionSeverity::MEDIUM;
        }

        return ExceptionSeverity::HIGH;
    }

    /**
     * Calculate ETA percentage progress.
     */
    public function calculateProgress(Shipment $shipment): int
    {
        if ($shipment->isDelivered()) {
            return 100;
        }

        $departure = $shipment->actual_departure ?? $shipment->expected_departure;
        $arrival = $shipment->estimated_arrival ?? $shipment->expected_arrival;

        if (!$departure || !$arrival) {
            return 0;
        }

        $departureCarbon = $departure instanceof Carbon ? $departure : Carbon::parse($departure);
        $arrivalCarbon = $arrival instanceof Carbon ? $arrival : Carbon::parse($arrival);
        $now = Carbon::now();

        if ($now->lessThanOrEqualTo($departureCarbon)) {
            return 0;
        }

        if ($now->greaterThanOrEqualTo($arrivalCarbon)) {
            return 95; // Not 100% until actually delivered
        }

        $totalMinutes = $departureCarbon->diffInMinutes($arrivalCarbon);
        $elapsedMinutes = $departureCarbon->diffInMinutes($now);

        if ($totalMinutes === 0) {
            return 0;
        }

        return min(95, max(0, (int) round(($elapsedMinutes / $totalMinutes) * 100)));
    }
}
