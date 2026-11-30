<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePartnerInquiryRequest;
use App\Support\NusantaraContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function create(Request $request): View
    {
        $allowedTypes = ['overseas-importer', 'private-label', 'distributor', 'horeca'];
        $queryType = (string) $request->query('type', 'overseas-importer');
        $selectedType = in_array($queryType, $allowedTypes, true) ? $queryType : 'overseas-importer';

        $selectedUnit = (string) $request->query('product', $request->query('unit', 'General Group Inquiry'));

        return view('pages.partner', [
            'businessLines' => NusantaraContent::businessLines(),
            'products' => NusantaraContent::products(),
            'selectedType' => old('partner_type', $selectedType),
            'selectedUnit' => old('unit', $selectedUnit),
            'receipt' => session('inquiry_receipt'),
        ]);
    }

    public function store(StorePartnerInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $referenceId = 'NF-'.random_int(100000, 999999);

        $receipt = [
            'ref_id' => $referenceId,
            'partner_type' => $validated['partner_type'],
            'name' => $validated['name'],
            'company' => $validated['company'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'unit' => $validated['unit'],
            'volume' => $validated['volume'],
            'notes' => $validated['notes'] ?? '-',
        ];

        return redirect()
            ->route('partner')
            ->with('inquiry_receipt', $receipt)
            ->with('toast', __('site.partner.toast', ['ref' => $referenceId]));
    }
}
