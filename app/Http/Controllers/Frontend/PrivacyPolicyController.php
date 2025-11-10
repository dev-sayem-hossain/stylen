<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    function privacyPolicy()
    {
        return view('frontend.privacy-policy');
    }
    function returnAndExchangePolicy()
    {
        return view('frontend.return-and-exchange-policy');
    }
    function shippingInformation()
    {
        return view('frontend.shipping-information');
    }
    function faqs()
    {
        return view('frontend.FAQs');
    }
    function about()
    {
        return view('frontend.about');
    }

    function termsAndConditions()
    {
        return view('frontend.terms-and-conditions');
    }
}
