@extends('layouts.app')

@section('title', __('messages.marketing_title'))

@section('content')
<style>
    .hero-section { background:linear-gradient(135deg,#0f766e 0%,#4e73df 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); margin-bottom:20px; }
    .officer-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); padding:20px; transition:.3s; }
    .officer-card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,.1); }
    .officer-avatar { width:56px; height:56px; border-radius:50%; background:linear-gradient(135deg,#0f766e,#4e73df); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.3rem; font-weight:700; }
    .stat-pill { background:#f0fdf4; color:#065f46; border-radius:20px; padding:4px 12px; font-size:.78rem; font-weight:600; }
    .stat-pill-vip { background:#faf5ff; color:#7c3aed; border-radius:20px; padding:4px 12px; font-size:.78rem; font-weight:600; }
    .btn-brand { background:#4e73df; color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#003366; color:#fff; transform:translateY(-2px); }
</style>

{{-- HERO --}}
<div class="hero-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1"><i class="fas fa-bullhorn me-2"></i>{{ __('messages.marketing_title') }}</h3>
            <p class="mb-0 opacity-75">{{ __('messages.marketing_subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('marketing.gifts') }}" class="btn btn-light fw-semibold">
                <i class="fas fa-gift me-1"></i> {{ __('messages.gifts_title') }}
            </a>
        </div>
    </div>
</div>

{{-- FLASH MESSAGES --}}
@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 mb-4">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

{{-- ASSIGN OFFICER FORM --}}
<div class="dashboard-card p-4 mb-4">
    <h6 class="fw-bold mb-4"><i class="fas fa-user-tag me-2 text-primary"></i>{{ __('messages.assign_officer') }}</h6>
    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-semibold small text-muted">{{ __('messages.select_customer') }}</label>
            <select id="assignCustomer" class="form-select">
                <option value="">{{ __('messages.select_customer') }}</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->full_name }}
                        @if($c->customerType?->name === 'VIP') ⭐ VIP @endif
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label fw-semibold small text-muted">{{ __('messages.select_officer') }}</label>
            <select id="assignOfficer" class="form-select">
                <option value="">{{ __('messages.select_officer') }}</option>
                @foreach($officers as $o)
                    <option value="{{ $o['id'] }}">{{ $o['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button id="assignBtn" class="btn btn-brand w-100">
                <i class="fas fa-link me-1"></i> {{ __('messages.assign_officer') }}
            </button>
        </div>
    </div>
    <div id="assignMsg" class="mt-3"></div>
</div>

{{-- OFFICERS GRID --}}
<h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:.8rem; letter-spacing:.05em;">
    <i class="fas fa-id-badge me-2"></i>{{ __('messages.marketing_officers') }}
</h6>
<div class="row g-4">
    @forelse($officers as $o)
    <div class="col-md-6 col-xl-4">
        <div class="officer-card h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="officer-avatar">{{ strtoupper(substr($o['name'], 0, 1)) }}</div>
                <div>
                    <div class="fw-bold">{{ $o['name'] }}</div>
                    <small class="text-muted">{{ $o['email'] }}</small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <span class="stat-pill"><i class="fas fa-users me-1"></i>{{ $o['customers'] }} {{ __('messages.total_customers') }}</span>
                <span class="stat-pill-vip"><i class="fas fa-crown me-1"></i>{{ $o['vip'] }} VIP</span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="dashboard-card p-5 text-center text-muted">
            <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
            <p class="mb-0">No marketing officers found.</p>
        </div>
    </div>
    @endforelse
</div>

{{-- CUSTOMERS WITH ASSIGNMENTS --}}
<div class="dashboard-card mt-4">
    <div class="p-4 border-bottom">
        <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-muted"></i>{{ __('messages.customer_list') }}</h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>{{ __('messages.employee') }}</th>
                    <th>{{ __('messages.customer_type') }}</th>
                    <th>{{ __('messages.customer_status') }}</th>
                    <th>{{ __('messages.assigned_officer') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                <tr>
                    <td><strong>{{ $c->full_name }}</strong><br>
                        <small class="text-muted">{{ $c->email }}</small></td>
                    <td>
                        @if($c->customerType?->name === 'VIP')
                            <span class="badge rounded-pill" style="background:#7c3aed;">
                                <i class="fas fa-crown me-1"></i>VIP
                            </span>
                        @else
                            <span class="badge bg-secondary">{{ $c->customerType?->name ?? '—' }}</span>
                        @endif
                    </td>
                    <td><span class="badge bg-light text-dark border">{{ $c->customerStatus?->name ?? '—' }}</span></td>
                    <td>
                        @if($c->marketingOfficers->count())
                            @foreach($c->marketingOfficers as $mo)
                                <span class="badge bg-info text-dark me-1">{{ $mo->full_name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted small">{{ __('messages.no_officer_assigned') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">{{ __('messages.no_customers_found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ASSIGN_URL = "{{ route('marketing.assign') }}";
const CSRF       = "{{ csrf_token() }}";

$('#assignBtn').on('click', function() {
    const cid = $('#assignCustomer').val();
    const oid = $('#assignOfficer').val();
    if (!cid || !oid) { alert('Please select both a customer and an officer.'); return; }

    $.post(ASSIGN_URL, { customer_id: cid, officer_id: oid, _token: CSRF }, function(res) {
        $('#assignMsg').html(`<div class="alert alert-success border-0">${res.message}</div>`);
        setTimeout(() => location.reload(), 1500);
    }).fail(xhr => {
        $('#assignMsg').html(`<div class="alert alert-danger border-0">${xhr.responseJSON?.message || 'Error'}</div>`);
    });
});
</script>
@endpush
