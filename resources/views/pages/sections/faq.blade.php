{{-- FAQ --}}
<div id="faq" class="cr-1ruhzn7 e1co36xm0">
    <div class="cr-tfmm4m">
        <div class="cr-y4l0fa e1co36xm0">
            <div class="cr-4vbix6 e1co36xm0">
                <h3 class="cr-1xgwuf2-StyledText" uid="7f49ae4e-b1d8-4d6b-98a7-1c8daac45ffa">Frequently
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

                    @if (count($faqs) > 0)
                        @foreach ($faqs as $faq)
                            <div data-accordion-component="AccordionItem" class="cr-qzawdj"
                                data-testid="accordion-item">
                                <div data-accordion-component="AccordionItemHeading" role="heading"
                                    class="accordion__heading" aria-level="3">
                                    <div class="cr-1myaujc" id="accordion__heading-item0" aria-disabled="false"
                                        aria-expanded="false" aria-controls="accordion__panel-item0" role="button"
                                        tabindex="0" data-accordion-component="AccordionItemButton">
                                        <div class="cr-1pntk15-FaqAccordionItemWrapper er7imfo0">
                                            <h3 class="cr-dl0i7s-StyledText"> {{ $faq->question ?? '' }} </h3>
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
                                    <div class="cr-i3pbo eh5z7yl0 cr-ztvh91-StyledText"><span
                                            class="cr-xw8x7t-StyledText"></span>

                                        {{ $faq->answer ?? '' }}

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Faq  -->
<div id="faq" class="cr-1ruhzn7 e1co36xm0">
            <div class="cr-tfmm4m">
                <div class="cr-y4l0fa e1co36xm0">
                    <div class="cr-4vbix6 e1co36xm0">
                        <h3 class="cr-1xgwuf2-StyledText" uid="7f49ae4e-b1d8-4d6b-98a7-1c8daac45ffa">Frequently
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
                                                <h3 class="cr-dl0i7s-StyledText">What do I need to book a car on
                                                    Clutch?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="548d2e2a-ba3d-49a7-b21e-aa766e451b5e">To
                                                book a car
                                                on Clutch in the United States, you must create a Clutch account, be 18
                                                years
                                                old or older with a
                                                valid driver’s license, and get approved to drive on Clutch. When you’re
                                                booking your first
                                                trip, you’ll go through a quick approval process by entering your driver’s
                                                license and some
                                                other information. In most cases, you’ll get approved immediately, and
                                                you’ll be set for every
                                                future road trip, business trip, and family vacation!</p>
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
                                                <h3 class="cr-dl0i7s-StyledText">Do I need my own insurance?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="d26941dd-cb0a-4767-90e7-a0ee1848cf00">No,
                                                you don’t
                                                need personal insurance coverage to book a car on Clutch in the US. But, any
                                                personal insurance
                                                you may have that covers damage to the host’s vehicle would kick in before
                                                your Clutch
                                                protection plan, except in limited situations for trips booked in Maryland.
                                            </p>
                                            <p class="cr-ztvh91-StyledText" uid="4a4feae3-f2dc-402c-ac58-d12a86d6df91">In
                                                the US, any
                                                personal insurance you may have that covers damage to the host’s vehicle
                                                would kick in before
                                                your Clutch protection plan, except in limited situations for trips booked
                                                in
                                                Maryland. When
                                                booking a car in the US, you’ll choose between three protection plans —
                                                Premier, Standard, or
                                                Minimum — to get the level of protection that’s right for you. On each trip,
                                                you’re covered
                                                with third-party automobile liability insurance provided under a policy
                                                issued to Clutch by
                                                Travelers Excess and Surplus Lines Company.*</p>
                                            <p class="cr-ztvh91-StyledText" uid="fc217c77-9cc1-4d1b-9881-19a085baa3d3">In
                                                New York
                                                state, you’ll also choose between Premier, Standard, or Minimum. With each
                                                plan, you’re
                                                covered with liability insurance of ₦1,250,000.* Protection plans for New
                                                York trips also
                                                include access to roadside assistance, priority phone support, and 24/7
                                                customer assistance.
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
                                                <h3 class="cr-dl0i7s-StyledText">Do I need a US license to drive
                                                    in the US?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="600419c5-3800-4bdb-95cb-392ea93ecab3">No,
                                                you don’t
                                                need a US license to book a car in the US. But you do need a valid driver’s
                                                license — most
                                                international driver’s licenses are accepted in the US, Canada, and the UK.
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
                                                <h3 class="cr-dl0i7s-StyledText">Can other people drive a car that
                                                    I booked?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="1480715b-a6a6-44a0-890a-b9a121f6c78a">
                                                Yes, multiple
                                                guests can drive the car you book on Clutch, as long as they are all
                                                approved
                                                to drive. The
                                                primary driver (whoever booked the car) can add additional drivers with no
                                                fees or additional
                                                charges. Only the primary driver can request to add drivers; Clutch hosts
                                                cannot do it for you.
                                                We encourage you to request to add additional drivers before your trip
                                                starts, though guests
                                                in the US and Canada can request to add a driver while a trip is in
                                                progress.</p>
                                            <p class="cr-ztvh91-StyledText" uid="e10e30b0-8554-4170-90f3-cb8f6fd56642">To
                                                speed up
                                                the process, have your additional driver create a Clutch account and get
                                                approved to drive
                                                before you request to add them. All drivers must have a valid driver’s
                                                license and meet the
                                                age requirements for the car you’ve booked. You can request to add drivers
                                                via the “Trips” tab
                                                in the Clutch app without additional driver charges or extra costs.</p>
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
                                                <h3 class="cr-dl0i7s-StyledText">What is the cancellation policy
                                                    on Clutch?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="fa894f3e-70be-47be-82e2-2483b79dadb2">You
                                                can cancel
                                                and get a full refund up to 24 hours before your trip starts. If you book a
                                                trip with less
                                                than 24 hours’ notice, you have one hour after booking to cancel free of
                                                charge. If you cancel
                                                after the free cancellation period ends, you will be charged a small
                                                cancellation fee.</p>
                                            <p class="cr-ztvh91-StyledText" uid="819a3a95-33fa-4080-8c15-581d9d4bd324">In
                                                the rare
                                                event a host cancels, you’ll be notified immediately so you can book another
                                                car, or we’ll
                                                help you find one. Your refund can be temporarily held to expedite
                                                rebooking, or the funds can
                                                be returned to your bank account — your choice.</p>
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
                                                <h3 class="cr-dl0i7s-StyledText">What happens if I have an
                                                    accident?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="039e2286-52b6-4e9c-b9dd-768115be7f7a">If
                                                there’s an
                                                emergency or an issue with the car, call our emergency roadside assistance
                                                provider, available
                                                24/7. We’ll make sure you’re safe, then help you get back on your way.</p>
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
                                                <h3 class="cr-dl0i7s-StyledText">Can I get my car delivered to me?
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="b54a6297-a326-4da3-a0a9-8412881720db">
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
                                                <h3 class="cr-dl0i7s-StyledText">How do I get discounts when
                                                    booking a car?</h3>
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText">Many Clutch
                                                hosts offer discounted prices for weekly and monthly trips, as well as
                                                “early bird” discounts
                                                for trips booked a week or more in advance. So, get the best deals and
                                                lowest rates possible
                                                by booking longer trips, at least a week in advance. Commercial Hosts may
                                                also offer weekly
                                                car rental and monthly car rental deals.*</p>
                                            <p class="cr-ztvh91-StyledText">On your
                                                Account page, make sure you’ve checked the box to receive email
                                                notifications, and enable push
                                                notifications from the Clutch app in your phone settings — we’ll send you
                                                occasional promo
                                                codes, discounts, and deals!</p>
                                            <p class="cr-ztvh91-StyledText">Additionally,
                                                frequent travelers on Clutch can get rewarded with the loyalty bonus — earn
                                                a
                                                promo code for one
                                                bonus day when you take trips totaling 10 days in a 90-day period!**</p><a
                                                class="cr-1z01yz4-StyledText" href="#">*See more about promotions
                                                &amp; discounts</a>
                                            <div class="cr-x1yc4n e1co36xm0"><a class="cr-1z01yz4-StyledText"
                                                    href="#">**Learn how the loyalty
                                                    bonus works</a></div>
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
                                                <h3 class="cr-dl0i7s-StyledText">What are the cleaning and safety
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
                                        <div class="cr-i3pbo eh5z7yl0"><span class="cr-xw8x7t-StyledText"></span>
                                            <p class="cr-ztvh91-StyledText" uid="cbcd3d32-ec8b-4ebc-a639-d04601f43c81">
                                                Under the
                                                enhanced cleaning policy, hosts are required to clean and disinfect their
                                                vehicles thoroughly
                                                before every trip, so you can feel safe and comfortable behind the wheel.
                                                Clutch hosts have
                                                access to training materials on enhanced cleaning practices to help prevent
                                                the spread of
                                                COVID-19 or other viruses.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<!-- faq Script  -->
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
