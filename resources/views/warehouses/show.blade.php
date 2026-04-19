@extends('layouts.app')
@section('title', $warehouse->name)

@section('content')
<style>
    :root { --wh-blue:#0f766e; }
    .hero-section { background:linear-gradient(135deg,#0f766e 0%,#0369a1 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); margin-bottom:20px; }
    .detail-row { display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid #f1f5f9; }
    .detail-row:last-child { border-bottom:none; }
    .detail-icon { width:32px; height:32px; border-radius:8px; background:#f0fdfa; color:var(--wh-blue); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .btn-brand { background:var(--wh-blue); color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#0c4a6e; color:#fff; }
</style>

{{-- HERO --}}
<div class="hero-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('warehouses.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> {{ __('messages.back') }}
            </a>
            <div>
                <h3 class="mb-1"><i class="fas fa-warehouse me-2"></i>{{ $warehouse->name }}</h3>
                <p class="mb-0 opacity-75">{{ $warehouse->city }} @if($warehouse->address)· {{ $warehouse->address }}@endif</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('warehouses.edit', $warehouse->id) }}" class="btn btn-light">
                <i class="fas fa-edit me-1"></i>{{ __('messages.edit') }}
            </a>
            @if($warehouse->brochure)
            <a href="{{ route('warehouses.brochure', $warehouse->id) }}" class="btn btn-outline-light">
                <i class="fas fa-file-download me-1"></i>{{ __('messages.download') }}
            </a>
            @endif
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 mb-4">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="row g-4">

    {{-- Left: Warehouse info --}}
    <div class="col-lg-5">
        <div class="dashboard-card p-4">
            <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem; letter-spacing:.05em;">
                <i class="fas fa-info-circle me-2" style="color:var(--wh-blue);"></i>{{ __('messages.warehouse_info') }}
            </h6>
            <div class="detail-row">
                <div class="detail-icon"><i class="fas fa-warehouse"></i></div>
                <div><small class="text-muted d-block">{{ __('messages.warehouse_name') }}</small><strong>{{ $warehouse->name }}</strong></div>
            </div>
            <div class="detail-row">
                <div class="detail-icon"><i class="fas fa-city"></i></div>
                <div><small class="text-muted d-block">{{ __('messages.city') }}</small>{{ $warehouse->city ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div><small class="text-muted d-block">{{ __('messages.address') }}</small>{{ $warehouse->address ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-icon"><i class="fas fa-phone"></i></div>
                <div><small class="text-muted d-block">{{ __('messages.phone') }}</small>{{ $warehouse->phone ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-icon"><i class="fas fa-user-tie"></i></div>
                <div><small class="text-muted d-block">{{ __('messages.manager') }}</small>{{ $warehouse->manager?->full_name ?? '—' }}</div>
            </div>
        </div>

        {{-- Assign Staff --}}
        <div class="dashboard-card p-4">
            <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
                <i class="fas fa-user-plus me-2" style="color:var(--wh-blue);"></i>{{ __('messages.assign_staff') }}
            </h6>
            <div class="d-flex gap-2">
                <select id="staffSelect" class="form-select">
                    <option value="">{{ __('messages.select_employee') }}</option>
                    @foreach($availableStaff as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                    @endforeach
                </select>
                <button id="assignStaffBtn" class="btn btn-brand px-3">
                    <i class="fas fa-link"></i>
                </button>
            </div>
            <div id="assignStaffMsg" class="mt-2"></div>

            {{-- Current staff --}}
            <div class="mt-3">
                @forelse($warehouse->staff as $emp)
                    <span class="badge bg-info text-dark me-1 mb-1">{{ $emp->full_name }}</span>
                @empty
                    <span class="text-muted small">{{ __('messages.no_staff_assigned') }}</span>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right: Stores & Products --}}
    <div class="col-lg-7">

        {{-- Link a Store --}}
        <div class="dashboard-card p-4">
            <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
                <i class="fas fa-store me-2" style="color:var(--wh-blue);"></i>{{ __('messages.stores') }}
            </h6>
            <div class="d-flex gap-2 mb-3">
                <select id="storeSelect" class="form-select">
                    <option value="">{{ __('messages.select_store_to_link') }}</option>
                    @foreach($availableStores as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} @if($s->city)({{ $s->city }})@endif</option>
                    @endforeach
                </select>
                <button id="linkStoreBtn" class="btn btn-brand px-3">
                    <i class="fas fa-link"></i>
                </button>
            </div>
            <div id="linkStoreMsg" class="mb-2"></div>
            <div class="d-flex flex-wrap gap-2">
                @forelse($warehouse->stores as $s)
                    <span class="badge bg-success px-3 py-2" style="font-size:.8rem;">
                        <i class="fas fa-store me-1"></i>{{ $s->name }}
                    </span>
                @empty
                    <span class="text-muted small">{{ __('messages.no_stores_found') }}</span>
                @endforelse
            </div>
        </div>

        {{-- Products stored --}}
        <div class="dashboard-card p-4">
            <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
                <i class="fas fa-boxes me-2" style="color:var(--wh-blue);"></i>{{ __('messages.products') }}
                <span class="badge rounded-pill ms-2" style="background:#0f766e; font-size:.7rem;">{{ $warehouse->products->count() }}</span>
            </h6>
            @forelse($warehouse->products as $p)
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <div>
                        <strong class="small">{{ $p->name }}</strong>
                        @if($p->price)
                            <span class="badge bg-light text-dark border ms-2">{{ number_format($p->price) }}</span>
                        @endif
                    </div>
                    <a href="{{ route('products.show', $p->id) }}" class="btn btn-sm btn-outline-secondary px-2">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            @empty
                <p class="text-muted small mb-0">{{ __('messages.no_products_available') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ASSIGN_URL = "{{ route('warehouses.assign', $warehouse->id) }}";
const LINK_URL   = "{{ route('warehouses.linkStore', $warehouse->id) }}";
const CSRF       = "{{ csrf_token() }}";

$('#assignStaffBtn').on('click', function() {
    const eid = $('#staffSelect').val();
    if (!eid) return;
    $.post(ASSIGN_URL, { employee_id: eid, _token: CSRF }, function(res) {
        $('#assignStaffMsg').html(`<div class="alert alert-success border-0 py-2 small">${res.message}</div>`);
        setTimeout(() => location.reload(), 1200);
    }).fail(xhr => {
        $('#assignStaffMsg').html(`<div class="alert alert-danger border-0 py-2 small">${xhr.responseJSON?.message || 'Error'}</div>`);
    });
});

$('#linkStoreBtn').on('click', function() {
    const sid = $('#storeSelect').val();
    if (!sid) return;
    $.post(LINK_URL, { store_id: sid, _token: CSRF }, function(res) {
        $('#linkStoreMsg').html(`<div class="alert alert-success border-0 py-2 small">${res.message}</div>`);
        setTimeout(() => location.reload(), 1200);
    }).fail(xhr => {
        $('#linkStoreMsg').html(`<div class="alert alert-danger border-0 py-2 small">${xhr.responseJSON?.message || 'Error'}</div>`);
    });
});
</script>
@endpush
