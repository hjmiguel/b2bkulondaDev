@extends('backend.layouts.blank')

@section('content')

<div class="h-100 bg-cover bg-center py-5 d-flex align-items-center" style="background-image: url({{ uploaded_asset(get_setting('admin_login_background')) }})">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="las la-building"></i>
                            {{ translate('B2B Business Registration') }}
                        </h4>
                        <p class="mb-0 mt-2">{{ translate('Register your company to access wholesale prices and credit terms') }}</p>
                    </div>
                    
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>{{ translate('Validation Errors:') }}</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('business.register') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Section 1: Personal Information -->
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-user"></i>
                                        {{ translate('1. Personal Information') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Full Name') }}</label>
                                                <input type="text" name="name" class="form-control" 
                                                       value="{{ old('name') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Email') }}</label>
                                                <input type="email" name="email" class="form-control" 
                                                       value="{{ old('email') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Password') }}</label>
                                                <input type="password" name="password" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Confirm Password') }}</label>
                                                <input type="password" name="password_confirmation" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Phone') }}</label>
                                                <input type="tel" name="phone" class="form-control" 
                                                       value="{{ old('phone') }}" 
                                                       placeholder="+244 923 456 789">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 2: Company Information -->
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-building"></i>
                                        {{ translate('2. Company Information') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Company Name') }}</label>
                                                <input type="text" name="company_name" class="form-control" 
                                                       value="{{ old('company_name') }}" required>
                                                <small class="text-muted">{{ translate('Legal company name as registered') }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Trade Name') }}</label>
                                                <input type="text" name="trade_name" class="form-control" 
                                                       value="{{ old('trade_name') }}">
                                                <small class="text-muted">{{ translate('Brand or commercial name (if different)') }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('NIF (Tax ID)') }}</label>
                                                <input type="text" name="nif" class="form-control" 
                                                       value="{{ old('nif') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Registration Number') }}</label>
                                                <input type="text" name="company_registration_number" class="form-control" 
                                                       value="{{ old('company_registration_number') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Company Type') }}</label>
                                                <select name="company_type" class="form-control aiz-selectpicker">
                                                    <option value="">{{ translate('Select Type') }}</option>
                                                    <option value="SA" {{ old('company_type') == 'SA' ? 'selected' : '' }}>SA</option>
                                                    <option value="Lda" {{ old('company_type') == 'Lda' ? 'selected' : '' }}>Lda</option>
                                                    <option value="Unipessoal" {{ old('company_type') == 'Unipessoal' ? 'selected' : '' }}>Unipessoal</option>
                                                    <option value="EI" {{ old('company_type') == 'EI' ? 'selected' : '' }}>EI</option>
                                                    <option value="Outro" {{ old('company_type') == 'Outro' ? 'selected' : '' }}>Outro</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Industry') }}</label>
                                                <input type="text" name="industry" class="form-control" 
                                                       value="{{ old('industry') }}" 
                                                       placeholder="{{ translate('e.g., Retail, HORECA, Wholesale') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 3: Address & Contact -->
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-map-marker"></i>
                                        {{ translate('3. Company Address & Contact') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Company Address') }}</label>
                                                <textarea name="company_address" class="form-control" rows="2" required>{{ old('company_address') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('City') }}</label>
                                                <input type="text" name="company_city" class="form-control" 
                                                       value="{{ old('company_city') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Postal Code') }}</label>
                                                <input type="text" name="company_postal_code" class="form-control" 
                                                       value="{{ old('company_postal_code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="required">{{ translate('Company Phone') }}</label>
                                                <input type="tel" name="company_phone" class="form-control" 
                                                       value="{{ old('company_phone') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Company Email') }}</label>
                                                <input type="email" name="company_email" class="form-control" 
                                                       value="{{ old('company_email') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Website') }}</label>
                                                <input type="url" name="website" class="form-control" 
                                                       value="{{ old('website') }}" 
                                                       placeholder="https://">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 4: Business Details -->
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-chart-line"></i>
                                        {{ translate('4. Business Details') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Annual Revenue Range') }}</label>
                                                <select name="annual_revenue_range" class="form-control aiz-selectpicker">
                                                    <option value="">{{ translate('Select Range') }}</option>
                                                    <option value="0-500k">0 - 500.000 Kz</option>
                                                    <option value="500k-1M">500.000 - 1.000.000 Kz</option>
                                                    <option value="1M-5M">1M - 5M Kz</option>
                                                    <option value="5M+">5M+ Kz</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Number of Employees') }}</label>
                                                <select name="employee_count_range" class="form-control aiz-selectpicker">
                                                    <option value="">{{ translate('Select Range') }}</option>
                                                    <option value="1-10">1-10</option>
                                                    <option value="11-50">11-50</option>
                                                    <option value="51-200">51-200</option>
                                                    <option value="200+">200+</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Est. Monthly Purchases (Kz)') }}</label>
                                                <input type="number" name="purchasing_volume_estimate" class="form-control" 
                                                       value="{{ old('purchasing_volume_estimate') }}" 
                                                       step="1000" min="0">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Credit Limit Requested (Kz)') }}</label>
                                                <input type="number" name="credit_limit_requested" class="form-control" 
                                                       value="{{ old('credit_limit_requested') }}" 
                                                       step="1000" min="0">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Preferred Payment Terms') }}</label>
                                                <select name="payment_terms_preference" class="form-control aiz-selectpicker">
                                                    <option value="0">{{ translate('Cash Only') }}</option>
                                                    <option value="30" selected>30 {{ translate('days') }}</option>
                                                    <option value="60">60 {{ translate('days') }}</option>
                                                    <option value="90">90 {{ translate('days') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 5: Documents -->
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-file-upload"></i>
                                        {{ translate('5. Required Documents') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <i class="las la-info-circle"></i>
                                        {{ translate('Upload clear copies of your business documents (PDF, JPG, PNG - max 5MB each)') }}
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Business License / Certidão Comercial') }}</label>
                                                <div class="input-group" data-toggle="aizuploader" data-type="document">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                                    <input type="file" name="business_license_doc" class="selected-files" accept=".pdf,.jpg,.jpeg,.png">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Tax Certificate / NIF Document') }}</label>
                                                <div class="input-group" data-toggle="aizuploader" data-type="document">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                                    </div>
                                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                                    <input type="file" name="tax_certificate_doc" class="selected-files" accept=".pdf,.jpg,.jpeg,.png">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section 6: Additional Info -->
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="las la-clipboard"></i>
                                        {{ translate('6. Additional Information') }}
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>{{ translate('Delivery Notes / Special Instructions') }}</label>
                                        <textarea name="delivery_notes" class="form-control" rows="3" 
                                                  placeholder="{{ translate('Any special delivery requirements or notes...') }}">{{ old('delivery_notes') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Terms & Submit -->
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="aiz-checkbox">
                                            <input type="checkbox" required>
                                            <span class="aiz-square-check"></span>
                                            <span>
                                                {{ translate('I agree to the') }}
                                                <a href="{{ route('terms') }}" target="_blank">{{ translate('Terms and Conditions') }}</a>
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <i class="las la-exclamation-triangle"></i>
                                        <strong>{{ translate('Note:') }}</strong>
                                        {{ translate('Your application will be reviewed by our team within 24-48 business hours. You will receive an email notification once your account is approved.') }}
                                    </div>
                                    
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-lg px-5">
                                            <i class="las la-check-circle"></i>
                                            {{ translate('Submit B2B Application') }}
                                        </button>
                                    </div>
                                    
                                    <div class="text-center mt-3">
                                        <p class="mb-0">
                                            {{ translate('Already have an account?') }}
                                            <a href="{{ route('user.login') }}">{{ translate('Login') }}</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
