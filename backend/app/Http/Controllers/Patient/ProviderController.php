<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\ProviderService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function __construct(
        protected ProviderService $providerService
    ) {}

    /**
     * Display a listing of the providers.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'specialization']);
        $providers = $this->providerService->getAllProviders($filters);
        $specializations = $this->providerService->getUniqueSpecializations();

        return view('patient.providers.index', compact('providers', 'specializations'));
    }

    /**
     * Display the specified provider and their available slots.
     */
    public function show(int $id): View
    {
        $data = $this->providerService->getProviderWithAvailableSlots($id);

        return view('patient.providers.show', [
            'provider' => $data['provider'],
            'groupedSlots' => $data['slots'],
        ]);
    }
}
