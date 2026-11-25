<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\AuditService;
use App\Services\EtaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditService $auditService,
    ) {}

    /**
     * Display logistics configuration & delay threshold parameters.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Shipment::class);

        $defaultThresholds = config('logistics.delay_thresholds', ['low' => 6, 'medium' => 24]);
        $currentThresholds = cache()->get('logistics_delay_thresholds', $defaultThresholds);
        $transitions = config('logistics.status_transitions', []);
        $weatherConfig = config('logistics.weather_api', []);
        $geocodingConfig = config('logistics.geocoding_api', []);
        $scenarioPresets = config('logistics.scenario_presets', []);
        $activePreset = cache()->get('active_scenario_preset', 'default');

        return view('settings.index', compact(
            'currentThresholds',
            'defaultThresholds',
            'transitions',
            'weatherConfig',
            'geocodingConfig',
            'scenarioPresets',
            'activePreset'
        ));
    }

    /**
     * Apply an academic group scenario preset (Slide 23).
     */
    public function applyPreset(Request $request): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        $presetKey = $request->input('preset');
        $presets = config('logistics.scenario_presets', []);

        if (!isset($presets[$presetKey])) {
            return back()->with('error', 'Unknown group scenario preset.');
        }

        $preset = $presets[$presetKey];
        $oldThresholds = cache()->get('logistics_delay_thresholds', config('logistics.delay_thresholds'));

        cache()->forever('logistics_delay_thresholds', [
            'low' => (float) $preset['low'],
            'medium' => (float) $preset['medium'],
        ]);
        cache()->forever('active_scenario_preset', $presetKey);

        // Re-evaluate delayed shipments
        $delayedShipments = Shipment::where('is_delayed', true)->get();
        foreach ($delayedShipments as $shipment) {
            $this->etaService->recalculateDelay($shipment);
        }

        $this->auditService->log(
            'updated',
            auth()->user(),
            ['preset' => $oldThresholds],
            ['preset' => $presetKey, 'values' => $preset],
            auth()->id()
        );

        return redirect()
            ->route('settings.index')
            ->with('success', "Applied academic scenario preset: '{$preset['name']}'. Thresholds updated (Low: {$preset['low']}h, Medium: {$preset['medium']}h).");
    }

    /**
     * Update delay thresholds dynamically and recalculate open shipments.
     */
    public function update(Request $request): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        $validated = $request->validate([
            'low' => ['required', 'numeric', 'min:1', 'max:168'],
            'medium' => ['required', 'numeric', 'gt:low', 'max:720'],
        ]);

        $oldThresholds = cache()->get('logistics_delay_thresholds', config('logistics.delay_thresholds'));

        cache()->forever('logistics_delay_thresholds', [
            'low' => (float) $validated['low'],
            'medium' => (float) $validated['medium'],
        ]);

        // Re-evaluate delay severity for all currently delayed shipments
        $delayedShipments = Shipment::where('is_delayed', true)->get();
        foreach ($delayedShipments as $shipment) {
            $this->etaService->recalculateDelay($shipment);
        }

        // Audit log the configuration change
        $this->auditService->log(
            'updated',
            auth()->user(),
            ['thresholds' => $oldThresholds],
            ['thresholds' => $validated],
            auth()->id()
        );

        return redirect()
            ->route('settings.index')
            ->with('success', 'Delay thresholds updated successfully. All active shipments re-classified.');
    }

    /**
     * Reset thresholds back to config defaults.
     */
    public function reset(): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        cache()->forget('logistics_delay_thresholds');

        // Re-evaluate delayed shipments
        $delayedShipments = Shipment::where('is_delayed', true)->get();
        foreach ($delayedShipments as $shipment) {
            $this->etaService->recalculateDelay($shipment);
        }

        return redirect()
            ->route('settings.index')
            ->with('success', 'Delay thresholds reset to default configuration.');
    }
}
