@extends('layouts.app')

@section('content')
    <!-- contact  -->
    <div class="container-fluid">
        <div class="fw-bold" style="text-shadow: 1px 1px 2px #fff;">
            <div class="row my-4">
                <div class="col-md-5  offset-md-1">
                    <div class="  ">
                        <span class="">Myanmar:</span>
                        <span class="">{{ $contact->address }}</span>
                    </div>
                </div>
            </div>
            <div class="row my-4">
                <div class="col-md-5 offset-md-1">
                    <div class="  ">
                        <span class="">Contact: </span>
                        <span class="">{{ $contact->phone }}</span>
                    </div>
                </div>
            </div>

            <div class="row my-4">
                <div class="col-md-5 offset-md-1">
                    <div class="  ">
                        <span class="">G-mail:</span>
                        <span class="">{{ $contact->gmail }}</span>
                    </div>
                </div>
            </div>

            <div class="row my-4">
                <div class="col-md-5 offset-md-1">
                    <div class="  ">
                        <span class="">E-mail: </span>
                        <span class="">{{ $contact->email }}</span>
                    </div>
                </div>
            </div>

            <div class=" row ">
                <div class="col-md-5 offset-md-1">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3817.5411092749564!2d96.1595366752876!3d16.89858008390756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c193fcbd87d555%3A0x68dace16a2830641!2sTHAYA%20ENGINEERING%20CO.%2C%20LTD!5e0!3m2!1sen!2smm!4v1681629418779!5m2!1sen!2smm"
                        class=" thaya-map" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js')
    <script type="module" src="{{ asset('assets/js/contact.js') }}"></script>
@endsection
