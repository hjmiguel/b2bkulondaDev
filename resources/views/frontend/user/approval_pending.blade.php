@extends('frontend.layouts.user_panel')

@section('panel_content')

<div class="text-center py-5">
    <div class="mb-4">
        <i class="las la-hourglass-half" style="font-size: 120px; color: #ffc107;"></i>
    </div>
    
    <h1 class="h3 fw-700 text-dark mb-3">{{ translate('Your Registration is Being Reviewed') }}</h1>
    
    <p class="text-muted fs-16 mb-4">
        {{ translate('Thank you for registering as a B2B customer. Our team is currently reviewing your application and documents.') }}
    </p>
    
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <div class="row text-left">
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-check-circle text-success mt-1 mr-2" style="font-size: 24px;"></i>
                        <div>
                            <strong class="d-block">{{ translate('Registration Received') }}</strong>
                            <small class="text-muted">{{ translate('Your information has been successfully submitted') }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-clock text-warning mt-1 mr-2" style="font-size: 24px;"></i>
                        <div>
                            <strong class="d-block">{{ translate('Under Review') }}</strong>
                            <small class="text-muted">{{ translate('Our team is verifying your documents') }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-user-check text-muted mt-1 mr-2" style="font-size: 24px;"></i>
                        <div>
                            <strong class="d-block text-muted">{{ translate('Approval Pending') }}</strong>
                            <small class="text-muted">{{ translate('You will receive an email notification') }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-shopping-cart text-muted mt-1 mr-2" style="font-size: 24px;"></i>
                        <div>
                            <strong class="d-block text-muted">{{ translate('Start Purchasing') }}</strong>
                            <small class="text-muted">{{ translate('Access wholesale prices and credit') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="alert alert-info mx-auto mt-4" style="max-width: 600px;">
        <i class="las la-info-circle"></i>
        <strong>{{ translate('Expected Time:') }}</strong> 
        {{ translate('Applications are typically reviewed within 24-48 business hours.') }}
    </div>
    
    @if($profile)
        <div class="card mx-auto mt-4" style="max-width: 600px;">
            <div class="card-header">
                <h6 class="mb-0">{{ translate('Your Application Details') }}</h6>
            </div>
            <div class="card-body text-left">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="40%">{{ translate('Company Name:') }}</th>
                        <td>{{ $profile->company_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ translate('NIF:') }}</th>
                        <td><code>{{ $profile->nif }}</code></td>
                    </tr>
                    <tr>
                        <th>{{ translate('Status:') }}</th>
                        <td>
                            <span class="badge badge-warning">{{ translate('Pending Review') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ translate('Submitted:') }}</th>
                        <td>{{ $profile->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    @endif
    
    <div class="mt-4">
        <p class="text-muted">
            {{ translate('Need help?') }} 
            <a href="{{ route('contactus') }}">{{ translate('Contact our support team') }}</a>
        </p>
    </div>
</div>

@endsection
