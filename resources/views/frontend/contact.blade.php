@extends('layouts.commonlayout')
@section('title', 'Contact Us')
@section('content')
<div class="container mt-lg-4" id="contact_us_page" style="font-family: var(--third);">
    <div class="row">
        <div class="col-md-4">
            <div class="contact-info-page">
                <span class="iconify-icon contact_icon"><iconify-icon icon="mdi:map-marker"></iconify-icon></span>
                <p>{{ $editSetting->site_address }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="contact-info-page">
                <span class="iconify-icon contact_icon"><iconify-icon icon="mdi:phone"></iconify-icon></span>
                <p>{{ $editSetting->site_phone }}<br>01730-026240 | 01534-812877<br>01946-387916 | 01521-333355</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="contact-info-page">
                <span class="iconify-icon contact_icon"><iconify-icon icon="mdi:email"></iconify-icon></span>
                <p>{{ $editSetting->site_email }}</p>
            </div>
        </div>
    </div>

    <div id="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9001385816!2d90.38838941445585!3d23.75087679459244!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b854e2f598c5%3A0xb37b46f9d43ec2d0!2sBashundhara%20City%20Shopping%20Complex!5e0!3m2!1sen!2sbd!4v1584871977926!5m2!1sen!2sbd" width="100%" height="300" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>

    <div class="contact-form">
        <h5 class="text-center">GET IN TOUCH</h5>
        <form>
            <div class="form-group">
                <label for="subject">Subject</label>
                <select class="form-control" id="subject">
                    <option>Customer Service</option>
                    <option>Technical Support</option>
                    <option>General Inquiry</option>
                </select>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" class="form-control" id="email" placeholder="you@email.com">
            </div>
            <div class="form-group">
                <div class="form-label-inline">
                    <label for="attachment">Attachment</label>
                    <small>(optional)</small>
                </div>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="attachment">
                    <label class="custom-file-label" for="attachment">No file chosen</label>
                </div>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea class="form-control" id="message" rows="5" placeholder="How can we help?"></textarea>
            </div>
            <button type="submit" class="btn btn-send">SEND</button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('.custom-file-input').on('change', function() {
            var fileName = $(this).val().split('\\').pop();
            $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
        });
    });
</script>
@endpush