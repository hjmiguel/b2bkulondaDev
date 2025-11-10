@extends('frontend.layouts.user_panel')

@section('panel_content')

<div class="text-center py-5">
    <div class="mb-4">
        <i class="las la-times-circle" style="font-size: 120px; color: #dc3545;"></i>
    </div>
    
    <h1 class="h3 fw-700 text-danger mb-3">{{ translate('Application Not Approved') }}</h1>
    
    <p class="text-muted fs-16 mb-4">
        {{ translate('Unfortunately, we are unable to approve your B2B customer application at this time.') }}
    </p>
    
    @if($user->rejection_reason)
        <div class="card mx-auto" style="max-width: 600px;">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="las la-info-circle"></i>
                    {{ translate('Reason for Rejection') }}
                </h6>
            </div>
            <div class="card-body text-left">
                <div class="alert alert-danger mb-0">
                    {!! nl2br(e($user->rejection_reason)) !!}
                </div>
            </div>
        </div>
    @endif
    
    <div class="card mx-auto mt-4" style="max-width: 600px;">
        <div class="card-header">
            <h6 class="mb-0">{{ translate('What You Can Do Next') }}</h6>
        </div>
        <div class="card-body text-left">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-phone text-primary mt-1 mr-2" style="font-size: 32px;"></i>
                        <div>
                            <strong class="d-block">{{ translate('Contact Support') }}</strong>
                            <p class="text-muted small mb-0">
                                {{ translate('Speak with our team to understand the requirements better and discuss your application.') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-file-upload text-success mt-1 mr-2" style="font-size: 32px;"></i>
                        <div>
                            <strong class="d-block">{{ translate('Submit New Documents') }}</strong>
                            <p class="text-muted small mb-0">
                                {{ translate('If documents were missing or incorrect, you can submit updated information.') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-redo text-warning mt-1 mr-2" style="font-size: 32px;"></i>
                        <div>
                            <strong class="d-block">{{ translate('Reapply Later') }}</strong>
                            <p class="text-muted small mb-0">
                                {{ translate('After addressing the issues mentioned, you can submit a new application.') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="d-flex align-items-start">
                        <i class="las la-shopping-cart text-info mt-1 mr-2" style="font-size: 32px;"></i>
                        <div>
                            <strong class="d-block">{{ translate('Shop as Retail Customer') }}</strong>
                            <p class="text-muted small mb-0">
                                {{ translate('You can still browse and purchase products at regular retail prices.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if($profile)
        <div class="card mx-auto mt-4" style="max-width: 600px;">
            <div class="card-header bg-light">
                <h6 class="mb-0">{{ translate('Application Summary') }}</h6>
            </div>
            <div class="card-body text-left">
                <table class="table table-sm table-borderless mb-0">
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
                            <span class="badge badge-danger">{{ translate('Rejected') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ translate('Submitted:') }}</th>
                        <td>{{ $profile->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @if($profile->verified_at)
                        <tr>
                            <th>{{ translate('Reviewed:') }}</th>
                            <td>{{ $profile->verified_at->format('d/m/Y') }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    @endif
    
    <div class="mt-5">
        <a href="{{ route('contactus') }}" class="btn btn-primary btn-lg px-5">
            <i class="las la-envelope"></i>
            {{ translate('Contact Support Team') }}
        </a>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('home') }}" class="text-muted">
            <i class="las la-arrow-left"></i>
            {{ translate('Return to Home') }}
        </a>
    </div>
</div>

@endsection
