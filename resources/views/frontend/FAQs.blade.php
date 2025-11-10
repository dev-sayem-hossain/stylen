@extends('layouts.commonlayout')
@section('title', 'FAQs')

@section('css')
<style>
    .faq-heading {
        font-weight: 700;
        font-size: 28px;
        text-align: center;
        margin-bottom: 30px;
    }

    .accordion-button {
        font-weight: 600;
    }

    .accordion-body {
        color: #444;
        line-height: 1.7;
    }
</style>
@endsection

@section('content')
<div class="container py-5" id="faq_section">
    <h2 class="faq-heading">Frequently Asked Questions</h2>
    <div class="accordion" id="faqAccordion">
        <!-- FAQ 1 -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    What is your return policy?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    We offer a 3-day return/exchange policy from the day of delivery. Products must be unused and returned in original packaging with tags intact.
                </div>
            </div>
        </div>

        <!-- FAQ 2 -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Do you offer Cash on Delivery (COD)?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Yes, we offer COD in selected locations. You can choose this option during checkout.
                </div>
            </div>
        </div>

        <!-- FAQ 3 -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    How long does shipping take?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Typically, orders are delivered within 2–5 working days depending on your location.
                </div>
            </div>
        </div>

        <!-- FAQ 4 -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    Can I change or cancel my order?
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    You can change or cancel your order within 6 hours of placing it. Please contact our support team quickly.
                </div>
            </div>
        </div>

        <!-- FAQ 5 -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    How can I contact customer support?
                </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    You can contact us via email at <strong>support@stylen.com.bd</strong> or call us at 01601929113.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection