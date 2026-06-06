@extends('layouts.home')
<!-- Include Tailwind CSS -->
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link href="{{ asset('pages/css/car-rental.css') }}" rel="stylesheet">
<link href="{{ asset('pages/css/list-your-car.css') }}" rel="stylesheet">


@section('content')
    {{-- Section Top BAnner --}}
    <section class="section_top_banner inner_banner"
        style="background-image:url({{ asset('img/about_page_banner_bg.png') }})">
        <div class="wrapper">
            <div class="title">Get Help</div>
            <div class="breadcrumbs">
                <a href="{{ route('home') }}" class="crumb">Home</a>
                <a href="javascript:void(0)" class="crumb">Help</a>
            </div>
        </div>
    </section>

    {{-- Get in Touch --}}
    {{-- <div class="container items-center max-w-screen-lg mx-auto my-10 px-10 py-8 bg-white border border-gray-300 rounded-lg  ">
        <p class="text-gray-600 mb-8">Fill out the form below to reach out to us.</p>
        <form class="get_in_touch_form" action="{{ route('reach.out') }}" method="POST">
            @csrf
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="name" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">Your
                        Name</label>
                    <input type="text" id="name" name="name" required
                        class="appearance-none block w-full shadow text-gray-700 border rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="email" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">Your
                        Email Address</label>
                    <input type="email" id="email" name="email" required
                        class="appearance-none block w-full shadow text-gray-700 border rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label for="number" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">Your
                        Phone Number</label>
                    <input type="text" id="number" name="phone" required
                        class="appearance-none block w-full shadow text-gray-700 border rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label for="message"
                        class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">Message</label>
                    <textarea name="message" id="message" required
                        class="appearance-none block w-full shadow text-gray-700 border rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"></textarea>
                </div>
            </div>
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Submit
                Now</button>
        </form>
    </div> --}}


    {{-- Faq  --}}
    <div id="faq" class="cr-1ruhzn7 e1co36xm0">
        <div class="cr-tfmm4m">
            <div class="cr-y4l0fa e1co36xm0">
                <div class="cr-4vbix6 e1co36xm0">
                    <h3 class="cr-1xgwuf2-st">Frequently
                        asked
                        questions</h3>
                </div>
                <div class="cr-19xclyh e1co36xm0">
                    <div height="50%" type="absolute" width="376px" color="brandSurfaceAccent01"
                        class="cr-19rom4n e17r0w2n3"></div>
                </div>
            </div>
            <div class="cr-12jzzgt e1co36xm0">
                <div class="cr-h2kq5s-FaqContainer e1t88edk0">
                    <div class="cr-dl73sy e1t88edk1">
                        <div data-accordion-component="Accordion" class="accordion">
                            <div data-accordion-component="AccordionItem" class="cr-qzawdj" data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item0" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item0" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">What are the requirements for renting a car?</h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item0" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">To rent a car, you'll need a valid driver's license,
                                            BVN, NIN, proof of address, and 2 references for verification.
                                            The minimum age for renting on Clutch is 18.</p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-qzawdj" data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item1" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item1" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">Can I rent a car for someone else?</h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item1" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">No, rentals are exclusively provided to individuals who
                                            request them directly through the Clutch platform.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-qzawdj" data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item2" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item2" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">Is returning the car with a full tank necessary?
                                            </h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item2" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">Yes, it's essential to return the car with a full tank
                                            if it was provided to you in that condition.
                                            The fuel level at the start of the rental sets the expectation for return.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-qzawdj" data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item3" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item3" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">Am I allowed to drive the rental car to another
                                                state?</h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item3" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">Rentals on the Clutch platform are restricted to use
                                            within the city of rental.</p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-qzawdj" data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item4" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item4" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">What should I do in case of an accident or car
                                                breakdown?</h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item4" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">Immediately notify Clutch and the host to initiate the
                                            resolution process.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div data-accordion-component="Accordion" class="accordion">
                            <div data-accordion-component="AccordionItem" class="cr-1mytivz"
                                data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item0" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item0" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st"> What should I do if the vehicle is in poor
                                                condition before pickup?</h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item0" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">You have the option to politely decline the rental
                                            request and, if possible, provide Clutch with photo evidence. Alternatively,
                                            you can choose from other available listings or request a refund.</p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-1mytivz"
                                data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item1" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item1" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">Can I get my car delivered to me?
                                            </h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item1" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">
                                            Yes, many
                                            hosts offer delivery to travel hubs like airports, train stations, and
                                            hotels, or to custom
                                            delivery locations. There are cars available on Clutch near hundreds of
                                            airports, or you can
                                            have your car delivered for pickup and return at your hotel or vacation
                                            rental to save time
                                            and hassle. Some hosts offer free delivery, while others set their own
                                            delivery fee.</p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-1mytivz"
                                data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item2" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item2" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">Is it necessary to clean the vehicle before
                                                drop-off?</h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item2" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">While not mandatory, it's a courteous gesture to clean
                                            the vehicle before returning it to ensure a pleasant experience for the next
                                            renter. </p>
                                    </div>
                                </div>
                            </div>
                            <div data-accordion-component="AccordionItem" class="cr-1mytivz"
                                data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item3" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item3" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-st">What are the cleaning and safety
                                                policies on Clutch?
                                            </h3>
                                            <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                    fill="none" viewBox="0 0 16 16" aria-hidden="true" class="cr-0"
                                                    role="img" version="1.1">
                                                    <path fill="#121214" fill-rule="evenodd"
                                                        d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                        clip-rule="evenodd"></path>
                                                </svg></div>
                                        </div>
                                    </div>
                                </div>
                                <div data-accordion-component="AccordionItemPanel" class="accordion__panel"
                                    aria-hidden="true" id="accordion__panel-item3" hidden="">
                                    <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-st"></span>
                                        <p class="cr-ztvh91-st">
                                            Under the
                                            enhanced cleaning policy, hosts are required to clean and disinfect their
                                            vehicles thoroughly
                                            before every trip, so you can feel safe and comfortable behind the wheel.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Phone --}}
    <div class="lyc-11h86xc e1co36xm0">
        <div color="surfaceAlert" class="lyc-e9c47y e17r0w2n1">
            <div class="lyc-6fy9xe">
                <div class="lyc-12hxesg e1co36xm0">
                    <h2 class="lyc-12d9uya-st">Still have questions?</h2>
                    <p class="lyc-1rqu7kg-st">
                        Our dedicated team is here to assist you with any inquiries regarding listing your car on
                        Clutch.
                        Reach out to our support team by calling the number below.
                    </p>
                    <a href="tel:+2349135033563" class="lyc-e7r866 e14ljqpv0">
                        <div class="lyc-10fyicu">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40px" height="40px" fill="none"
                                viewBox="0 0 48 48" aria-label="Safety &amp; support" class="lyc-0" role="img"
                                version="1.1">
                                <path fill="#CADCFF"
                                    d="M12.48 32.3V17.74a7.28 7.28 0 0 0 0 14.56ZM35.49 17.74V32.3a7.28 7.28 0 0 0 0-14.56ZM21.76 42.4h4.45c1.15 0 2.07-.93 2.07-2.07 0-1.14-.92-2.07-2.07-2.07h-4.45c-1.14 0-2.07.92-2.07 2.07 0 1.14.92 2.07 2.07 2.07Z">
                                </path>
                                <path fill="#336AEA" fill-rule="evenodd"
                                    d="M29.326 39.07A3.326 3.326 0 0 0 26.25 37H21.8c-1.83 0-3.32 1.5-3.32 3.33s1.49 3.32 3.32 3.32h4.46a3.315 3.315 0 0 0 3.068-2.08h.692c3.73 0 6.76-3.03 6.76-6.76V33.46c4.118-.607 7.28-4.163 7.28-8.439s-3.17-7.832-7.281-8.439a12.672 12.672 0 0 0-3.819-8.93C30.5 5.23 27.24 3.94 23.79 4c-6.721.127-12.218 5.719-12.499 12.58C7.175 17.182 4 20.74 4 25.02c0 4.695 3.823 8.523 8.517 8.53h.013a1.25 1.25 0 0 0 1.25-1.25V18.944c3.256-.23 7.712-1.375 10.025-4.35 1.128 1.56 3.315 3.33 7.545 4.046.07.01.14.02.21.02.6 0 1.13-.43 1.22-1.04.12-.68-.34-1.32-1.02-1.44-5.31-.898-6.408-3.613-6.616-4.413a8.155 8.155 0 0 0 .196-1.797 1.25 1.25 0 0 0-2.5 0c0 .466-.055.9-.156 1.301-.02.06-.037.12-.049.182-1.102 3.786-6.37 4.727-8.832 4.96.356-5.434 4.719-9.817 10.037-9.913 2.77-.06 5.39.99 7.37 2.93 1.98 1.95 3.07 4.55 3.07 7.32v18.06c0 2.35-1.91 4.26-4.26 4.26h-.694ZM6.5 25.02c0-2.892 2.056-5.32 4.78-5.9v11.8c-2.724-.58-4.78-3.008-4.78-5.9Zm30.28 5.9a6.04 6.04 0 0 0 4.78-5.9 6.04 6.04 0 0 0-4.78-5.9v11.8Zm-15.8 9.4c0-.44.37-.82.82-.82h4.45c.44 0 .82.38.82.82 0 .44-.37.82-.82.82H21.8c-.44 0-.82-.38-.82-.82Z"
                                    clip-rule="evenodd"></path>
                                <path fill="#336AEA"
                                    d="M15.53 25.19c.17.08.35.12.53.12.47 0 .92-.26 1.13-.73 0-.01.52-1.05 1.54-1.05.969 0 1.504.938 1.573 1.058l.007.012c.3.63 1.05.88 1.67.58.62-.3.88-1.05.58-1.67-.45-.92-1.76-2.47-3.83-2.47-2.08 0-3.37 1.57-3.8 2.49-.29.62-.02 1.37.6 1.66ZM26.2 25.19c.17.08.35.12.53.12.47 0 .92-.26 1.13-.73 0-.01.52-1.05 1.54-1.05.969 0 1.504.938 1.573 1.058l.007.012c.3.63 1.05.88 1.67.58.62-.3.88-1.05.58-1.67-.45-.92-1.76-2.47-3.83-2.47-2.08 0-3.37 1.57-3.8 2.49-.29.62-.02 1.37.6 1.66Z">
                                </path>
                            </svg>
                        </div>
                        <p class="lyc-1jyyicu-st"> (234) 913-503-3563 </p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- faq Script  --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const accordionItems = document.querySelectorAll('[data-accordion-component="AccordionItem"]');

            accordionItems.forEach(item => {
                const heading = item.querySelector('[data-accordion-component="AccordionItemHeading"]');
                const panel = item.querySelector('[data-accordion-component="AccordionItemPanel"]');

                heading.addEventListener("click", function() {
                    const isOpen = item.getAttribute("aria-expanded") === "true";
                    accordionItems.forEach(otherItem => {
                        otherItem.setAttribute("aria-expanded", "false");
                        otherItem.querySelector(
                                '[data-accordion-component="AccordionItemPanel"]')
                            .setAttribute("hidden", "");
                    });
                    item.setAttribute("aria-expanded", !isOpen);
                    panel.toggleAttribute("hidden");
                });
            });
        });
    </script>



    {{-- Section Footer --}}
    <section class="section_footer">
        @include('partials.footer')
    </section>

    @if (session('status'))
        <script>
            window.addEventListener('load', function() {
                notifier.success('{{ session('status') }}')
            });
        </script>
    @endif
@endsection
