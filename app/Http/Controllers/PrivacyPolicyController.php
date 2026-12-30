<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use App\Support\PrivacyPolicy;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PrivacyPolicyController extends Controller
{
    /** GET /kebijakan-privasi (id) dan /privacy-policy (en). */
    public function __invoke(string $locale): View
    {
        return view('privacy.show', [
            'brand' => MockData::brand(),
            'locale' => $locale,
            'policy' => PrivacyPolicy::content($locale),
            'updatedAt' => Carbon::parse(PrivacyPolicy::UPDATED_AT)->locale($locale),
            'whatsappUrl' => MockData::whatsappUrl(MockData::WHATSAPP, 'Halo Kak Alif, saya ingin bertanya tentang data pribadi saya di website ASD Production.'),
            'emailUrl' => MockData::emailUrl($locale === 'en' ? 'Personal data request' : 'Permintaan data pribadi'),
        ]);
    }
}
