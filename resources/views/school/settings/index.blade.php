@extends('layouts.school')

@section('title', 'System Settings')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Settings Navigation -->
    <div class="col-lg-3">
        <div class="card-modern p-3">
            <h6 class="fw-bold text-muted mb-3 ps-2" style="font-size: 13px;">SETTINGS MENU</h6>
            <div class="nav flex-column nav-pills" id="settings-tabs" role="tablist" aria-orientation="vertical">
                <a href="#global" class="nav-link {{ $tab === 'global' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="global-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'global' ? 'true' : 'false' }}" style="{{ $tab === 'global' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'global'; updateActiveStyle(this);">
                    <i class="bi bi-globe me-3 fs-5"></i> Global Settings
                </a>
                <a href="#sms" class="nav-link {{ $tab === 'sms' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="sms-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'sms' ? 'true' : 'false' }}" style="{{ $tab === 'sms' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'sms'; updateActiveStyle(this);">
                    <i class="bi bi-chat-text me-3 fs-5"></i> SMS Settings
                </a>
                <a href="#whatsapp" class="nav-link {{ $tab === 'whatsapp' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="whatsapp-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'whatsapp' ? 'true' : 'false' }}" style="{{ $tab === 'whatsapp' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'whatsapp'; updateActiveStyle(this);">
                    <i class="bi bi-whatsapp me-3 fs-5"></i> WhatsApp Settings
                </a>
                <a href="#email" class="nav-link {{ $tab === 'email' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="email-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'email' ? 'true' : 'false' }}" style="{{ $tab === 'email' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'email'; updateActiveStyle(this);">
                    <i class="bi bi-envelope me-3 fs-5"></i> Email Settings
                </a>
                <a href="#payment" class="nav-link {{ $tab === 'payment' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="payment-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'payment' ? 'true' : 'false' }}" style="{{ $tab === 'payment' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'payment'; updateActiveStyle(this);">
                    <i class="bi bi-credit-card me-3 fs-5"></i> Payment Gateway
                </a>
                <a href="#api" class="nav-link {{ $tab === 'api' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="api-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'api' ? 'true' : 'false' }}" style="{{ $tab === 'api' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'api'; updateActiveStyle(this);">
                    <i class="bi bi-code-slash me-3 fs-5"></i> API Settings
                </a>
                <a href="#bunny" class="nav-link {{ $tab === 'bunny' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="bunny-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'bunny' ? 'true' : 'false' }}" style="{{ $tab === 'bunny' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'bunny'; updateActiveStyle(this);">
                    <i class="bi bi-play-btn me-3 fs-5"></i> Bunny Config
                </a>
                <a href="#zoom" class="nav-link {{ $tab === 'zoom' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="zoom-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'zoom' ? 'true' : 'false' }}" style="{{ $tab === 'zoom' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'zoom'; updateActiveStyle(this);">
                    <i class="bi bi-camera-video me-3 fs-5"></i> Zoom Config
                </a>
                <a href="#youtube" class="nav-link {{ $tab === 'youtube' ? 'active' : 'text-dark' }} d-flex align-items-center mb-2 px-3 py-2.5 rounded-0" id="youtube-tab" data-bs-toggle="pill" role="tab" aria-selected="{{ $tab === 'youtube' ? 'true' : 'false' }}" style="{{ $tab === 'youtube' ? 'background-color: var(--sidebar-bg); color: white !important;' : 'font-weight: 500;' }}" onclick="document.getElementById('active_tab').value = 'youtube'; updateActiveStyle(this);">
                    <i class="bi bi-youtube me-3 fs-5"></i> YouTube Config
                </a>
            </div>
        </div>
    </div>

    <!-- Settings Content Form -->
    <div class="col-lg-9">
        <div class="card-modern p-0 overflow-hidden">
            <div class="card-header-modern">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-sliders me-2"></i> System Configuration
                </h5>
            </div>

            <div id="alert-container" class="px-4 pt-4 pb-0"></div>

            <form id="settingsForm" action="{{ route('school.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-4 pt-2">
                @csrf
                <input type="hidden" name="active_tab" id="active_tab" value="{{ $tab }}">

                <div class="tab-content" id="settings-tabContent">
                    
                    <!-- Global Settings -->
                    <div class="tab-pane fade {{ $tab === 'global' ? 'show active' : '' }}" id="global" role="tabpanel" aria-labelledby="global-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Global & Branding Settings</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">SCHOOL NAME</label>
                                <input type="text" name="school_name" class="form-control form-control-modern" value="{{ $school->school_name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">THEME COLOR</label>
                                <div class="d-flex align-items-center">
                                    <input type="color" name="theme_color" class="form-control form-control-color border-0 p-0 me-3" style="width: 45px; height: 45px; cursor: pointer;" value="{{ $school->theme_color ?? '#24384D' }}" required>
                                    <input type="text" class="form-control form-control-modern w-50" value="{{ $school->theme_color ?? '#24384D' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">CUSTOM DOMAIN (Optional)</label>
                                <input type="text" name="custom_domain" class="form-control form-control-modern" placeholder="e.g. erp.myschool.com" value="{{ $school->custom_domain }}">
                                <small class="text-muted d-block mt-1">If provided, you can access your portal via this domain.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">RECEIPT PREFIX</label>
                                <input type="text" name="receipt_prefix" class="form-control form-control-modern" value="{{ $settingsData['receipt_prefix'] ?? 'REC-' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">ADMISSION PREFIX</label>
                                <input type="text" name="admission_prefix" class="form-control form-control-modern" value="{{ $settingsData['admission_prefix'] ?? 'ADM' }}" placeholder="e.g. ADM">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">ADMISSION START NUMBER</label>
                                <input type="number" name="admission_start_number" class="form-control form-control-modern" value="{{ $settingsData['admission_start_number'] ?? '1001' }}" placeholder="e.g. 1001">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">CONTACT MOBILE</label>
                                <input type="text" name="mobile" class="form-control form-control-modern" value="{{ $school->mobile }}" placeholder="e.g. +1 234 567 8900">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">CONTACT EMAIL</label>
                                <input type="email" name="email" class="form-control form-control-modern" value="{{ $school->email }}" placeholder="e.g. contact@school.com">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">SCHOOL ADDRESS</label>
                                <textarea name="school_address" class="form-control form-control-modern" rows="3">{{ $settingsData['school_address'] ?? '' }}</textarea>
                            </div>
                            
                            <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2 w-100">Official Signatures & Assets</h6>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">SCHOOL LOGO</label>
                                <input type="file" name="logo" class="form-control form-control-modern" accept="image/*">
                                @if(!empty($school->logo))
                                <div class="mt-2 p-2 border bg-light d-inline-block"><img src="{{ asset($school->logo) }}" height="50" alt="Logo"></div>
                                @endif
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">FAVICON ICON</label>
                                <input type="file" name="favicon" class="form-control form-control-modern" accept="image/x-icon,image/png,image/jpeg,image/svg+xml">
                                @if(!empty($settingsData['favicon']))
                                <div class="mt-2 p-2 border bg-light d-inline-block"><img src="{{ asset($settingsData['favicon']) }}" height="32" alt="Favicon"></div>
                                @endif
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">STAMP PAD (PNG)</label>
                                <input type="file" name="stamp_pad" class="form-control form-control-modern" accept="image/png">
                                @if(!empty($settingsData['stamp_pad']))
                                <div class="mt-2 p-2 border bg-light d-inline-block"><img src="{{ asset($settingsData['stamp_pad']) }}" height="50" alt="Stamp Pad"></div>
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">PRINCIPAL SIGNATURE</label>
                                <input type="file" name="principal_signature" class="form-control form-control-modern" accept="image/*">
                                @if(!empty($settingsData['principal_signature']))
                                <div class="mt-2 p-2 border bg-light d-inline-block"><img src="{{ asset($settingsData['principal_signature']) }}" height="40" alt="Principal Sign"></div>
                                @endif
                                <small class="text-muted d-block mt-1">Leave empty if you wish to upload per HR/User profile instead.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">CHAIRMAN SIGNATURE</label>
                                <input type="file" name="chairman_signature" class="form-control form-control-modern" accept="image/*">
                                @if(!empty($settingsData['chairman_signature']))
                                <div class="mt-2 p-2 border bg-light d-inline-block"><img src="{{ asset($settingsData['chairman_signature']) }}" height="40" alt="Chairman Sign"></div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- SMS Settings -->
                    <div class="tab-pane fade {{ $tab === 'sms' ? 'show active' : '' }}" id="sms" role="tabpanel" aria-labelledby="sms-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">SMS Gateway Configuration</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">SMS GATEWAY PROVIDER</label>
                                <select name="sms_provider" class="form-select form-control-modern">
                                    <option value="msg91" {{ ($settingsData['sms_provider'] ?? '') == 'msg91' ? 'selected' : '' }}>MSG91</option>
                                    <option value="twilio" {{ ($settingsData['sms_provider'] ?? '') == 'twilio' ? 'selected' : '' }}>Twilio</option>
                                    <option value="textlocal" {{ ($settingsData['sms_provider'] ?? '') == 'textlocal' ? 'selected' : '' }}>TextLocal</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">SENDER ID</label>
                                <input type="text" name="sms_sender_id" class="form-control form-control-modern" value="{{ $settingsData['sms_sender_id'] ?? '' }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">API KEY / AUTH TOKEN</label>
                                <input type="password" name="sms_api_key" class="form-control form-control-modern" value="{{ $settingsData['sms_api_key'] ?? '' }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="sms_enabled" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="smsEnableSwitch" name="sms_enabled" value="1" {{ ($settingsData['sms_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium text-dark" for="smsEnableSwitch">Enable Automated SMS Notifications</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp Settings -->
                    <div class="tab-pane fade {{ $tab === 'whatsapp' ? 'show active' : '' }}" id="whatsapp" role="tabpanel" aria-labelledby="whatsapp-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">WhatsApp API Configuration</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">WHATSAPP API PROVIDER</label>
                                <select name="wa_provider" class="form-select form-control-modern">
                                    <option value="meta" {{ ($settingsData['wa_provider'] ?? '') == 'meta' ? 'selected' : '' }}>Meta Official API (Cloud API)</option>
                                    <option value="wati" {{ ($settingsData['wa_provider'] ?? '') == 'wati' ? 'selected' : '' }}>WATI</option>
                                    <option value="interakt" {{ ($settingsData['wa_provider'] ?? '') == 'interakt' ? 'selected' : '' }}>Interakt</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">PHONE NUMBER ID</label>
                                <input type="text" name="wa_phone_id" class="form-control form-control-modern" value="{{ $settingsData['wa_phone_id'] ?? '' }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">ACCESS TOKEN</label>
                                <input type="password" name="wa_access_token" class="form-control form-control-modern" value="{{ $settingsData['wa_access_token'] ?? '' }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="wa_enabled" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="waEnableSwitch" name="wa_enabled" value="1" {{ ($settingsData['wa_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium text-dark" for="waEnableSwitch">Enable Automated WhatsApp Messages</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Settings -->
                    <div class="tab-pane fade {{ $tab === 'email' ? 'show active' : '' }}" id="email" role="tabpanel" aria-labelledby="email-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">SMTP Email Configuration</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL MAILER</label>
                                <input type="text" name="mail_mailer" class="form-control form-control-modern" value="{{ $settingsData['mail_mailer'] ?? 'smtp' }}" placeholder="smtp">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL HOST</label>
                                <input type="text" name="mail_host" class="form-control form-control-modern" value="{{ $settingsData['mail_host'] ?? '' }}" placeholder="smtp.mailtrap.io">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL PORT</label>
                                <input type="text" name="mail_port" class="form-control form-control-modern" value="{{ $settingsData['mail_port'] ?? '587' }}" placeholder="587">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL USERNAME</label>
                                <input type="text" name="mail_username" class="form-control form-control-modern" value="{{ $settingsData['mail_username'] ?? '' }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL PASSWORD</label>
                                <input type="password" name="mail_password" class="form-control form-control-modern" value="{{ $settingsData['mail_password'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL FROM ADDRESS</label>
                                <input type="email" name="mail_from_address" class="form-control form-control-modern" value="{{ $settingsData['mail_from_address'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">MAIL FROM NAME</label>
                                <input type="text" name="mail_from_name" class="form-control form-control-modern" value="{{ $settingsData['mail_from_name'] ?? $school->school_name }}">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Settings -->
                    <div class="tab-pane fade {{ $tab === 'payment' ? 'show active' : '' }}" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Payment Gateway Integration</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">PAYMENT GATEWAY</label>
                                <select name="payment_gateway" class="form-select form-control-modern">
                                    <option value="razorpay" {{ ($settingsData['payment_gateway'] ?? '') == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                                    <option value="stripe" {{ ($settingsData['payment_gateway'] ?? '') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                    <option value="paystack" {{ ($settingsData['payment_gateway'] ?? '') == 'paystack' ? 'selected' : '' }}>Paystack</option>
                                    <option value="cashfree" {{ ($settingsData['payment_gateway'] ?? '') == 'cashfree' ? 'selected' : '' }}>Cashfree</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">CURRENCY</label>
                                <input type="text" name="currency" class="form-control form-control-modern" value="{{ $settingsData['currency'] ?? 'INR' }}" placeholder="INR">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">API KEY (PUBLIC)</label>
                                <input type="text" name="pg_api_key" class="form-control form-control-modern" value="{{ $settingsData['pg_api_key'] ?? '' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">API SECRET</label>
                                <input type="password" name="pg_api_secret" class="form-control form-control-modern" value="{{ $settingsData['pg_api_secret'] ?? '' }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="pg_enabled" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="pgEnableSwitch" name="pg_enabled" value="1" {{ ($settingsData['pg_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium text-dark" for="pgEnableSwitch">Enable Online Fee Payments</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- API Settings -->
                    <div class="tab-pane fade {{ $tab === 'api' ? 'show active' : '' }}" id="api" role="tabpanel" aria-labelledby="api-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">REST API Configuration</h6>
                        <div class="alert alert-info border-0 d-flex align-items-center mb-4 rounded-0">
                            <i class="bi bi-info-circle-fill me-3 fs-4 text-info"></i>
                            <div>
                                <strong>Developer API Access</strong><br>
                                Generate keys here to allow third-party applications to interact with your school's ERP data securely.
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">REST API STATUS</label>
                                <div class="form-check form-switch mt-1 mb-3">
                                    <input type="hidden" name="api_enabled" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="apiEnableSwitch" name="api_enabled" value="1" {{ ($settingsData['api_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium text-dark" for="apiEnableSwitch">Enable REST API endpoints</label>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">API BEARER TOKEN</label>
                                <div class="input-group">
                                    <input type="text" name="api_bearer_token" class="form-control form-control-modern bg-light" value="{{ $settingsData['api_bearer_token'] ?? \Illuminate\Support\Str::random(60) }}" readonly>
                                    <button class="btn btn-outline-secondary" type="button" onclick="alert('Token copied!');"><i class="bi bi-clipboard"></i></button>
                                </div>
                                <small class="text-muted d-block mt-1">Use this token in your API request Authorization headers.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Bunny Configuration -->
                    <div class="tab-pane fade {{ $tab === 'bunny' ? 'show active' : '' }}" id="bunny" role="tabpanel" aria-labelledby="bunny-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Bunny Stream Configuration</h6>
                        <div class="row mb-4">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY STREAM API KEY (ACCESS KEY)</label>
                                <input type="password" name="bunny_stream_api_key" class="form-control form-control-modern" value="{{ $settingsData['bunny_stream_api_key'] ?? '' }}" placeholder="Enter Bunny Stream AccessKey / API Key">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY STREAM LIBRARY ID</label>
                                <input type="text" name="bunny_library_id" class="form-control form-control-modern" value="{{ $settingsData['bunny_library_id'] ?? '' }}" placeholder="e.g. 572466">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY STREAM HOSTNAME</label>
                                <input type="text" name="bunny_stream_hostname" class="form-control form-control-modern" value="{{ $settingsData['bunny_stream_hostname'] ?? '' }}" placeholder="e.g. vz-fc1871c6-e29.b-cdn.net">
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Bunny Edge Storage Configuration</h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY STORAGE API KEY (ACCESS KEY)</label>
                                <input type="password" name="bunny_storage_api_key" class="form-control form-control-modern" value="{{ $settingsData['bunny_storage_api_key'] ?? '' }}" placeholder="Enter Bunny Storage AccessKey / API Key">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY STORAGE ZONE NAME</label>
                                <input type="text" name="bunny_storage_zone" class="form-control form-control-modern" value="{{ $settingsData['bunny_storage_zone'] ?? '' }}" placeholder="e.g. school-erp-storage">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY STORAGE REGION (DEFAULT: SG)</label>
                                <input type="text" name="bunny_storage_region" class="form-control form-control-modern" value="{{ $settingsData['bunny_storage_region'] ?? 'sg' }}" placeholder="e.g. sg, ny, la, frankfurt">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">BUNNY CDN / PULL ZONE HOSTNAME</label>
                                <input type="text" name="bunny_cdn_hostname" class="form-control form-control-modern" value="{{ $settingsData['bunny_cdn_hostname'] ?? '' }}" placeholder="e.g. schoolerp.b-cdn.net">
                            </div>
                        </div>
                    </div>

                    <!-- Zoom Configuration -->
                    <div class="tab-pane fade {{ $tab === 'zoom' ? 'show active' : '' }}" id="zoom" role="tabpanel" aria-labelledby="zoom-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Zoom SDK / Meeting Configuration</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">ZOOM CLIENT ID</label>
                                <input type="text" name="zoom_client_id" class="form-control form-control-modern" value="{{ $settingsData['zoom_client_id'] ?? '' }}" placeholder="Enter Zoom Client ID">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">ZOOM CLIENT SECRET</label>
                                <input type="password" name="zoom_client_secret" class="form-control form-control-modern" value="{{ $settingsData['zoom_client_secret'] ?? '' }}" placeholder="Enter Zoom Client Secret">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">ZOOM ACCOUNT ID</label>
                                <input type="text" name="zoom_account_id" class="form-control form-control-modern" value="{{ $settingsData['zoom_account_id'] ?? '' }}" placeholder="Enter Zoom Account ID">
                            </div>
                        </div>
                    </div>

                    <!-- YouTube Configuration -->
                    <div class="tab-pane fade {{ $tab === 'youtube' ? 'show active' : '' }}" id="youtube" role="tabpanel" aria-labelledby="youtube-tab">
                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">YouTube API Configuration</h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted small fw-bold">YOUTUBE API KEY</label>
                                <input type="password" name="youtube_api_key" class="form-control form-control-modern" value="{{ $settingsData['youtube_api_key'] ?? '' }}" placeholder="Enter YouTube Data API Key">
                            </div>
                        </div>
                    </div>

                </div> <!-- End tab-content -->

                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-5 py-2.5 fw-bold shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Save All Configurations
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function updateActiveStyle(clickedElement) {
        // Reset all links
        document.querySelectorAll('#settings-tabs .nav-link').forEach(function(link) {
            link.classList.remove('active');
            link.classList.add('text-dark');
            link.style.backgroundColor = '';
            link.style.color = '';
            link.style.fontWeight = '500';
        });

        // Apply active style to clicked
        clickedElement.classList.add('active');
        clickedElement.classList.remove('text-dark');
        clickedElement.style.backgroundColor = 'var(--sidebar-bg)';
        clickedElement.style.color = 'white';
        clickedElement.style.setProperty('color', 'white', 'important');
    }

    document.getElementById('settingsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let form = this;
        let submitBtn = form.querySelector('button[type="submit"]');
        let originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Saving...';
        submitBtn.disabled = true;

        let formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                document.getElementById('alert-container').innerHTML = `
                    <div class="alert alert-success border-0 shadow-sm rounded-0 alert-dismissible fade show animate-fade-in mb-3" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
        })
        .catch(error => {
            document.getElementById('alert-container').innerHTML = `
                <div class="alert alert-danger border-0 shadow-sm rounded-0 alert-dismissible fade show animate-fade-in mb-3" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> An error occurred while saving.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            console.error('Error:', error);
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            // Auto hide alert after 3 seconds
            setTimeout(() => {
                let alert = document.querySelector('#alert-container .alert');
                if(alert) {
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 3000);
        });
    });
</script>
@endsection
@endsection
