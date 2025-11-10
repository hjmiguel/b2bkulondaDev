@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('B2B Customer Approvals') }}</h1>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('Customer B2B Profiles') }}</h5>
    </div>
    
    <!-- Status Tabs -->
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link {{ $status == 'pending' ? 'active' : '' }}" 
                   href="{{ route('admin.customer_approval.index', ['status' => 'pending']) }}">
                    {{ translate('Pending') }}
                    @if($counts['pending'] > 0)
                        <span class="badge badge-warning ml-1">{{$counts['pending']}}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'approved' ? 'active' : '' }}" 
                   href="{{ route('admin.customer_approval.index', ['status' => 'approved']) }}">
                    {{ translate('Approved') }}
                    @if($counts['approved'] > 0)
                        <span class="badge badge-success ml-1">{{$counts['approved']}}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'rejected' ? 'active' : '' }}" 
                   href="{{ route('admin.customer_approval.index', ['status' => 'rejected']) }}">
                    {{ translate('Rejected') }}
                    @if($counts['rejected'] > 0)
                        <span class="badge badge-danger ml-1">{{$counts['rejected']}}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'incomplete' ? 'active' : '' }}" 
                   href="{{ route('admin.customer_approval.index', ['status' => 'incomplete']) }}">
                    {{ translate('Incomplete') }}
                    @if($counts['incomplete'] > 0)
                        <span class="badge badge-secondary ml-1">{{$counts['incomplete']}}</span>
                    @endif
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body">
        @if($profiles->count() > 0)
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ translate('Customer') }}</th>
                        <th>{{ translate('Company') }}</th>
                        <th>{{ translate('NIF') }}</th>
                        <th>{{ translate('Business Type') }}</th>
                        <th>{{ translate('Credit Requested') }}</th>
                        <th>{{ translate('Date') }}</th>
                        <th>{{ translate('Status') }}</th>
                        <th class="text-right">{{ translate('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($profiles as $key => $profile)
                        <tr>
                            <td>{{ ($key+1) + ($profiles->currentPage() - 1)*$profiles->perPage() }}</td>
                            <td>
                                <div>
                                    <strong>{{ $profile->user->name }}</strong>
                                </div>
                                <div class="text-muted fs-12">
                                    {{ $profile->user->email }}
                                </div>
                                @if($profile->user->phone)
                                    <div class="text-muted fs-12">
                                        <i class="las la-phone"></i> {{ $profile->user->phone }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $profile->company_name }}</strong>
                                </div>
                                @if($profile->trade_name && $profile->trade_name != $profile->company_name)
                                    <div class="text-muted fs-12">
                                        {{ $profile->trade_name }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <code>{{ $profile->nif }}</code>
                            </td>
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
                            <td>
                                @if($profile->credit_limit_requested)
                                    <strong>{{ format_price($profile->credit_limit_requested) }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                {{ $profile->created_at->format('d/m/Y') }}
                                <div class="fs-12 text-muted">
                                    {{ $profile->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $statusBadges = [
                                        'pending' => '<span class="badge badge-warning">Pendente</span>',
                                        'approved' => '<span class="badge badge-success">Aprovado</span>',
                                        'rejected' => '<span class="badge badge-danger">Rejeitado</span>',
                                        'incomplete' => '<span class="badge badge-secondary">Incompleto</span>',
                                    ];
                                @endphp
                                {!! $statusBadges[$profile->status] ?? $profile->status !!}
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.customer_approval.show', $profile->id) }}" 
                                   class="btn btn-soft-info btn-icon btn-circle btn-sm" 
                                   title="{{ translate('View Details') }}">
                                    <i class="las la-eye"></i>
                                </a>
                                
                                @if($profile->status == 'pending')
                                    <button type="button" 
                                            class="btn btn-soft-success btn-icon btn-circle btn-sm" 
                                            onclick="approveQuick({{ $profile->id }})"
                                            title="{{ translate('Quick Approve') }}">
                                        <i class="las la-check"></i>
                                    </button>
                                    
                                    <button type="button" 
                                            class="btn btn-soft-danger btn-icon btn-circle btn-sm" 
                                            onclick="rejectModal({{ $profile->id }})"
                                            title="{{ translate('Reject') }}">
                                        <i class="las la-times"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="aiz-pagination mt-3">
                {{ $profiles->appends(request()->input())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="las la-frown la-3x text-muted mb-3"></i>
                <h4 class="h5 text-muted">{{ translate('No customers found with this status') }}</h4>
            </div>
        @endif
    </div>
</div>

<!-- Quick Approve Modal -->
<div class="modal fade" id="quick-approve-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('Quick Approve Customer') }}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="quick-approve-form" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ translate('Credit Limit (Kz)') }}</label>
                        <input type="number" name="credit_limit" class="form-control" 
                               placeholder="500000" step="1000" min="0">
                        <small class="form-text text-muted">
                            {{ translate('Leave blank to use requested amount') }}
                        </small>
                    </div>
                    <div class="form-group">
                        <label>{{ translate('Payment Terms') }}</label>
                        <select name="payment_terms" class="form-control aiz-selectpicker">
                            <option value="0">{{ translate('Cash Only') }}</option>
                            <option value="30" selected>30 {{ translate('days') }}</option>
                            <option value="60">60 {{ translate('days') }}</option>
                            <option value="90">90 {{ translate('days') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{ translate('Admin Notes (optional)') }}</label>
                        <textarea name="admin_notes" class="form-control" rows="3" 
                                  placeholder="{{ translate('Internal notes about this approval...') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">
                        {{ translate('Cancel') }}
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="las la-check"></i> {{ translate('Approve Customer') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="reject-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('Reject Customer Application') }}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="reject-form" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="las la-exclamation-triangle"></i>
                        {{ translate('Customer will receive email notification with rejection reason') }}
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
                        <i class="las la-times"></i> {{ translate('Reject Application') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script type="text/javascript">
    function approveQuick(id) {
        var form = document.getElementById('quick-approve-form');
        form.action = '{{ route('admin.customer_approval.index') }}/' + id + '/approve';
        $('#quick-approve-modal').modal('show');
    }

    function rejectModal(id) {
        var form = document.getElementById('reject-form');
        form.action = '{{ route('admin.customer_approval.index') }}/' + id + '/reject';
        $('#reject-modal').modal('show');
    }

    // Auto-submit on success
    $('#quick-approve-form, #reject-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
            }
        });
    });
</script>
@endsection
