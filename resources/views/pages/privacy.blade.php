@extends('layouts.app')

@section('title', 'Privacy Policy')
@section('meta_description', 'How GlobalSpaceInfotech collects, uses and protects your personal information.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                </ol>
            </nav>
            <h1>Privacy Policy</h1>
            <p class="text-muted mb-0">Last updated {{ date('F j, Y') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="prose">
                        <p>GlobalSpaceInfotech respects your privacy. This policy explains what information we collect through this website and how we use it.</p>

                        <h2 class="h5 mt-4">Information we collect</h2>
                        <p>When you use our contact form, feedback form or newsletter subscription, we collect the details you choose to provide, such as your name, email address, phone number and message.</p>

                        <h2 class="h5 mt-4">How we use information</h2>
                        <p>We use this information to respond to enquiries, moderate feedback, send occasional updates you have requested, and improve the website. We do not sell your personal information.</p>

                        <h2 class="h5 mt-4">Storage and security</h2>
                        <p>Submissions are stored in our application database. Access is restricted to authorised administrators. We apply reasonable technical measures to protect the information we hold.</p>

                        <h2 class="h5 mt-4">Cookies and sessions</h2>
                        <p>We use cookies and server-side sessions to keep you signed in and to protect forms with CSRF tokens. You can clear cookies in your browser at any time.</p>

                        <h2 class="h5 mt-4">Your choices</h2>
                        <p>You may ask us to update or delete personal information you have submitted by emailing <a href="mailto:hello@globalspaceinfotech.com">hello@globalspaceinfotech.com</a>. Newsletter subscribers can ask to be removed at any time.</p>

                        <h2 class="h5 mt-4">Contact</h2>
                        <p>If you have questions about this policy, contact us at <a href="mailto:hello@globalspaceinfotech.com">hello@globalspaceinfotech.com</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
