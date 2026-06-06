@extends('layouts.owner')

@section('content')
    <style>
        .page.dashboard.owner.create_listing {
            padding: 2rem;
        }

        .loading-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: max-content;

            display: flex;
            align-items: center;
            font-size: 5vw;
        }

        .loading {
            width: 5vw;
            height: 5vw;
            border: 5px solid #336AEA;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            position: relative;
            z-index: 2;
            margin-right: 3rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <article class="listing-article ss">
        <div class="container-fluid">
            <form class="row align-items-start justify-content-between" id="html_area"
                action="{{ route('owner.listing.create') }}" method="post" enctype="multipart/form-data">



            </form>
            <input type="hidden" name="current_step" id="current_step" value="0" autocomplete="off">


            <script>
                var safeRedirect = false;
                var listing_id = 0;
                var form_data = [];
                var last_html = '';
                var pseudo_step = 0;

                window.addEventListener('DOMContentLoaded', () => {
                    update_form(0);
                    if (!notifier) {
                        notifier = new AWN({});
                    }
                });

                function Step() {
                    return document.querySelector('#listing_step') ? parseInt(document.querySelector('#listing_step').value) : 0;
                }

                function loading(status) {
                    if (status) {
                        document.querySelector('#html_area').innerHTML =
                            `<div class="loading-container"><div class="loading"></div><span>Loading</span></div>`;
                        // document.querySelector('#html_area').classList.add('loading');
                    } else {
                        // document.querySelector('#html_area').classList.remove('loading');
                    }
                }

                function update_form(step = null) {
                    if (step == -1) {
                        load_step(Step() - 1);
                        console.log('Update Form IF ' + step);
                        return;
                    } else if (step != null) {
                        load_step(step);
                        console.log('Update Form ELSE ' + step);
                        return;
                    }

                    submit_listing_data();
                }

                function pay_via_card() {
                    submit_listing_data({
                        payment_method: 'paystack'
                    });
                }

                function go_to_step(s) {
                    update_form(s);
                }

                function load_step(step) {
                    pseudo_step = step;

                    loading(1);
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: '{{ route('owner.listing.part') }}',
                        data: {
                            'step': step,
                            'listing_id': listing_id
                        },
                        success: function(response) {
                            console.log(response);
                            $('#html_area').html(response.html);
                            last_html = response.html;
                            loading(0);
                        },
                        error: function(error) {
                            console.error(error);
                        },
                    });
                }

                function submit_listing_data(data = {}) {


                    var fieldsToValidate = [{
                            id: '#reg_no',
                            errorMessageId: '#reg_error',
                            errorMessage: 'Registration Number Required.'
                        },
                        {
                            id: '#make',
                            errorMessageId: '#make_error',
                            errorMessage: 'Make Required.'
                        },
                        {
                            id: '#model',
                            errorMessageId: '#model_error',
                            errorMessage: 'Model Required.'
                        },
                        {
                            id: '#year',
                            errorMessageId: '#year_error',
                            errorMessage: 'Year Required.'
                        },
                        {
                            id: '#color',
                            errorMessageId: '#color_error',
                            errorMessage: 'Color Required.'
                        },
                        {
                            id: '#fuel',
                            errorMessageId: '#fuel_error',
                            errorMessage: 'Fuel Required.'
                        },
                    ];

                    for (let field of fieldsToValidate) {
                        let inputField = document.querySelector(field.id);
                        if (inputField && inputField.value.trim() === '') {
                            $(field.errorMessageId).text(field.errorMessage);
                            notifier.alert(field.errorMessage);
                            return; // Abort form submission
                        } else {
                            $(field.errorMessageId).text('');
                        }
                    }

                    var form = document.querySelector('#html_area');
                    var formData = new FormData(form);
                    formData.set('step', Step());
                    formData.append('listing_id', listing_id);
                    for (let i in data) {
                        formData.append(i, data[i]);
                    }

                    loading(1);
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        }
                    });

                    // Make sure the other steps were completed
                    // console.log([listing_id, Step()]);
                    if (listing_id == 0 && (Step() == 5 || pseudo_step == 5)) {
                        notifier.alert("Please provide all details on all steps. You just skipped to last one.");
                        $('#html_area').html(last_html);
                        return;
                    }
                    $.ajax({
                        type: "POST",
                        url: '{{ route('owner.listing.create') }}',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response.step);
                            pseudo_step = Step();

                            if (response.redirect && response.redirect != '') {
                                safeRedirect = true;
                                if (response.wait) {
                                    notifier.success(response.msg);
                                    setTimeout(() => {
                                        window.location = response.redirect;
                                    }, 5000);

                                } else {
                                    window.location = response.redirect;
                                }
                            } else {
                                if (response.html) {
                                    $('#html_area').html(response.html);
                                    last_html = response.html;
                                } else {
                                    $('#html_area').html(last_html);
                                }
                                listing_id = response.listing_id;
                                loading(0);
                            }
                            if (response.emsg) {
                                notifier.alert(response.emsg);
                            }
                        },
                        error: function(error) {
                            console.error(error);
                            notifier.alert(JSON.parse(error.error().responseText).message);
                            $('#html_area').html(last_html);
                            loading(0);
                        },
                    });
                }

                function dailyPrice() {
                    var price = $('#daily-price').val();
                    var curr = $('#currency').val();
                    price = price ? price : 0;
                    $('.daily-text').text(`Earn ${curr} ${price} daily`);
                    $('.week-text').text(`Earn ${curr} ${price * 7} weekly`);
                    $('.month-text').text(`Earn ${curr} ${price * 30} monthly`);

                }

                function get_models() {
                    var brand = $('#make').val();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: '{{ route('owner.listing.models') }}',
                        data: {
                            'brand': brand
                        },
                        success: function(response) {
                            if (response.models) {
                                $('#model').empty();
                                $('#model').append(`<option value="">Select Model</option>`);
                                response.models.forEach((item) => {
                                    $('#model').append(`<option value="${item.name}">${item.name}</option>`)
                                });
                            }
                        },
                        error: function(error) {
                            console.error(error);
                        },
                    });
                }

                // Intercept page navigation with the beforeunload event
                window.addEventListener('beforeunload', function(e) {
                    if (safeRedirect) {
                        return;
                    }
                    e.preventDefault();
                    const confirmationMessage =
                        'Listing is incomplete and will be deleted. Are you sure you want to leave the page?';
                    e.returnValue = confirmationMessage;
                });
            </script>

        </div>


    </article>
@endsection
