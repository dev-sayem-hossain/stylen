@extends('layouts.backendlayout')
@section('title', 'PaymentSetting')
@section('backend')
<div class="container-fluid mt-2">
    <div class="card">
        <div class="card-header">
            <h5>Payment Setting</h5>
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Payment Method -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">Payment Method</div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-lg-6">
                                    <div class="form-group mb-2 d-flex">
                                        <label>Cash On Delivery</label>
                                        <div class="form-check form-switch ms-2">
                                            <input class="form-check-input ajax-toggle"
                                                data-key="cod" type="checkbox"
                                                {{ $setting?->cod === 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-2 d-flex">
                                        <label>Bkash Payment</label>
                                        <div class="form-check form-switch ms-2">
                                            <input class="form-check-input ajax-toggle"
                                                data-key="bkash" type="checkbox"
                                                {{ $setting?->bkash === 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-2 d-flex">
                                <label>Nagad Payment</label>
                                <div class="form-check form-switch ms-2">
                                    <input class="form-check-input ajax-toggle"
                                        data-key="nagad" type="checkbox"
                                        {{ $setting?->nagad === 1 ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Settings -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">Delivery Settings</div>
                        <div class="card-body">
                            <!-- Inside Dhaka -->
                            <div class="mb-2">
                                <div class="form-group mb-2 d-flex">
                                    <label>Delivery Fee Inside Dhaka</label>
                                    <div class="form-check form-switch ms-2">
                                        <input type="checkbox"
                                            class="form-check-input toggle-delivery-status"
                                            data-type="inside"
                                            {{ $setting?->delivery_fee_inside_dhaka_status ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div id="inside-fee-input" style="{{ $setting?->delivery_fee_inside_dhaka_status ? '' : 'display:none;' }}">
                                    <input type="text" class="form-control ajax-input"
                                        data-key="delivery_fee_inside_dhaka"
                                        value="{{ $setting?->delivery_fee_inside_dhaka }}"
                                        placeholder="Delivery Fee Inside Dhaka Charge">
                                </div>
                            </div>

                            <!-- Outside Dhaka -->
                            <div class="mb-2">
                                <div class="form-group mb-2 d-flex">
                                    <label>Delivery Fee Outside Dhaka</label>
                                    <div class="form-check form-switch ms-2">
                                        <input type="checkbox"
                                            class="form-check-input toggle-delivery-status"
                                            data-type="outside"
                                            {{ $setting?->delivery_fee_outside_dhaka_status ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div id="outside-fee-input" style="{{ $setting?->delivery_fee_outside_dhaka_status ? '' : 'display:none;' }}">
                                    <input type="text" class="form-control ajax-input"
                                        data-key="delivery_fee_outside_dhaka"
                                        value="{{ $setting?->delivery_fee_outside_dhaka }}"
                                        placeholder="Delivery Fee Outside Dhaka Charge">
                                </div>
                            </div>

                            <!-- Sub Urban -->
                            <div class="mb-2">
                                <div class="form-group mb-2 d-flex">
                                    <label>Delivery Fee Dhaka Sub Urban</label>
                                    <div class="form-check form-switch ms-2">
                                        <input type="checkbox"
                                            class="form-check-input toggle-delivery-status"
                                            data-type="sub_urban"
                                            {{ $setting?->delivery_fee_dhaka_sub_urban_status ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div id="sub-urban-fee-input" style="{{ $setting?->delivery_fee_dhaka_sub_urban_status ? '' : 'display:none;' }}">
                                    <input type="text" class="form-control ajax-input"
                                        data-key="delivery_fee_dhaka_sub_urban"
                                        value="{{ $setting?->delivery_fee_dhaka_sub_urban }}"
                                        placeholder="Delivery Fee Dhaka Sub Urban Charge">
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- /.col -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Toggle delivery status (checkbox)
        $('.toggle-delivery-status').on('change', function () {
            let type = $(this).data('type');
            let status = $(this).is(':checked') ? 1 : 0;

            // Toggle input visibility
            if (type === 'inside') {
                $('#inside-fee-input').toggle(status === 1);
            } else if (type === 'outside') {
                $('#outside-fee-input').toggle(status === 1);
            } else if (type === 'sub_urban') {
                $('#sub-urban-fee-input').toggle(status === 1);
            }

            // Send AJAX
            sendAjaxUpdate({
                type: type,
                status: status,
                mode: 'delivery_status'
            });
        });

        // Generic toggle switches (COD, Bkash, Nagad)
        $('.ajax-toggle').on('change', function () {
            const key = $(this).data('key');
            const value = $(this).is(':checked') ? 1 : 0;

            sendAjaxUpdate({
                key: key,
                value: value,
                mode: 'general'
            });
        });

        // Generic input change for delivery fee values
        $('.ajax-input').on('change', function () {
            const key = $(this).data('key');
            const value = $(this).val();

            sendAjaxUpdate({
                key: key,
                value: value,
                mode: 'general'
            });
        });

        function sendAjaxUpdate(data) {
            $.ajax({
                url: "{{ route('payment.settings.ajaxUpdate') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    ...data
                },
                success: function (res) {
                    console.log(res.message);
                },
                error: function () {
                    alert('Update failed!');
                }
            });
        }
    });
</script>
@endpush
