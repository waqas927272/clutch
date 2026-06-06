@extends('layouts.home')
<link href="{{ asset('pages/css/car-rental.css') }}" rel="stylesheet">

@section('content')
    <div class="cr">

        <div class="cr-1vjm9f7 e1r8bhnq0">
            <div class="cr-1571sae e1r8bhnq1"></div>
            <div class="cr-wk8wjh" data-testid="row">
                <div class="cr-1ogzyj4 e1r8bhnq2">
                    {{-- <form autocomplete="off" data-testid="searchForm" class="cr-15kw95v e12mhfs0"><input
                         type="hidden" value="disableAutocomplete">
                     <div class="cr-hb0m1i ei9cbun0">
                         <div class="cr-2em2rp-st">Where</div>
                         <div class="cr-k008qs ei9cbun1">
                             <div role="combobox" aria-expanded="false" aria-haspopup="listbox"
                                 aria-labelledby="searchFormLocationTypeahead-label" class="cr-1xm32e0"><label
                                     for="searchFormLocationTypeahead-input" id="searchFormLocationTypeahead-label"
                                     class="cr-225x9j">City, airport, address or hotel</label>
                                 <div class="cr-jcfqo1 ehf4fnn0"><input class="cr-13f4zwe-st"
                                         aria-autocomplete="list" aria-labelledby="searchFormLocationTypeahead-label"
                                         autocomplete="off" id="searchFormLocationTypeahead-input" data-1p-ignore="true"
                                         placeholder="City, airport, address or hotel" data-testid="searchInput"
                                         value=""></div>
                                 <ul data-testid="suggestionList" role="listbox"
                                     aria-labelledby="searchFormLocationTypeahead-label"
                                     id="searchFormLocationTypeahead-menu" class="cr-ly0tkq"></ul>
                             </div>
                         </div>
                     </div>
                     <div class="cr-h7lakf ei9cbun0">
                         <div class="rangeDateTimePickerContainer cr-ywn8mb e1yuyo710">
                             <div>
                                 <div class="cr-1rbuq68 e1yuyo711">
                                     <div class="cr-129hskb e1yuyo712">
                                         <div class="cr-2em2rp-st">From</div>
                                         <div class="cr-jxiaws e1yuyo713">
                                             <div class="DateInput searchFormRangeDateTimePicker-dateInput"><input
                                                     class="cr-7c29bd-st DateInput_input needsclick"
                                                     aria-label="Add dates" autocomplete="off"
                                                     id="searchFormRangeDateTimePicker-dateRangePicker"
                                                     name="searchFormRangeDateTimePicker-dateRangePicker"
                                                     placeholder="Add dates" type="text" value="">
                                                 <div class="DateInput_displayText DateInput_displayText__has-input">Add
                                                     dates</div><svg xmlns="http://www.w3.org/2000/svg" width="16px"
                                                     height="16px" fill="none" viewBox="0 0 16 16"
                                                     class="DateInput_icon cr-1o6k71p" role="img"
                                                     version="1.1">
                                                     <path fill="#121214" fill-rule="evenodd"
                                                         d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                         clip-rule="evenodd"></path>
                                                 </svg>
                                             </div><select aria-label="Start time"
                                                 id="searchFormRangeDateTimePicker-startTime"
                                                 class="cr-tcu3yz e1yuyo714">
                                                 <option value="600">Add time</option>
                                             </select><svg xmlns="http://www.w3.org/2000/svg" width="16px"
                                                 height="16px" fill="none" viewBox="0 0 16 16"
                                                 class="DateInput_icon cr-1o6k71p" role="img" version="1.1">
                                                 <path fill="#121214" fill-rule="evenodd"
                                                     d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                     clip-rule="evenodd"></path>
                                             </svg>
                                         </div>
                                     </div>
                                     <div class="cr-129hskb e1yuyo712">
                                         <div class="cr-2em2rp-st">Until</div>
                                         <div class="cr-jxiaws e1yuyo713">
                                             <div class="DateInput searchFormRangeDateTimePicker-dateInput"><input
                                                     class="cr-7c29bd-st DateInput_input needsclick"
                                                     aria-label="Add dates" autocomplete="off"
                                                     id="searchFormRangeDateTimePicker-dateRangePicker-endDate"
                                                     name="searchFormRangeDateTimePicker-dateRangePicker-endDate"
                                                     placeholder="Add dates" type="text" value="">
                                                 <div class="DateInput_displayText DateInput_displayText__has-input">Add
                                                     dates</div><svg xmlns="http://www.w3.org/2000/svg" width="16px"
                                                     height="16px" fill="none" viewBox="0 0 16 16"
                                                     class="DateInput_icon cr-1o6k71p" role="img"
                                                     version="1.1">
                                                     <path fill="#121214" fill-rule="evenodd"
                                                         d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                         clip-rule="evenodd"></path>
                                                 </svg>
                                             </div><select aria-label="End time"
                                                 id="searchFormRangeDateTimePicker-endTime"
                                                 class="cr-tcu3yz e1yuyo714">
                                                 <option value="600">Add time</option>
                                             </select><svg xmlns="http://www.w3.org/2000/svg" width="16px"
                                                 height="16px" fill="none" viewBox="0 0 16 16"
                                                 class="DateInput_icon cr-1o6k71p" role="img"
                                                 version="1.1">
                                                 <path fill="#121214" fill-rule="evenodd"
                                                     d="M14 5.614a.75.75 0 0 1-.245.555l-5.25 4.773a.754.754 0 0 1-1.01 0l-5.25-4.773a.75.75 0 0 1 1.01-1.11L8 9.373l4.745-4.314A.75.75 0 0 1 14 5.614Z"
                                                     clip-rule="evenodd"></path>
                                             </svg>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div><button type="submit" class="cr-1em5ifb efl32yx0"><span id="searchIconLabel"
                             class="cr-acfvrj efl32yx1">Search for cars</span><span
                             class="cr-1wclmit efl32yx2"><svg xmlns="http://www.w3.org/2000/svg"
                                 width="24px" height="24px" fill="none" viewBox="0 0 24 24"
                                 aria-labelledby="searchIconLabel" class="cr-1iuz9hb" role="img"
                                 version="1.1">
                                 <path fill="#121214"
                                     d="M20.75 21.52a.62.62 0 0 1-.44-.18l-6.11-6.11a.627.627 0 0 1-.18-.45c0-.17.07-.33.19-.45l.08-.07c2.51-2.51 2.51-6.61-.01-9.12-2.52-2.52-6.62-2.52-9.13 0-2.52 2.52-2.52 6.62 0 9.13a6.471 6.471 0 0 0 6.29 1.66c.34-.09.68.1.77.44.09.33-.1.68-.44.77-2.67.74-5.55-.02-7.51-1.98-3-3.01-3-7.9 0-10.9s7.9-3.01 10.9 0c2.88 2.88 3 7.5.35 10.52l5.68 5.68c.24.24.24.64 0 .88a.62.62 0 0 1-.44.18Z">
                                 </path>
                             </svg></span></button>
                 </form> --}}
                </div>
            </div>
        </div>
        {{-- How Clutch works --}}

        <div class="cr-12a5fod e1co36xm0">
            <div class="cr-17mzk5d e1co36xm0">
                <p class="cr-29kqj6-st">How Clutch works</p>
            </div>
            <div height="50%" type="absolute" width="680px" color="brandSurfaceAccent01" class="cr-2nc06n e17r0w2n3">
            </div>
        </div>

        <div class="cr-1yvbkbg e1co36xm0">
            <div class="cr-ia4lf5">
                <div class="cr-muvnsd e13kwvwt0">
                    <div class="cr-1wgmf06 e13kwvwt1">
                        <div class="cr-1ctcmsh e14gjqpv0" direction="row" width="100">
                            <img alt="Clutch host handing keys to guest"
                                src="{{ asset('pages/img/photo_keyhandoff_596x336.jpg') }}"
                                class="eiig1vx0 cr-tmvaqq-StyledImage">
                        </div>
                    </div>
                    <div class="cr-1wgmf06 e13kwvwt1">
                        <div class="cr-b6es1p e14gjqpv0">
                            <div class="cr-y68idt e1co36xm0">
                                <ol class="cr-1n41z3j">
                                    <li class="cr-1l3ul18">
                                        <div class="cr-mbcqgz">
                                            <div class="cr-1snyac e14gjqpv0" direction="column">
                                                <p class="cr-w26u1o-st">
                                                    Search for your preferred car</p>
                                                <p class="cr-1rzozr1-st">
                                                    Register, enter location, date and browse thousands of cars shared by
                                                    local car owners</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="cr-1l3ul18">
                                        <div class="cr-mbcqgz">
                                            <div class="cr-1snyac e14gjqpv0" direction="column">
                                                <p class="cr-w26u1o-st">
                                                    Book your Car</p>
                                                <p class="cr-1rzozr1-st">
                                                    Choose between chauffeur driven or self driven, Make Payment and say hi
                                                    to your car.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="cr-1l3ul18">
                                        <div class="cr-mbcqgz">
                                            <div class="cr-1snyac e14gjqpv0" direction="column">
                                                <p class="cr-w26u1o-st">
                                                    Start your Trip</p>
                                                <p class="cr-1rzozr1-st">
                                                    Pick the car up from the owner, confirm the condition and start your
                                                    trip.
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cr-12pi1xz e1co36xm0">
            <div class="cr-x4gugv e14gjqpv0" width="100">
                <img alt="" src="{{ asset('pages/img/lines.png') }}" class="eiig1vx0 cr-6enmvz-StyledImage"
                    srcset="{{ asset('pages/img/lines.png') }} 1x, {{ asset('pages/img/lines-2x.png') }} 2x">
            </div>
        </div>

        {{-- Endless options --}}

        <div class="cr-qfk9v2 e14gjqpv0" direction="column">
            <div class="cr-8wejdy e14gjqpv0" direction="column" width="90">
                <p class="cr-rpiidt-st">Unlimited Options</p>
                <p class="cr-18znroy-st">Browse the largest marketplace in Africa</p>
                <p class="cr-zxd8ru-st">Going out for important meetings, making market or school runs or taking a ride
                    around the city.
                    Clutch has got you covered with unlimited options on car models and renting budget.</p><a
                    href="driver/dashboard" rel="nofollow" class="cr-ot7gc8 e4ajm4w0">Rent a Car Now</a>
            </div>
        </div>

        {{-- Why Clutch --}}
        <div class="cr-1ruhzn7 e1co36xm0">
            <div color="brandSurface04" type="right" class="cr-10vw4rl e17r0w2n0">
                <div color="brandSurface04" class="cr-gc1wml e17r0w2n1">
                    <div class="cr-1wwelqu e1co36xm0">
                        <div class="cr-9rk25j">
                            <div class="cr-1hl0zj1 e13kwvwt0">
                                <div class="cr-1wgmf06 e13kwvwt1">
                                    <div class="cr-15abd44 e14gjqpv0" direction="row">
                                        <div class="cr-19xclyh e1co36xm0">
                                            <p class="cr-15trix0-st">Why Clutch?</p>
                                            <h3 class="cr-1avmx1x-st">Say goodbye to rental car headaches.</h3>
                                            <p class="cr-8yj2az-st">More Savings with every ride</p>
                                            <p class="cr-11isqm6-st">Search for budget friendly rentals at the tip of your
                                                fingertips. Rent a car today, starting at N15,000 per day.</p>
                                            <p class="cr-8yj2az-st">Protection on every ride</p>
                                            <p class="cr-11isqm6-st">Accidents cover to protect you on every ride. So rent a
                                                car and enjoy a drive as secure as ever.</p>
                                            <p class="cr-8yj2az-st">Flexible Rentals</p>
                                            <p class="cr-11isqm6-st">Enjoy convenient car pickups & drop-off points. Most
                                                Car owners select public places like filling stations, bus-stops etc.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="cr-1wgmf06 e13kwvwt1">
                                    <div class="cr-129wvzx e14gjqpv0" direction="row" width="100">
                                        <img alt="Clutch guest sitting in Corvette"
                                            src="{{ asset('pages/img/photo_guestincar_620x458.jpg') }}"
                                            class="e7li0kg0 cr-1wn2vqe-StyledImage">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- You are Covered --}}
        <div class="cr-1iyx9s4 e1co36xm0">
            <div class="cr-6fy9xe">
                <div class="cr-qfk9v2 e14gjqpv0" direction="column"><img alt=""
                        src="{{ asset('pages/img/illustration_insurance_468c263.png') }}"
                        class="eiig1vx0 cr-1f588sl-StyledImage">
                    <div class="cr-j3xwd8 e14gjqpv0" direction="column">
                        <p class="cr-dmz5mr-st">We got you covered
                        </p>
                        <p class="cr-gvcp9f-st">Accident Protection</p>
                        <p class="cr-yi0swg-st">Clutch offers an extra layer of protection to all users on any active
                            rental. This provides cover for medical expenses.
                        </p>
                        <p class="cr-gvcp9f-st">24/7 Support</p>
                        <p class="cr-yi0swg-st">Our team provides 24/7 support to rental users on an active rental.</p>
                        <p class="cr-gvcp9f-st">24/7 support
                            &amp;
                            roadside assistance</p>
                        <p class="cr-19sx7k4-st">Customer
                            support is
                            available online 24/7 to answer your questions, and 24/7 roadside assistance is just a call away
                            to keep
                            you safe and on the road.</p>
                    </div>
                </div>
            </div>
        </div>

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
                                <div data-accordion-component="AccordionItem" class="cr-qzawdj"
                                    data-testid="accordion-item">
                                    <div data-accordion-component="AccordionItemHeading" role="heading"
                                        class="accordion__heading" aria-level="3">
                                        <div class="cr-1myaujc" id="accordion__heading-item0" aria-disabled="false"
                                            aria-expanded="false" aria-controls="accordion__panel-item0" role="button"
                                            tabindex="0" data-accordion-component="AccordionItemButton">
                                            <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                                <h3 class="cr-dl0i7s-st">What are the requirements for renting a car?</h3>
                                                <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                <div data-accordion-component="AccordionItem" class="cr-qzawdj"
                                    data-testid="accordion-item">
                                    <div data-accordion-component="AccordionItemHeading" role="heading"
                                        class="accordion__heading" aria-level="3">
                                        <div class="cr-1myaujc" id="accordion__heading-item1" aria-disabled="false"
                                            aria-expanded="false" aria-controls="accordion__panel-item1" role="button"
                                            tabindex="0" data-accordion-component="AccordionItemButton">
                                            <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                                <h3 class="cr-dl0i7s-st">Can I rent a car for someone else?</h3>
                                                <div class="cr-1p1rve-IconWrapper er7imfo1"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="16px" height="16px"
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                <div data-accordion-component="AccordionItem" class="cr-qzawdj"
                                    data-testid="accordion-item">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                <div data-accordion-component="AccordionItem" class="cr-qzawdj"
                                    data-testid="accordion-item">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                <div data-accordion-component="AccordionItem" class="cr-qzawdj"
                                    data-testid="accordion-item">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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
                                                        fill="none" viewBox="0 0 16 16" aria-hidden="true"
                                                        class="cr-0" role="img" version="1.1">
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

    </div>


    <style>
        @media (min-width: 768px) {

            .cr-12a5fod,
            .cr-y4l0fa {
                z-index: 1;
            }
        }
    </style>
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
