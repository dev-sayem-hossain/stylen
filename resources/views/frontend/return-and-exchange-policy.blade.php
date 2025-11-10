@extends('layouts.commonlayout')
@section('title', 'Return & Exchange Policy')

@section('css')
<style>
    .policy-section {
        padding: 50px 0;
    }

    .policy-section h1 {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 30px;
        color: #333;
    }

    .policy-section h4 {
        font-size: 22px;
        margin-top: 30px;
        color: #444;
    }

    .policy-section ul {
        list-style-type: disc;
        margin-left: 25px;
        margin-top: 15px;
    }

    .policy-section li {
        margin-bottom: 10px;
        font-size: 16px;
        color: #555;
    }

    .policy-section p {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    .highlight {
        background-color: #fff3cd;
        padding: 10px 15px;
        border-left: 4px solid #ffc107;
        margin-top: 25px;
        font-weight: 500;
    }
</style>
@endsection

@section('content')
<div class="container policy-section">
    <h1>🔄 রিটার্ন ও এক্সচেঞ্জ নীতি</h1>

    <p>আমরা চাই আপনি আপনার কেনা পণ্য নিয়ে সম্পূর্ণ সন্তুষ্ট থাকুন। যদি কোনো কারণে আপনি সন্তুষ্ট না হন, তাহলে নিচের নীতিমালা অনুসরণ করে আপনি পণ্য রিটার্ন বা এক্সচেঞ্জ করতে পারবেন।</p>

    <h4>✅ রিটার্ন ও এক্সচেঞ্জের শর্তাবলী:</h4>
    <ul>
        <li>পণ্য গ্রহণের সময় ডেলিভারি ম্যানের সামনেই চেক করতে হবে।</li>
        <li>প্রোডাক্ট চেক না করে ডেলিভারি গ্রহণ করলে, রিটার্ন/এক্সচেঞ্জ গ্রহণযোগ্য হবে না।</li>
        <li>ডেলিভারি চার্জ অবশ্যই পরিশোধযোগ্য ও ফেরতযোগ্য নয়।</li>
        <li>ড্যামেজড প্রোডাক্ট প্রমাণ সহ জানালে এক্সচেঞ্জ করা হবে।</li>
        <li>সাইজ/রঙ সমস্যা হলে এক্সচেঞ্জ করা যাবে (৩–৭ কর্মদিবস সময় লাগবে)।</li>
        <li>রিটার্ন পণ্যের অবস্থা হতে হবে: অপরিবর্তিত, পরিচ্ছন্ন, মূল প্যাকেজিং সহ ও ট্যাগ সহ।</li>
        <li>রিটার্নের আবেদন করতে হবে ডেলিভারির ৩ দিনের মধ্যে।</li>
    </ul>

    <h4>❌ নন-রিটার্নযোগ্য পণ্য:</h4>
    <ul>
        <li>অন্তর্বাস, মোজা, সুইমওয়্যার</li>
        <li>চূড়ান্ত বিক্রয় (Final Sale) পণ্য</li>
        <li>কাস্টমাইজড বা পার্সোনালাইজড পণ্য</li>
    </ul>

    <h4>📦 কীভাবে রিটার্ন করবেন:</h4>
    <ul>
        <li>ইমেইলে <strong>support@yourwebsite.com</strong> এ অর্ডার নম্বর ও সমস্যার বিবরণ পাঠান।</li>
        <li>রিটার্ন এপ্রুভ হলে, ঠিকানা ও নির্দেশনা পাবেন।</li>
        <li>পণ্যটি ভালোভাবে প্যাক করে আমাদের ঠিকানায় পাঠাতে হবে।</li>
        <li>কুরিয়ার চার্জ গ্রাহকের নিজ দায়িত্বে বহনযোগ্য।</li>
    </ul>

    <h4>💸 রিফান্ড পদ্ধতি:</h4>
    <ul>
        <li>রিটার্নকৃত পণ্য যাচাইয়ের পর রিফান্ড প্রসেস হবে।</li>
        <li>মূল পেমেন্ট মাধ্যমেই রিফান্ড প্রদান করা হবে।</li>
        <li>রিফান্ডে ৫–১০ কার্যদিবস সময় লাগতে পারে।</li>
        <li>ডেলিভারি চার্জ রিফান্ডযোগ্য নয়।</li>
    </ul>

    <h4>📞 যোগাযোগ করুন:</h4>
    <ul>
        <li><strong>STYLEN</strong></li>
        <li>ইমেইল: support@yourwebsite.com</li>
        <li>ফোন: 01601929113</li>
    </ul>

    <div class="highlight">
        🔺 বিশেষ দ্রষ্টব্য: ডেলিভারি ম্যানের সামনে প্রোডাক্ট চেক না করলে, রিটার্ন/এক্সচেঞ্জ কোনো অবস্থাতেই গ্রহণযোগ্য হবে না।
    </div>
</div>
@endsection