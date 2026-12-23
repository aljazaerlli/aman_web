@extends('frontend.home.main_site')
@section('title', 'Frequently asked questions')

@section('cssfile')
    <link rel="stylesheet" href="{{ asset('css/pages/faqs.css') }}">
@endsection

@section('content')
<div class="am-container faq">

    <header class="faq-side">
        <h1>Frequently asked questions</h1>
        <p class="lead">Short answers about therapy and how Aman works.</p>
    </header>

    {{-- Native accordion: works with keyboard and screen readers, no script needed --}}
    <div class="faq-list">
        <details class="faq-item" open>
            <summary>Why Aman?</summary>
            <div class="faq-answer">
                <p>At Aman, we are more than a platform. We are a team that cares deeply about mental health. Our mission is to bring compassionate, affordable mental health care to Arabic speakers everywhere.</p>
                <p>Everyone's journey is unique, and we are here to connect you with caring, bilingual therapists in a secure and confidential space.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>What can I expect from therapy?</summary>
            <div class="faq-answer">
                <p>Counseling or therapy is a professional relationship between you and a certified therapist. In life, it can be difficult to see beyond our own limitations.</p>
                <p>Counseling gives you an outside perspective and helps you find solutions to improve your daily life, in an unbiased, non-judgmental and professional way.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>Do I need therapy or counseling?</summary>
            <div class="faq-answer">
                <p>Anyone can benefit from therapy or counseling. Think of it as a tool kit for life.</p>
                <p>Whether you struggle with relationships, with moods like anxiety, or with difficult situations when life gets stressful, therapy can help you understand what you are feeling, why you are feeling it, and how to move through it.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>How will I talk with my clinician?</summary>
            <div class="faq-answer">
                <p>Every session is a secure and confidential video call with your clinician. You can join from your phone, tablet or computer, from the comfort of your home.</p>
            </div>
        </details>

        <details class="faq-item">
            <summary>What if I am unhappy with my clinician?</summary>
            <div class="faq-answer">
                <p>Our clinicians have different specialties and approaches. If you feel your first choice is not a good fit, simply book a session with another clinician until you find the person best suited to your needs.</p>
                <p><a href="{{ url('Therapists') }}">Browse all therapists</a></p>
            </div>
        </details>
    </div>

    <aside class="faq-help">
            <i class="ph ph-chat-circle-text" aria-hidden="true"></i>
            <div>
                <h2>Still have a question?</h2>
                <p>Send us a message and our team will reply by email.</p>
                <a class="btn btn-outline" href="{{ url('aboutus') }}#contact">Contact us</a>
            </div>
        </aside>

</div>
@endsection
