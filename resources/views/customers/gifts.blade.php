@extends('layouts.app')

@section('title', __('messages.gifts_title'))

@section('content')
<style>
    .hero-section { background:linear-gradient(135deg,#7c3aed 0%,#db2777 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); margin-bottom:20px; }
    .offer-card { border:none; border-radius:15px; padding:22px; background: linear-gradient(135deg,#faf5ff,#fff); border-left:4px solid #7c3aed; box-shadow:0 4px 12px rgba(0,0,0,.05); transition:.3s; cursor:pointer; }
    .offer-card:hover { transform:translateY(-3px); border-left-color:#db2777; }
    .offer-card.selected { border-left-color:#db2777; background:linear-gradient(135deg,#fdf2f8,#faf5ff); box-shadow:0 6px 20px rgba(219,39,119,.15); }
    .vip-badge { background:linear-gradient(135deg,#7c3aed,#db2777); color:#fff; border-radius:20px; padding:3px 12px; font-size:.75rem; font-weight:700; }
    .btn-brand { background:#7c3aed; color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#6d28d9; color:#fff; transform:translateY(-2px); }
    .customer-row:hover { background:#faf5ff; }
</style>

{{-- HERO --}}
<div class="hero-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1"><i class="fas fa-gift me-2"></i>{{ __('messages.gifts_title') }}</h3>
            <p class="mb-0 opacity-75">{{ __('messages.gifts_subtitle') }}</p>
        </div>
        <a href="{{ route('marketing.index') }}" class="btn btn-light fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> {{ __('messages.marketing_title') }}
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 mb-4">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="row g-4">

    {{-- LEFT: Offers catalog --}}
    <div class="col-lg-5">
        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
            <i class="fas fa-tags me-1"></i> {{ __('messages.offer_name') }} Catalog
        </h6>
        <div id="offersList">
            @forelse($offers as $offer)
            <div class="offer-card mb-3" id="offer-{{ $offer->id }}"
                 onclick="selectOffer({{ $offer->id }}, '{{ addslashes($offer->name) }}')">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $offer->name }}</h6>
                        <p class="text-muted small mb-2">{{ $offer->details }}</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            {{ $offer->end_date ? $offer->end_date->format('d M Y') : 'Ongoing' }}
                        </small>
                    </div>
                    <i class="fas fa-check-circle fa-lg text-success offer-check-{{ $offer->id }}" style="display:none;"></i>
                </div>
            </div>
            @empty
            <div class="dashboard-card p-4 text-center text-muted">
                <i class="fas fa-inbox fa-2x mb-2 opacity-25 d-block"></i>No offers available.
            </div>
            @endforelse
        </div>
    </div>

    {{-- RIGHT: VIP customers --}}
    <div class="col-lg-7">
        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
            <i class="fas fa-crown me-1"></i> {{ __('messages.vip_customers') }}
        </h6>

        <div class="dashboard-card mb-3 p-3" id="selectedOfferBar" style="display:none; background:linear-gradient(135deg,#fdf2f8,#faf5ff); border:2px solid #7c3aed;">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-gift text-purple" style="color:#7c3aed;"></i>
                <span class="fw-semibold">Sending: <strong id="selectedOfferName"></strong></span>
                <button onclick="clearOffer()" class="btn btn-sm btn-outline-secondary ms-auto">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.employee') }}</th>
                            <th>{{ __('messages.gifts_sent') }}</th>
                            <th>{{ __('messages.assigned_officer') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vipCustomers as $c)
                        <tr class="customer-row">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:38px;height:38px;background:linear-gradient(135deg,#7c3aed,#db2777);color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
                                        {{ strtoupper(substr($c->first_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $c->full_name }}</strong>
                                        <span class="vip-badge ms-1"><i class="fas fa-crown me-1"></i>VIP</span>
                                        <br><small class="text-muted">{{ $c->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $c->offers->count() }} {{ __('messages.gifts_sent') }}
                                </span>
                            </td>
                            <td>
                                @foreach($c->marketingOfficers->take(2) as $mo)
                                    <span class="badge bg-info text-dark me-1">{{ $mo->full_name }}</span>
                                @endforeach
                                @if(!$c->marketingOfficers->count())
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-brand btn-send-gift"
                                        data-customer-id="{{ $c->id }}"
                                        data-customer-name="{{ $c->full_name }}">
                                    <i class="fas fa-paper-plane me-1"></i>{{ __('messages.send_gift') }}
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">
                            <i class="fas fa-crown fa-2x mb-2 d-block opacity-25"></i>
                            {{ __('messages.no_vip_customers') }}
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="giftMsg" class="mt-3"></div>
@endsection

@push('scripts')
<script>
const SEND_URL = "{{ route('marketing.gifts.send') }}";
const CSRF     = "{{ csrf_token() }}";
let selectedOfferId   = null;
let selectedOfferName = '';

function selectOffer(id, name) {
    // Deselect previous
    if (selectedOfferId) {
        $(`#offer-${selectedOfferId}`).removeClass('selected');
        $(`.offer-check-${selectedOfferId}`).hide();
    }
    selectedOfferId   = id;
    selectedOfferName = name;
    $(`#offer-${id}`).addClass('selected');
    $(`.offer-check-${id}`).show();
    $('#selectedOfferName').text(name);
    $('#selectedOfferBar').slideDown(200);
}

function clearOffer() {
    if (selectedOfferId) {
        $(`#offer-${selectedOfferId}`).removeClass('selected');
        $(`.offer-check-${selectedOfferId}`).hide();
    }
    selectedOfferId   = null;
    selectedOfferName = '';
    $('#selectedOfferBar').slideUp(200);
}

$(document).on('click', '.btn-send-gift', function() {
    if (!selectedOfferId) {
        alert('Please select an offer from the left panel first.');
        return;
    }
    const cid  = $(this).data('customer-id');
    const name = $(this).data('customer-name');
    if (!confirm(`Send "${selectedOfferName}" to ${name}?`)) return;

    $.post(SEND_URL, { customer_id: cid, offer_id: selectedOfferId, _token: CSRF }, function(res) {
        $('#giftMsg').html(`<div class="alert alert-success border-0">${res.message}</div>`);
        setTimeout(() => location.reload(), 1500);
    }).fail(xhr => {
        $('#giftMsg').html(`<div class="alert alert-danger border-0">${xhr.responseJSON?.message || 'Error'}</div>`);
    });
});
</script>
@endpush
