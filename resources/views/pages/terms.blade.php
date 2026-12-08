@extends('layouts.app')

@section('title', 'Terms & Conditions')
@section('meta_description', 'The terms and conditions that apply to your use of the GlobalSpaceInfotech website.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Terms &amp; Conditions</li>
                </ol>
            </nav>
            <h1>Terms &amp; Conditions</h1>
            <p class="text-muted mb-0">Last updated {{ date('F j, Y') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="prose">
                        <p>By using the GlobalSpaceInfotech website you agree to these terms. If you do not agree, please do not use the site.</p>

                        <h2 class="h5 mt-4">Website content</h2>
                        <p>We aim to keep information accurate and up to date, but it is provided for general information only. Service and product descriptions do not constitute a binding offer.</p>

                        <h2 class="h5 mt-4">Acceptable use</h2>
                        <p>You agree not to misuse this website, attempt to gain unauthorised access, submit malicious content, or interfere with the experience of other users.</p>

                        <h2 class="h5 mt-4">Accounts</h2>
                        <p>If you create an account, you are responsible for keeping your password secure and for activity under your account. Notify us if you suspect unauthorised access.</p>

                        <h2 class="h5 mt-4">Intellectual property</h2>
                        <p>The site design, text, graphics and code are owned by GlobalSpaceInfotech or used with permission, and may not be reproduced without written consent.</p>

                        <h2 class="h5 mt-4">Limitation of liability</h2>
                        <p>To the extent permitted by law, GlobalSpaceInfotech is not liable for indirect or consequential loss arising from use of this website.</p>

                        <h2 class="h5 mt-4">Contact</h2>
                        <p>Questions about these terms can be sent to <a href="mailto:hello@globalspaceinfotech.com">hello@globalspaceinfotech.com</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
