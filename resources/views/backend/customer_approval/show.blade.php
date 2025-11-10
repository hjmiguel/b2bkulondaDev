@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Customer B2B Profile Details') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('admin.customer_approval.index') }}" class="btn btn-light">
                <i class="las la-arrow-left"></i> {{ translate('Back to List') }}
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Profile Info -->
    <div class="col-lg-8">
        <!-- User Info -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">{{ translate('Customer Information') }}</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">{{ translate('Name') }}:</th>
                        <td>{{ $profile->user->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ translate('Email') }}:</th>
                        <td>
                            <a href="mailto:{{ $profile->user->email }}">{{ $profile->user->email }}</a>
                            @if($profile->user->email_verified_at)
                                <span class="badge badge-success badge-sm ml-2">{{ translate('Verified') }}</span>
                            @else
                                <span class="badge badge-warning badge-sm ml-2">{{ translate('Not Verified') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ translate('Phone') }}:</th>
                        <td>
                            @if($profile->user->phone)
                                <a href="tel:{{ $profile->user->phone }}">{{ $profile->user->phone }}</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ translate('Registration Date') }}:</th>
                        <td>
                            {{ $profile->user->created_at->format('d/m/Y H:i') }}
                            <span class="text-muted">({{ $profile->user->created_at->diffForHumans() }})</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ translate('Account Status') }}:</th>
                        <td>
                            @if($profile->user->approval_status == 'approved')
                                <span class="badge badge-success">{{ translate('Approved') }}</span>
                            @elseif($profile->user->approval_status == 'pending')
                                <span class="badge badge-warning">{{ translate('Pending') }}</span>
                            @elseif($profile->user->approval_status == 'rejected')
                                <span class="badge badge-danger">{{ translate('Rejected') }}</span>
                            @else
                                <span class="badge badge-secondary">{{ $profile->user->approval_status }}</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Company Info -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">{{ translate('Company Information') }}</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">{{ translate('Company Name') }}:</th>
                        <td><strong>{{ $profile->company_name }}</strong></td>
                    </tr>
                    @if($profile->trade_name)
                        <tr>
                            <th>{{ translate('Trade Name') }}:</th>
                            <td>{{ $profile->trade_name }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>{{ translate('NIF') }}:</th>
                        <td><code class="fs-14">{{ $profile->nif }}</code></td>
                    </tr>
                    @if($profile->company_registration_number)
                        <tr>
                            <th>{{ translate('Registration Number') }}:</th>
                            <td>{{ $profile->company_registration_number }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>{{ translate('Company Type') }}:</th>
                        <td>{{ $profile->company_type ?? '-' }}</td>
                    </tr>
                    @if($profile->industry)
                        <tr>
                            <th>{{ translate('Industry') }}:</th>
                            <td>{{ $profile->industry }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>{{ translate('Address') }}:</th>
                        <td>{{ $profile->company_address }}</td>
                    </tr>
                    <tr>
                        <th>{{ translate('Phone') }}:</th>
                        <td>
                            <a href="tel:{{ $profile->company_phone }}">{{ $profile->company_phone }}</a>
                        </td>
                    </tr>
                    @if($profile->company_email)
                        <tr>
                            <th>{{ translate('Company Email') }}:</th>
                            <td>
                                <a href="mailto:{{ $profile->company_email }}">{{ $profile->company_email }}</a>
                            </td>
                        </tr>
                    @endif
                    @if($profile->website)
                        <tr>
                            <th>{{ translate('Website') }}:</th>
                            <td>
                                <a href="{{ $profile->website }}" target="_blank">{{ $profile->website }}</a>
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Business Info -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">{{ translate('Business Details') }}</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">{{ translate('Business Type') }}:</th>
                        <td>
                            @php
                                $types = [
                                    'retalhista_pequeno' => 'Retalhista Pequeno',
                                    'retalhista_medio' => 'Retalhista Médio',
                                    'horeca' => 'HORECA',
                                    'institucional' => 'Institucional'
                                ];
                            @endphp
                            {{ $types[$profile->business_type] ?? $profile->business_type }}
                        </td>
                    </tr>
                    @if($profile->annual_revenue_range)
                        <tr>
                            <th>{{ translate('Annual Revenue') }}:</th>
                            <td>{{ $profile->annual_revenue_range }}</td>
                        </tr>
                    @endif
                    @if($profile->employee_count_range)
                        <tr>
                            <th>{{ translate('Employees') }}:</th>
                            <td>{{ $profile->employee_count_range }}</td>
                        </tr>
                    @endif
                    @if($profile->purchasing_volume_estimate)
                        <tr>
                            <th>{{ translate('Est. Monthly Purchases') }}:</th>
                            <td><strong>{{ format_price($profile->purchasing_volume_estimate) }}</strong></td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- KYC Documents -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">{{ translate('KYC Documents') }}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @if($profile->business_license_doc)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted fs-12">{{ translate('Business License') }}</label>
                            <div class="border p-3 rounded text-center">
                                <a href="{{ uploaded_asset($profile->business_license_doc) }}" 
                                   target="_blank" class="text-reset">
                                    <i class="las la-file-pdf la-3x text-danger"></i>
                                    <div class="mt-2">{{ translate('View Document') }}</div>
                                </a>
                            </div>
                        </div>
                    @endif
                    
                    @if($profile->tax_certificate_doc)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted fs-12">{{ translate('Tax Certificate (NIF)') }}</label>
                            <div class="border p-3 rounded text-center">
                                <a href="{{ uploaded_asset($profile->tax_certificate_doc) }}" 
                                   target="_blank" class="text-reset">
                                    <i class="las la-file-pdf la-3x text-danger"></i>
                                    <div class="mt-2">{{ translate('View Document') }}</div>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                
                @if(!$profile->business_license_doc && !$profile->tax_certificate_doc)
                    <div class="text-center text-muted py-3">
                        <i class="las la-exclamation-triangle la-2x"></i>
                        <p class="mb-0">{{ translate('No documents uploaded yet') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Admin Notes History -->
        @if($profile->admin_notes)
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">{{ translate('Admin Notes History') }}</h6>
                </div>
                <div class="card-body">
                    <div class="bg-light p-3 rounded">
                        {!! nl2br(e($profile->admin_notes)) !!}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: Actions -->
    <div class="col-lg-4">
        <!-- Status Card -->
        <div class="card">
            <div class="card-header bg-{{ $profile->status == 'approved' ? 'success' : ($profile->status == 'rejected' ? 'danger' : 'warning') }} text-white">
                <h6 class="mb-0">{{ translate('Profile Status') }}</h6>
            </div>
            <div class="card-body text-center">
                @php
                    $statusBadges = [
                        'pending' => ['badge' => 'warning', 'icon' => 'la-clock', 'text' => 'Pending Review'],
                        'approved' => ['badge' => 'success', 'icon' => 'la-check-circle', 'text' => 'Approved'],
                        'rejected' => ['badge' => 'danger', 'icon' => 'la-times-circle', 'text' => 'Rejected'],
                        'incomplete' => ['badge' => 'secondary', 'icon' => 'la-exclamation-circle', 'text' => 'Incomplete'],
                    ];
                    $statusInfo = $statusBadges[$profile->status] ?? ['badge' => 'secondary', 'icon' => 'la-question', 'text' => $profile->status];
                @endphp
                
                <i class="las {{ $statusInfo['icon'] }} la-5x text-{{ $statusInfo['badge'] }} mb-3"></i>
                <h4 class="text-{{ $statusInfo['badge'] }}">{{ translate($statusInfo['text']) }}</h4>
                
                @if($profile->verified_at)
                    <p class="text-muted mb-0">
                        {{ $profile->verified_at->format('d/m/Y H:i') }}
                    </p>
                    @if($profile->verifier)
                        <p class="text-muted fs-12">
                            {{ translate('by') }} {{ $profile->verifier->name }}
                        </p>
                    @endif
                @endif
            </div>
        </div>

        <!-- Credit Info -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">{{ translate('Credit Information') }}</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted fs-12">{{ translate('Requested Credit Limit') }}</label>
                    <div class="h5">
                        @if($profile->credit_limit_requested)
                            {{ format_price($profile->credit_limit_requested) }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted fs-12">{{ translate('Approved Credit Limit') }}</label>
                    <div class="h5 text-success">
                        @if($profile->credit_limit_approved)
                            {{ format_price($profile->credit_limit_approved) }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
                
                <div>
                    <label class="text-muted fs-12">{{ translate('Payment Terms') }}</label>
                    <div class="h5">
                        @if($profile->payment_terms_preference > 0)
                            {{ $profile->payment_terms_preference }} {{ translate('days') }}
                        @else
                            {{ translate('Cash Only') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval Actions -->
        @if($profile->status == 'pending')
            <div class="card mt-3 border-success">
                <div class="card-header bg-soft-success">
                    <h6 class="mb-0 text-success">{{ translate('Approval Actions') }}</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.customer_approval.approve', $profile->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>{{ translate('Credit Limit (Kz)') }} <span class="text-danger">*</span></label>
                            <input type="number" name="credit_limit" class="form-control" 
                                   value="{{ $profile->credit_limit_requested }}" 
                                   placeholder="500000" step="1000" min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ translate('Payment Terms') }} <span class="text-danger">*</span></label>
                            <select name="payment_terms" class="form-control aiz-selectpicker" required>
                                <option value="0">{{ translate('Cash Only') }}</option>
                                <option value="30" selected>30 {{ translate('days') }}</option>
                                <option value="60">60 {{ translate('days') }}</option>
                                <option value="90">90 {{ translate('days') }}</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ translate('Admin Notes') }}</label>
                            <textarea name="admin_notes" class="form-control" rows="3" 
                                      placeholder="{{ translate('Internal notes...') }}"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="las la-check"></i> {{ translate('Approve Customer') }}
                        </button>
                    </form>
                    
                    <hr>
                    
                    <button type="button" class="btn btn-danger btn-block" 
                            onclick="$('#reject-modal').modal('show')">
                        <i class="las la-times"></i> {{ translate('Reject Application') }}
                    </button>
                    
                    <button type="button" class="btn btn-info btn-block" 
                            onclick="$('#request-info-modal').modal('show')">
                        <i class="las la-envelope"></i> {{ translate('Request More Info') }}
                    </button>
                </div>
            </div>
        @elseif($profile->status == 'approved')
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">{{ translate('Update Credit') }}</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.customer_approval.update_credit', $profile->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>{{ translate('Credit Limit (Kz)') }}</label>
                            <input type="number" name="credit_limit" class="form-control" 
                                   value="{{ $profile->credit_limit_approved }}" 
                                   step="1000" min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ translate('Payment Terms') }}</label>
                            <select name="payment_terms" class="form-control aiz-selectpicker" required>
                                <option value="0" {{ $profile->payment_terms_preference == 0 ? 'selected' : '' }}>
                                    {{ translate('Cash Only') }}
                                </option>
                                <option value="30" {{ $profile->payment_terms_preference == 30 ? 'selected' : '' }}>
                                    30 {{ translate('days') }}
                                </option>
                                <option value="60" {{ $profile->payment_terms_preference == 60 ? 'selected' : '' }}>
                                    60 {{ translate('days') }}
                                </option>
                                <option value="90" {{ $profile->payment_terms_preference == 90 ? 'selected' : '' }}>
                                    90 {{ translate('days') }}
                                </option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="las la-save"></i> {{ translate('Update') }}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="reject-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">{{ translate('Reject Customer Application') }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.customer_approval.reject', $profile->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="las la-exclamation-triangle"></i>
                        {{ translate('Customer will receive email notification with rejection reason.') }}
                    </div>
                    <div class="form-group">
                        <label class="required">{{ translate('Rejection Reason') }}</label>
                        <textarea name="rejection_reason" class="form-control" rows="4" 
                                  placeholder="{{ translate('Explain why this application was rejected...') }}" 
                                  required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">
                        {{ translate('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="las la-times"></i> {{ translate('Confirm Rejection') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Request Info Modal -->
<div class="modal fade" id="request-info-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">{{ translate('Request More Information') }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.customer_approval.request_info', $profile->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted">{{ translate('Customer will receive an email with your request.') }}</p>
                    <div class="form-group">
                        <label class="required">{{ translate('Message to Customer') }}</label>
                        <textarea name="message" class="form-control" rows="4" 
                                  placeholder="{{ translate('What additional information do you need?') }}" 
                                  required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">
                        {{ translate('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-info">
                        <i class="las la-envelope"></i> {{ translate('Send Request') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
