@extends('layouts.home')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');

        * {
            margin: 0;
            padding: 0;
        }

        .section {}

        #containerWrapper h1.mainPageHeading {
            font-size: 60px;
            line-height: 71px;
            color: #336AEA;
            margin-bottom: 60px;
            margin-top: 124px;
            text-align: center;
            font-weight: 700;
        }

        .sections {
            width: 1680px;
            margin: 0 auto 35px auto;
            padding: 0;
            flex-direction: column;
        }

        .sections h2 {
            font-size: 30px;
            line-height: 35px;
            font-weight: 500;
            color: #336AEA;
            margin-bottom: 25px;
        }

        .sections h3 {
            font-size: 24px;
            margin-bottom: 25px;
            line-height: 28px;
            font-weight: 500;
            color: #000000;
        }

        .sections div {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sections div ul li,
        .sections div p {
            font-size: 18px;
            line-height: 21px;
        }

        .sections div ul {
            padding-left: 20px;
        }

        .sections div ul li {
            list-style: disc;
        }

        .sections div ul.numberList {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .sections div ul.numberList li {
            list-style: decimal;
        }

        .sections div ul.numberList li ul {
            margin-top: 15px;
        }

        .sections div ul.numberList li li {
            list-style: disc;
        }

        @media screen and (max-width : 1700px) {
            .sections {
                width: 95%;
            }
        }

        @media screen and (max-width : 768px) {
            #containerWrapper h1.mainPageHeading {
                font-size: 40px;
                line-height: 50px;
                margin-left: 10px;
                margin-right: 10px;
                margin-top: 40px !important;
            }

        }

        @media screen and (max-width : 450px) {

            #containerWrapper {
                margin-left: 10px;
                margin-right: 10px;
                border: 1px solid #346BEA;
                margin-top: 74px;
            }

            #containerWrapper h1.mainPageHeading {
                font-size: 18px;
                line-height: 21px;
                padding: 11px 0;
                text-align: center;
                background: #336AEA;
                margin: 0;
                color: white;
                margin-bottom: 20px;
                margin-top: 0 !important;
            }

            .sections {
                margin-bottom: 25px;
            }

            .sections h2 {
                font-size: 16px;
                line-height: 18px;
                margin-bottom: 15px;
            }

            .sections h3 {
                font-size: 14px;
                line-height: 16px;
                margin-bottom: 15px;
            }

            .sections div ul {
                padding-left: 14px;
            }

            .sections div ul li,
            .sections div p {
                font-size: 12px;
                line-height: 14px;
            }
        }
    </style>

    <div class="containerWrapper" id="containerWrapper">

        <h1 class="mainPageHeading">
            Terms & Conditions
        </h1>

        {{-- @if (count($terms) > 0)
            @foreach ($terms as $term)
                <section class="sections">
                    <h2>{{ $term->title ?? '' }}</h2>
                    <div>
                        <p>{{ $term->description ?? '' }}</p>
                    </div>
                </section>
            @endforeach
        @endif --}}

        <section class="sections">
            <h2>References to Parties</h2>
            <div>
                <ul class="numberList">
                    <li>

                        All references to “Clutch”, the “Company”, “us” and “we” in this Terms and Conditions of Service
                        (this “Agreement”) shall be deemed to mean Clutch.
                    </li>
                    <li>


                        All references to the “Platform” in this Agreement shall be deemed to mean the peer-to-peer car
                        sharing marketplace technology-driven platform hosted by Clutch on its website, mobile
                        application and software platforms through the Clutch offers its services, products and
                        marketplace to both Hosts and Drivers.
                    </li>
                    <li>


                        All references to the “Owner” or “Host” in this Agreement shall be deemed to mean car owners who
                        list their cars on the Platform for the purpose of renting their cars to users on the Platform
                        in exchange for rental fees.
                    </li>
                    <li>


                        All references to the “Driver”, “Drivers”, “User”, “Users” in this Agreement shall be deemed to
                        mean drivers registered on the Platform who rent cars through the Platform either for business
                        or personal use.
                    </li>

                    <li>

                        All references to the “Parties” in this Agreement shall be deemed to be a collective reference
                        to “Clutch”, “Hosts” and the “Users”.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h2>Governing Law</h2>
            <div>
                <p>This Agreement shall be governed by the laws of the Federal Republic of Nigeria and shall be
                    interpreted in accordance with the laws of the Federal Republic of Nigeria.</p>
            </div>
        </section>
        <section class="sections">
            <h2>Agreement to Terms</h2>
            <div>
                <ul class="numberList">
                    <li>

                        By clicking on the “I agree” button on the Terms and Conditions segment of the Platform’s
                        registration or onboarding interface, it is deemed that you have read, understood and agree to
                        be bound by the Terms set out in this Agreement.
                    </li>
                    <li>


                        By accepting this Agreement (on behalf of yourself or the entity that you represent) you
                        represent and warrant that you have the right, authority, and capacity to enter into these terms
                        (on behalf of yourself or the entity that you represent). You further represent that you are at
                        least 21 years of age and that you are not a person barred from accessing the services, products
                        and marketplace rendered by Clutch through its Platform under the laws of the Federal Republic
                        of Nigeria or any other applicable jurisdictions.
                    </li>
                    <li>


                        By accepting this Agreement you agree to the fact that Clutch reserves the right to modify this
                        Agreement at any time, at which point, you will be given a notice of the amendment or
                        modification and you shall be required to read and consent to the modified Agreement where you
                        find the Agreement agreeable.
                    </li>
                    <li>


                        If you do not agree to the terms and conditions set out in this Agreement, it is agreed that you
                        shall immediately stop using the services, products and marketplace offered by Clutch through
                        the Platform and shall immediately indicate the withdrawal of your acceptance to this Agreement
                        on the Interface provided on the Platform to deactivate or delete your user account.
                    </li>
                    <li>

                        We reserve the right at any time to modify or discontinue, temporarily or permanently, our
                        Services or any part thereof with or without notice to you, or other users or owners.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h2>Entire Agreement</h2>
            <div>
                <p>The Terms and Conditions contained in this Agreement supersedes any earlier verbal or written
                    communications between the Parties or between you and our agents and affiliates regarding the
                    services, products and marketplace offered by Clutch through the Platform.</p>
                <p>
                    The Terms and Conditions contained in this Agreement constitute the entire agreement between the
                    Parties’ at the time either the Host or User accesses and uses the services, products and
                    marketplace offered by Clutch through the Platform unless otherwise is provided in another agreement
                    signed with Clutch.
                </p>
            </div>
        </section>
        <section class="sections">
            <h2>Representations and Warranties</h2>
            <div>
                <ul class="numberList">
                    <li>

                        Clutch is a peer-to-peer car sharing marketplace technology-driven platform that helps owners of
                        vehicles (“Owners”) connect with vehicle drivers (“Drivers”) in need of a vehicle for either
                        business or personal use.
                    </li>
                    <li>

                        Clutch’s goal is to create and maintain a marketplace of trustworthy Owners and Drivers and
                        deliver end-to-end management of drivers and vehicles on the Platform.
                    </li>
                    <li>

                        Clutch does not own vehicles or rent vehicles, we only provide a Platform and service connecting
                        Drivers to Owners who wish to list their cars on the Platform for the purpose of renting their
                        cars to users on the Platform in exchange for rental fees.
                    </li>
                    <li>

                        Although Clutch’s Platform helps to facilitate the transaction between Owners and Drivers, we do
                        not guarantee the quality or safety of the vehicles listed on our Platform, nor can we guarantee
                        the truth or accuracy of any listings, neither does Clutch guarantee that Owners and Drivers
                        will actually finalise a transaction, including the completion of any payment obligations.
                    </li>
                    <li>

                        Owners and Drivers are expected to resolve any disputes, including alleged damage or other
                        issues, directly with one another in line with the Vehicle Rental Agreement embedded in this
                        Agreement. The Owner and Driver will each be solely liable and will hold Clutch harmless for any
                        additional terms agreed upon that are not included in or conflict with the Vehicle Rental
                        Agreement.
                    </li>
                    <li>

                        It is agreed that an off-platform transaction or off-platform rental arrangement is an offline
                        transaction or agreement made outside the Platform where either an owner or user, whilst
                        benefitting from the Platform, circumvents the Platform. Clutch bears no liability for any loss,
                        liability, injury or death arising from an off-platform rental arrangement between Owners and
                        Drivers.
                    </li>
                    <li>

                        To the fullest extent permitted by applicable law, Clutch disclaims all warranties of any kind,
                        whether express or implied warranties, including but not limited to, implied warranties of
                        merchantability, fitness for a particular purpose, title, quiet enjoyment, accuracy, and
                        non-infringement, related to its services, products and marketplace hosted by Clutch on its
                        website, mobile application and software platforms through the Clutch offers its services.
                    </li>
                    <li>

                        Clutch makes no representations or warranties of any kind, express or implied:
                    </li>
                    <li>

                        that its services, products and marketplace hosted by Clutch on its website, mobile application
                        and software platforms through the Clutch offers its services will meet your requirements;
                    </li>
                    <li>

                        that the quality of any content obtained by you through its services, products and marketplace
                        hosted by Clutch on its website, mobile application and software platforms through the Clutch
                        offers its services will meet your expectations;
                    </li>
                    <li>

                        that the operation of the services, products and marketplace hosted by Clutch through its
                        website, mobile application and software platforms will be uninterrupted, timely, secure, or
                        error-free, or that any defects will be corrected; or
                    </li>
                    <li>

                        that its website, mobile application and software platforms, servers, or communications through
                        the Clutch platform offers its services will be free of viruses or other harmful components.
                    </li>
                    <li>

                        You will be solely responsible for any damage to your computer system and/or mobile device(s)
                        and/or for loss of data that results from your use of our platform and/or services.
                    </li>
                    <li>

                        No agent, employee, or representative of ours has any authority to bind us to any affirmation,
                        representation, or warranty relating to our products and/or services other than as specifically
                        provided herein.
                    </li>
                    <li>

                        Clutch is a marketplace, which means it is a technology service platform that helps match or
                        connects car owners (Hosts) to drivers (Users) who wish to rent cars through the platform either
                        for business or personal use. Clutch does not itself rent vehicles and Clutch is neither
                        responsible nor liable for the acts or omissions of its users, the vehicle manufacturers or any
                        third-party product or service providers that may affect the use of any vehicles made available
                        by users on its technology platform.
                    </li>
                    <li>

                        Clutch’s services, products and marketplace hosted by Clutch through its website, mobile
                        application and software platforms are provided “as is” and “as available.” Clutch disclaims all
                        representations and warranties, express, implied or statutory, not expressly set out in these
                        terms and conditions. This includes all implied warranties of merchantability, fitness for a
                        particular purpose, title, quiet enjoyment, accuracy, or non-infringement.
                    </li>
                    <li>

                        Clutch makes no representation and does not guarantee such things as quality, suitability or
                        reliability of the services, which includes such things as the quality, functionality,
                        availability of any vehicle, or that the platform will meet your requirements or expectations.
                    </li>
                    <li>

                        Clutch does not represent or guarantee that the services will be error free, nor does it
                        represent or warranty a particular quality, suitability or safety. You agree that any and all
                        risk arising out of using the services, products and marketplace hosted by Clutch through its
                        website, mobile application and software platforms remains solely with you, to the extent
                        allowed under all applicable law.
                    </li>
                    <li>

                        Clutch cannot guarantee that each owner, vehicle, or driver is who he or she claims to be.
                        Therefore, you have a personal duty of due diligence and to exercise the utmost circumspection
                        when using the platform, including looking up photos of the vehicle and other party with whom
                        you are engaging. Please note that there are also risks of dealing with underage persons or
                        people acting under false pretense, and Clutch does not accept responsibility or liability for
                        any use or access of the platform by underage persons or those in violation of this agreement.
                    </li>
                    <li>

                        If the applicable law requires any warranties with respect to the site, all such warranties are
                        limited in duration to sixty (60) days from the date of first use.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h2>Parties Obligations</h2>
            <h3>Clutch’s Obligations</h3>
            <div>
                <p>

                    Clutch hereby warrants that:
                </p>
                <ul class="numberList">

                    <li>

                        It would deliver a system for end-to-end management of drivers and vehicles on the platform
                        which shall be delivered through its services, products and marketplace through its Platform.
                    </li>
                    <li>

                        It would provide a vast network of qualified automobile repair and maintenance workshops which
                        shall be the dedicated pool of automobile repair service providers responsible for repairing
                        vehicles onboarded on the Platform by Owners.
                    </li>
                    <li>

                        It would deliver an adequate accident cover policy to drivers registered on its Platform.
                    </li>
                    <li>

                        It would provide a customized comprehensive insurance cover for vehicles onboarded its Platform.
                        But this obligation would not in any way negate, waive or obviate the obligation on Owners to
                        obtain a functional comprehensive insurance plan in respect of their vehicles, including
                        third-party insurance
                    </li>
                    <li>

                        It would provide Health insurance offerings to drivers amongst other benefits to reward optimal
                        driving and payment behaviour.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h3>Owner/Host’s Obligations</h3>
            <div>
                <p>

                    Owners/Hosts agree that as part of their obligations for the use of the Platform they would:
                </p>
                <ul class="numberList">
                    <li>

                        Pay a sign-up fee of whatever amount is prescribed by Clutch which covers the cost of
                        telematics, owner and vehicle verification, vehicle inspection and any other sign-up processes
                        which Clutch may have to undertake for due diligence purposes and the purpose of onboarding an
                        Owner to the Platform.
                    </li>
                    <li>

                        Mandatorily obtain a functional comprehensive insurance plan in respect of their vehicles,
                        including third-party insurance and comprehensive accident cover.
                    </li>
                    <li>

                        At all times, have a subsisting functional comprehensive insurance plan in respect of their
                        vehicles, including third-party insurance and comprehensive accident cover. Owners further agree
                        that they shall constantly and promptly renew the insurance plans in respect of their vehicles.
                    </li>
                    <li>

                        Ensure that their vehicle license and registration documents are complete, up-to-date, valid and
                        subsisting.
                    </li>
                    <li>

                        Constantly and promptly renew their vehicle license and registration documents within the
                        timelines required by the applicable licensing and regulatory agencies
                    </li>
                    <li>

                        Mandatorily upload on the Platform clear and visible photographs of their vehicle taken in a
                        clear and well-lit environment that accurately reflects the condition of the vehicle at the time
                        of rental.
                    </li>
                    <li>

                        Ensure that the listed vehicle is not a stolen or missing vehicle or the subject of a missing or
                        stolen vehicle report. The Owner shall be required to depose to a duly sworn or notarised
                        attestation form attesting on oath to the fact that their listed vehicle is not a stolen or
                        missing vehicle or the subject of a missing or stolen vehicle report.
                    </li>
                    <li>

                        Maintain only one active listing, per vehicle, at a time;
                    </li>
                    <li>

                        Use and maintain a functioning GPS and/or telematics device in the vehicle;
                    </li>
                    <li>

                        At the point of onboarding furnish Clutch with a detailed list of all existing damages and
                        underlying conditions which the vehicle currently faces;
                    </li>
                    <li>

                        Truthfully represent any claims or allegations of damage and provide comprehensive proof of the
                        same whenever such occurs; and
                    </li>
                    <li>

                        work in good faith to resolve any disagreement with Clutch and other Users.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h3>Driver’s Obligations</h3>
            <div>
                <p>

                    Drivers/Users agree that as part of their obligations for the use of the Platform they would:
                </p>
                <ul class="numberList">
                    <li>

                        Pay a sign-up fee of whatever amount is prescribed by Clutch which covers the costs of driver
                        verification and onboarding.
                    </li>
                    <li>

                        Pay rental fees upfront (at the start of a new week) in respect of any vehicle they rent through
                        the Platform.
                    </li>
                    <li>

                        Agree not to sell, assign, lend, lease or part with the possession of any vehicle they rent
                        through the Platform.
                    </li>
                    <li>

                        Be liable for any traffic and parking violation fines incurred whilst using the rented vehicle.
                    </li>

                </ul>
                <p>

                    Agree to strictly abide by the terms of lease for any vehicle they intend to lease through the
                    Platform.
                </p>
            </div>
        </section>
        <section class="sections">
            <h2>Registration and Onboarding</h2>
            <h3>Onboarding Requirements for Drivers</h3>
            <div>
                <p>

                    Persons who wish to be onboarded as Users or Drivers on the Platform, whilst signing up must provide
                    the underlisted information to Clutch for the purpose of verification:
                </p>
                <ul class="numberList">
                    <li>

                        Full name as provided on official government-issued identification documents;
                    </li>
                    <li>

                        National Identification Number;
                    </li>
                    <li>

                        Date of birth;
                    </li>
                    <li>

                        Email address;
                    </li>
                    <li>

                        Phone number;
                    </li>
                    <li>

                        Valid Driver's License;
                    </li>
                    <li>

                        Profile Photo;
                    </li>
                    <li>

                        Proof of active ride-hailing account(s) (where the driver intends to use the rented car for
                        commercial use on a ride-hailing platform(s); and
                    </li>
                    <li>

                        Where the driver intends to use the rented car for commercial use on multiple ride-hailing
                        platforms, the driver must provide evidence of registration on the said ride-hailing platforms.
                    </li>
                </ul>
                <p>

                    It should be noted that the final prerogative to onboard a person on the Platform lies solely with
                    Clutch and it may decide for any reason or no reason at any time to refuse to onboard a person on
                    the Platform. Clutch shall bear no liability for its refusal to onboard any person who applies to be
                    onboard. Clutch shall not be compelled to disclose a reason for its refusal to onboard any
                    applicant. Any person aggrieved by the decision of the Platform to refuse to onboard him shall not
                    have any claim or remedy against Clutch. The aggrieved person shall not have any cause or legal
                    right to cause Clutch to be subpoenaed or compelled by a Court of Law or Arbitral Tribunal to
                    disclose its reason for its refusal to onboard any applicant. Where the aggrieved person institutes
                    an action or arbitration proceedings regardless of the provisions of this Agreement the aggrieved
                    person shall fully reimburse Clutch for the costs incurred in defending such action or securing
                    legal representation. By applying to be onboarded on the Clutch platform, all applicants agree to
                    this portion of this Agreement.
                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Registration Eligibility for Drivers</h3>
            <div>
                <p>
                    For persons who wish to be onboarded as Users or Drivers on the Platform to be considered as
                    eligible to register, they must:
                </p>
                <ul class="numberList">
                    <li>

                        possess a valid driver's license and comply with all legal requirements to operate a vehicle;
                        and
                    </li>
                    <li>

                        be twenty-one (21) years of age or older.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h3>Onboarding Requirements for Owners</h3>
            <div>
                <p>
                    Persons who wish to be onboarded as Owners on the Platform, whilst signing up must provide the
                    underlisted information to Clutch for the purpose of verification:
                </p>
                <ul class="numberList">
                    <li>

                        Full name as provided on official government-issued identification documents;
                    </li>
                    <li>

                        National Identification Number;
                    </li>
                    <li>

                        Date of birth;
                    </li>
                    <li>

                        Email address;
                    </li>
                    <li>

                        Phone number;
                    </li>
                    <li>

                        Profile photo
                    </li>
                    <li>

                        Copies of valid car ownership documents and up-to-date license documents;
                    </li>
                    <li>

                        Clear and visible photographs of their vehicle taken in a clear and well-lit environment that
                        accurately reflects the condition of the vehicle at the time of rental;
                    </li>
                    <li>

                        Proof of subsisting comprehensive insurance plan in respect of their vehicles, including
                        third-party insurance and comprehensive accident cover.
                    </li>
                    <li>

                        A duly sworn or notarised attestation form attesting on oath to the fact that their vehicle is
                        not a stolen or missing vehicle or the subject of a missing or stolen vehicle report.
                    </li>
                </ul>
                <p>
                    It should be noted that the final prerogative to onboard a person on the Platform lies solely with
                    Clutch and it may decide for any reason or no reason at any time to refuse to onboard a person on
                    the Platform. Clutch shall bear no liability for its refusal to onboard any person who applies to be
                    onboard. Clutch shall not be compelled to disclose a reason for its refusal to onboard any
                    applicant. Any person aggrieved by the decision of the Platform to refuse to onboard him/her shall
                    not have any claim or remedy against Clutch. The aggrieved person shall not have any cause or legal
                    right to cause Clutch to be subpoenaed or compelled by a Court of Law or Arbitral Tribunal to
                    disclose its reason for its refusal to onboard any applicant. Where the aggrieved person institutes
                    an action or arbitration proceedings regardless of the provisions of this Agreement, the aggrieved
                    person shall fully reimburse Clutch for the costs incurred in defending such action or securing
                    legal representation. By applying to be onboarded on the Clutch platform, all applicants agree to
                    this portion of this Agreement.
                </p>
            </div>
        </section>
        <section class="sections">
            <h2>REMOVAL AND DE-PLATFORMING OF PLATFORM USERS</h2>
            <h3>Removal and De-Platforming of Drivers</h3>
            <div>
                <p>
                    Clutch shall have the right to remove or de-platform a driver on the Platform where any following
                    conditions arise:
                </p>
                <ul class="numberList">
                    <li>

                        Where the driver upon reasonable grounds is suspected to be involved in criminal activity or
                        conspiring to engage in criminal activity using the said vehicle;
                    </li>
                    <li>

                        Where the driver fails to meet up with the weekly remittance fees after the expiration of the
                        extension of the payment period;
                    </li>
                    <li>

                        Where the driver takes the rented vehicle out of the city of registration without the permission
                        of the owner;
                    </li>
                    <li>

                        Where the driver causes serious damage to the rented vehicle;
                    </li>
                    <li>

                        Where the driver fails to maintain/service the rented vehicle as agreed;
                    </li>
                    <li>

                        Where the driver attempts to tamper with the tracking devices installed in the rented vehicle;
                    </li>
                    <li>

                        Where the rented vehicle is driven by a third party not authorised by either the Owner or
                        Clutch;
                    </li>
                    <li>

                        Where the driver has no active ride-hailing account with any established ride-hailing platform
                        operating in the area of operation (where the driver has indicated at the point of onboarding
                        that he intends to use any vehicle he rents for commercial purposes as a ride-hailing driver);
                    </li>
                    <li>

                        Where the driver transfers his account or user ID to a third party without our consent;
                    </li>
                    <li>

                        Where the driver is indisposed for an extended period of time;
                    </li>
                    <li>

                        Where the driver had been previously removed from the Platform by Clutch and is prohibited from
                        re-joining the Platform; and
                    </li>
                    <li>

                        Where the driver does any action which in the opinion of Clutch is incompatible and inimical to
                        the well-being, safety and security of the Platform or the well-being, safety and security of
                        other Users on the Platform.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h3>Removal and De-Platforming of Owners</h3>
            <div>
                <p>
                    Clutch shall have the right to remove or de-platform an Owner on the Platform where any following
                    conditions arise:
                </p>
                <ul class="numberList">
                    <li>

                        Where the Owner upon reasonable grounds is suspected to have obtained the onboarded vehicle by
                        way of involvement in a criminal activity
                    </li>
                    <li>

                        Where the Owner upon reasonable grounds is suspected to be conspiring to engage in criminal
                        activity using the said vehicle;
                    </li>
                    <li>

                        Where the Owner’s listed vehicle upon reasonable grounds is suspected to be a stolen or missing
                        vehicle or the subject of a missing or stolen vehicle report;
                    </li>
                    <li>

                        Where Clutch receives a credible report that the vehicle has been used to commit a crime;
                    </li>
                    <li>

                        Where the Owner fails to obtain or renew his comprehensive insurance plan in respect of their
                        vehicles, including third-party insurance and comprehensive accident cover in respect of his
                        listed vehicle;
                    </li>
                    <li>

                        Where the Owner fails to obtain or renew his vehicle license and registration documents to
                        ensure that they are complete, up-to-date, valid and subsisting;
                    </li>
                    <li>

                        Where the Owner had been previously removed from the Platform by Clutch and is prohibited from
                        re-joining the Platform; and
                    </li>
                    <li>

                        Where the Owner does any action which in the opinion of Clutch is incompatible and inimical to
                        the well-being, safety and security of the Platform or the well-being, safety and security of
                        other Users on the Platform.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h2>RESTRICTION AND TERMINATION OF USER ACCOUNT</h2>
            <div>
                <p>

                    Drivers and Owners previously removed from the Platform by Clutch are prohibited from accessing the
                    Platform unless Clutch has given a written notice of reinstatement for the reactivation of the
                    User’s Account.
                </p>
                <p>


                    Where criminal activity is reported in respect of a user’s account or there is reasonable suspicion
                    of criminal activity being maintained through a user’s account, the account may be either restricted
                    or terminated by Clutch pending the conclusion of the investigation.
                </p>
                <p>


                    Regardless of the above conditions, Clutch reserves the right to terminate or restrict your User
                    Account for any or no reason at any time. It should be noted that the final prerogative to onboard a
                    person on the Platform lies solely with Clutch and it may decide for any reason or no reason at any
                    time to refuse to onboard a person on the Platform. Clutch shall bear no liability for its
                    restriction or termination of any User’s (Owner or Driver) account. Clutch shall not be compelled to
                    disclose a reason for its restriction or termination of any User’s account. Any person aggrieved by
                    the decision of the Platform to terminate or restrict his/her User Account shall not have any claim
                    or remedy against Clutch. The aggrieved person shall not have any cause or legal right to cause
                    Clutch to be subpoenaed or compelled by a Court of Law or Arbitral Tribunal to disclose its reason
                    for its restriction or termination of the User’s account. Where the aggrieved person institutes an
                    action or arbitration proceedings regardless of the provisions of this Agreement, the aggrieved
                    person shall fully reimburse Clutch for the costs incurred in defending such action or securing
                    legal representation. By applying to be onboarded on the Clutch platform, all applicants agree to
                    this portion of this Agreement.
                </p>
            </div>
        </section>
        <section class="sections">
            <h2>INDEMNIFICATION</h2>
            <div>
                <p>You agree to indemnify and hold Clutch and its representatives, officers, shareholders, subsidiaries,
                    affiliates, employees, and agents harmless from any and all third-party claims, demands, actions,
                    suits, losses, obligations, liabilities, judgments, proceedings, damages, expenses and costs
                    (including actual attorneys’ fees and expenses), arising out of or in connection with:</p>
                <ul class="numberList">
                    <li>

                        your use of the services, products and marketplace offered by Clutch;
                    </li>
                    <li>

                        your breach or violation of any of the terms on which the services or products offered to you,
                        including breach of the terms of the Platform Agreement, if any;
                    </li>
                    <li>

                        your breach or violation of any of the terms upon which you agree with other users, which can
                        include loss or damage to any vehicle and any loss or damage arising from the use of any
                        vehicle;
                    </li>
                    <li>

                        any action or omission by you that causes Clutch to be sued by an Owner, Driver, passenger, or
                        other third party;
                    </li>
                    <li>

                        your violation of applicable laws or regulations;
                    </li>
                    <li>

                        or any additional terms from an Owner and/or Driver that are separate from or conflict with the
                        terms of this Agreement or the Vehicle Rental Agreement;
                    </li>
                    <li>

                        and your User Content.
                    </li>
                </ul>
                <p>

                    You hereby agree that we shall have the sole right and obligation to control the legal defence
                    against any such claims, demands, or litigation, including the right to select counsel of our choice
                    and to compromise or settle any such claims, demands, or litigation with or without your consent.
                </p>
                <p>
                    You agree to indemnify and hold Clutch harmless against loss suffered due to vehicle theft.
                </p>
            </div>
        </section>
        <section class="sections">
            <h2>VEHICLE RENTAL AGREEMENT</h2>
            <div>
                <p>
                    Owners and Drivers will enter into a vehicle rental agreement when transacting with each other as
                    part of using Clutch’s services, products and marketplace (“Vehicle Rental Agreement”). This Vehicle
                    Rental Agreement will cover terms including pricing, fees, liability for any traffic and/or parking
                    violations, issues related to the use of the vehicles and any damage related to that use. In
                    accordance with the Vehicle Rental Agreement, Owners and Drivers are expected to resolve any
                    disputes, including alleged damage or other issues, directly with one another. The Owner and Driver
                    will each be solely liable and will hold Clutch harmless for any additional terms agreed upon that
                    are not included in or conflict with the Vehicle Rental Agreement.

                </p>
                <p>

                    Owners and Drivers further agree to honestly represent themselves in their communications with
                    Clutch and other users, to honestly represent any claims or allegations of damage, and to work in
                    good faith to resolve any disagreement with Clutch and other users. Owners and Drivers will not
                    abuse our promotional or credit code system, including by redeeming multiple coupons at once or by
                    opening multiple accounts to benefit from offers available only to first-time users.
                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Linking</h3>
            <div>
                <p>
                    Drivers can search for vehicles on the website, mobile application and software platforms through
                    which Clutch offers its services and send a booking request to the Owner. If the Owner accepts the
                    rental request, the Driver must pay the rental price through the platform. If the Owner refuses the
                    rental request or does not accept it within 23 hours, the Driver shall be notified by email.

                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Verification of Owner and Driver</h3>
            <div>
                <p>

                    Both the Owner and the Driver must provide valid means of identification and any necessary licenses
                    or permits before the rental arrangement commences. The Platform reserves the right (not the
                    obligation) to verify and authenticate the identity and eligibility of both parties.
                </p>
                <p>


                    The Owner shall verify the identity of the Driver, the validity of the driving license, and the
                    payment card information which must be the same as the card used for payment on the Platform. The
                    Driver must verify the identity of the Owner, the vehicle registration, and its license plates.
                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Rental Agreement</h3>
            <div>
                <p>
                    Once all mandatory information is provided through the Platform at check-in and check-out, the
                    rental agreement is signed, thus binding the users by such rental agreement and the present terms
                    regarding the rental.
                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Car Handover and Management</h3>
            <div>
                <p>
                    Upon agreement, the Owner shall hand over the vehicle to the Driver in good working condition. The
                    Driver must inspect and acknowledge the condition of the car upon taking possession of the car. Both
                    the Owner and the Driver must fill out a Pre-Rental Inspection Report Form. The Pre-Rental
                    Inspection Report Form must indicate the mileage, the level of fuel, any visible damage on the
                    exterior or interior of the vehicle, and the level of cleanliness of the vehicle. During the rental
                    period, the Driver is responsible for maintaining the vehicle's condition and returning it in the
                    same state, subject to reasonable wear and tear.
                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Duration of Rental</h3>
            <div>
                <p>
                    The Driver agrees to comply with the date, time, and location of return agreed upon with the owner.
                    The rental period begins at the agreed-upon time and concludes at the specified end time. Drivers
                    wishing to extend a rental that has already begun must request it using the Platform. Extensions
                    require mutual agreement between the parties and may be subject to additional fees. The Driver must
                    extend the rental with the same payment method used to book the vehicle initially.
                </p>
            </div>
        </section>
        <section class="sections">
            <h3>Termination of Car Rental</h3>
            <div>
                <p>
                    The rental agreement may be terminated by mutual consent or upon completion of the agreed rental
                    period. Termination before the agreed duration may result in charges as stipulated in the agreement,
                    unless due to unavoidable circumstances or breach of terms by either party. </p>
            </div>
        </section>
        <section class="sections">
            <h3>Liability and Insurance</h3>
            <div>
                <p>
                    Both parties acknowledge their respective liabilities. The Owner should maintain a comprehensive
                    insurance covering the rental period. The Driver must adhere to local laws and regulations, and any
                    damages or fines incurred during the rental period are the responsibility of the Driver unless
                    proven otherwise. </p>
            </div>
        </section>
        <section class="sections">
            <h3>Rental Fees and Payment</h3>
            <div>
                <p>

                    To complete a booking and rent a vehicle, the Driver and Owner will enter into a Vehicle Rental
                    Agreement that will specify the terms of the rental including the duration, costs, fees and other
                    relevant information. Clutch charges a fee to the Driver and Owner equal to a specified percentage
                    of the vehicle rental price. Drivers and Owners will be notified of the amount owed to Clutch before
                    completing the booking. After the Driver and Owner agree to a price for the Driver’s rental of
                    Owner’s vehicle, and sign the Vehicle Rental Agreement, the Driver will make a payment to the Owner
                    using the Clutch Platform.
                </p>
                <p>

                    Drivers and Owners must have a valid payment method on file in their User Accounts at all times, and
                    agree to pay all fees and applicable taxes associated with the Services by the payment due date. In
                    addition to the fees set forth in the Vehicle Rental Agreement, by using the Platform and entering
                    into a rental transaction, the Driver and the Owner agree that Clutch may compute and deduct taxes
                    such as value-added tax (VAT) amongst others from the rental fees, platform charges and other fees
                    payable for the use of Clutch’s services, products and marketplace.
                </p>
                <p>

                    In addition to any amount due, delinquent accounts, and chargebacks will be assessed additional fees
                    including, but not limited to, collection fees, or other third party charges. Further, if your
                    payment method fails or your User Account is past due, we may collect fees owed by charging other
                    payment methods on file with us, retaining collection agencies, and/or legal counsel to pursue such
                    fees. You are responsible to reimburse Clutch for all costs of collection, including collection
                    agency fees, third party fees, and attorneys’ fees, and costs. Collection agencies may report
                    information about your User Account to credit bureaus. As a result, late payments, missed payments,
                    and other defaults on your User Account may be reflected in your creditworthiness profile with
                    credit bureaus.
                </p>
            </div>
        </section>
        <section class="sections">
            <h2>TERMINATION OF RENTAL AGREEMENT</h2>
            <div>
                <p>

                    It is agreed that a Rental Agreement can be terminated where any of the underlisted conditions
                    occur:
                </p>
                <ul class="numberList">
                    <li>

                        Where the driver upon reasonable grounds is suspected to be involved in a criminal activity or
                        conspiring to engage in criminal activity using the said vehicle;
                    </li>
                    <li>

                        Where the driver fails to meet up with the weekly remittance fees after the expiration of the
                        extension of the payment period;
                    </li>
                    <li>

                        Where the driver takes the rented vehicle out of the city of registration without the owner’s
                        permission;
                    </li>
                    <li>

                        Where the driver causes serious damage to the rented vehicle;
                    </li>
                    <li>

                        Where the driver fails to maintain/service the rented vehicle as agreed;
                    </li>
                    <li>

                        Where the driver attempts to tamper with the tracking devices installed in the rented vehicle;
                    </li>
                    <li>

                        Where the rented vehicle is driven by a third party not authorised by either the Owner or
                        Clutch;
                    </li>
                    <li>

                        Where the driver has no active ride-hailing account with any established ride-hailing platform
                        operating in the area of operation (where the driver has indicated at the point of onboarding
                        that he intends to use any vehicle he rents for commercial purposes as a ride-hailing driver);
                    </li>
                    <li>

                        Where the driver transfers his account or user ID to a third party without our consent;
                    </li>
                    <li>

                        Where the driver fails to use the automobile repair and maintenance workshops recommended by the
                        host;
                    </li>
                    <li>

                        Where the driver is indisposed for an extended period of time;
                    </li>
                    <li>

                        Where the driver had been previously removed from the Platform by Clutch and is prohibited from
                        re-joining the Platform; and
                    </li>
                    <li>

                        Where the driver does any action which in the opinion of Clutch is incompatible and inimical to
                        the well-being, safety and security of the Platform or the well-being, safety and security of
                        other Users on the Platform.
                    </li>
                </ul>
            </div>
        </section>
        <section class="sections">
            <h2>GENERAL TERMS OF USE OF THE PLATFORM</h2>
            <h3>Intellectual Property</h3>
            <div>
                <p>

                    All intellectual property rights regarding the software, documentation or information used or
                    developed by or on behalf of Clutch during the provision of services, products and the virtual
                    marketplace under this Agreement, as well as all data and statistics about the successful bookings
                    made through the website, save and to the exclusion of information supplied or the content uploaded
                    by the User, belong to Clutch.
                </p>
                <p>

                    The name Clutch, the Platform, and all other Clutch marks, logos, designs, and phrasing used in
                    connection with our Services are trademarks, service marks, or trade dress of Clutch in Nigeria and
                    any jurisdiction where Clutch operates shall not be used without the prior and express written
                    permission of Clutch.
                </p>
                <p>

                    Clutch and our associated logos and names, if any, are our trademarks and/or service marks. Other
                    trademarks, service marks, names, and logos used in conjunction with our Services, such as
                    trademarks, service marks, names, or logos associated with third-party organizations, are the
                    intellectual property of their respective owners. You are granted no right or license with respect
                    to any of the foregoing trademarks, service marks, or logos.
                </p>
                <p>

                    Our Platform, services and products may be protected by copyright, trademark, patent, trade secret
                    and/or other laws, and we reserve and retain all rights in our Platform services and products. We
                    hereby grant you a, limited, revocable, non-sublicensable, non-exclusive, and non-transferable
                    license to access our Platform solely for a use authorised by this Agreement. You may not otherwise
                    reproduce, distribute, communicate to the public, make available, adapt, publicly perform, link to,
                    or publicly display the Platform or Services or any adaptations thereof unless expressly set forth
                    herein.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>ACCEPTABLE USE OF PLATFORMS, SERVICES AND PRODUCTS</h2>
            <h3>OFF PLATFORM RENTALS & ARRANGEMENTS</h3>

            <div>
                <p>
                    Off platform rentals are rental arrangements, oral or written, made between an Owner and Driver
                    outside of the Platform, while attempting or intending to benefit from any of the Services or the
                    Platform, including without limitation, insurance coverage (“Off-Platform Transaction”).
                    Off-Platform Transactions are not permitted. If you receive an offer to rent a vehicle outside
                    Clutch or any other Off-Platform Transaction, please report it to Clutch immediately. If you fail to
                    follow these requirements, you may be subject to a range of actions, including limits on your access
                    to our Services, restrictions on listings, suspension of your account, application of fees, and
                    recovery of our expenses related to policy monitoring and enforcement. Furthermore, Off-Platform
                    Transactions are explicitly excluded from any Clutch offered insurance coverage or claims.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>TRAFFIC OR PARKING VIOLATION FINES, TICKETS, CHARGES, AND TOLL FEES</h3>

            <div>
                <p>
                    Drivers are fully responsible for the payment of moving violations, parking tickets and tolls
                    incurred during the rental period; including tolls incurred while using an Owner’s vehicle. Drivers
                    are not liable for tickets and fines related to vehicle compliance or expired registration unless
                    the Driver is the cause of such infractions. For example, tickets and fines for tinted windows, or
                    tickets and fines for lapsed insurance or registration are the responsibility of the Owner.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>PROMOTIONAL OFFERS</h3>

            <div>
                <p>
                    Clutch may make promotional offers with different features and different rates to any User. These
                    promotional offers are subject to Clutch’s Terms for Promotional Offers, the terms of each
                    promotion, this Agreement, and may be valid only for certain Users, during a certain period of time,
                    or as otherwise indicated in the promotion. You agree that promotions:
                </p>

                <ul class="numberList">
                    <li>

                        may only be used by the intended audience, for the intended purpose, and in a lawful manner;
                    </li>
                    <li>

                        may not be duplicated, sold or transferred in any manner, or made available to the general
                        public, unless expressly permitted by the terms of the promotion;
                    </li>
                    <li>

                        are subject to the specific terms that Clutch establishes for such promotion;
                    </li>
                    <li>

                        cannot be redeemed for cash or cash equivalent; and
                    </li>
                    <li>

                        are not valid for use after the date indicated in the promotion.
                    </li>

                </ul>
                <p>

                    Clutch reserves the right to withhold or deduct credits or benefits obtained through a promotion in
                    the event that Clutch determines or believes that the redemption of the promotion or receipt of the
                    credit or benefit was in error, fraudulent, illegal, or in violation of the applicable promotion
                    terms or this Agreement.
                </p>
                <p>


                    Clutch reserves the right to modify or cancel an offer at any time. You agree that we may change the
                    Terms of Promotional Offers at any time.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>ACCEPTABLE USE OF PLATFORMS, SERVICES AND PRODUCTS</h2>

            <div>
                <p>
                    Clutch may make promotional offers with different features and different rates to any User. These
                    promotional offers are subject to Clutch’s Terms for Promotional Offers, the terms of each
                    promotion, this Agreement, and may be valid only for certain Users, during a certain period of time,
                    or as otherwise indicated in the promotion. You agree that promotions:
                </p>

                <ul class="numberList">
                    <li>As a User of the Platform, you agree not to use the Platform to collect, upload, transmit,
                        display, or distribute any User Content that:
                        <ul>
                            <li>

                                violates any third-party right, including any copyright, trademark, patent, trade
                                secret, moral right, privacy right, right of publicity, or any other intellectual
                                property or proprietary right;
                            </li>
                            <li>

                                is unlawful, harassing, abusive, tortious, threatening, harmful, invasive of another’s
                                privacy, vulgar, defamatory, false, intentionally misleading, trade libelous,
                                pornographic, obscene, patently offensive, promotes racism, bigotry, hatred, or physical
                                harm of any kind against any group or individual or is otherwise objectionable;
                            </li>
                            <li>

                                is harmful to minors in any way; or
                            </li>
                            <li>

                                is in violation of any law, regulation, or obligations or restrictions imposed by any
                                third party.
                            </li>
                        </ul>
                    </li>
                    <li>
                        As a User of the Platform, you agree not to:
                        <ul>
                            <li>

                                upload, transmit, or distribute to or through the Platform any computer viruses, worms,
                                or any software intended to damage or alter a computer system or data;
                            </li>
                            <li>

                                send through the Platform unsolicited or unauthorized advertising, promotional
                                materials, junk mail, spam, chain letters, pyramid schemes, or any other form of
                                duplicative or unsolicited messages, whether commercial or otherwise;
                            </li>
                            <li>

                                use the Platform to harvest, collect, gather or assemble information or data regarding
                                other users, including e-mail addresses, without their consent; (iv) interfere with,
                                disrupt, or create an undue burden on servers or networks connected to the Platform, or
                                violate the regulations, policies or procedures of such networks;
                            </li>
                            <li>

                                attempt to gain unauthorized access to the Platform (or to other computer systems or
                                networks connected to or used together with the Platform), whether through password
                                mining or any other means;
                            </li>
                            <li>

                                harass or interfere with any other user’s use and enjoyment of the Platform;
                            </li>
                            <li>

                                use software or automated agents or scripts to produce multiple accounts on the
                                Platform, or to generate automated searches, requests, or queries to (or to strip,
                                scrape, or mine data from) the Platform (provided, however, that we conditionally grant
                                to the operators of public search engines revocable permission to use spiders to copy
                                materials from the Platform for the sole purpose of and solely to the extent necessary
                                for creating publicly available searchable indices of the materials, but not caches or
                                archives of such materials);
                            </li>
                            <li>

                                assign or transfer your User Account to any other entity or person; (viii) continue to
                                use the services, products and marketplace offered by Clutch if your User Account has
                                been suspended or restricted; or
                            </li>
                            <li>

                                take any action to circumvent the services, products and marketplace offered by Clutch,
                                including completing, initiating, arranging or executing any transactions between an
                                Owner and Driver outside of the Platform.
                            </li>
                        </ul>
                    </li>
                    <li>
                        We reserve the right (but have no obligation) to review any User Content, and to investigate
                        and/or take appropriate action against you in our sole discretion if you violate the this
                        Agreement or any other provision of these Terms or otherwise create liability for us or any
                        other person. Such action may include removing or modifying your User Content, terminating your
                        User Account, and/or reporting you to law enforcement authorities.
                    </li>
                </ul>

            </div>

        </section>

        <section class="sections">
            <h2>THIRD PARTY LINKS, ADS, AND OTHER USERS</h2>

            <div>
                <p>
                    Our Platform may link to other websites and/or display advertisements for third parties (“Third
                    Party Platforms”). You acknowledge and agree that Clutch does not control and is not responsible for
                    the availability of Third-Party Platforms. Furthermore, Clutch and does not endorse and is not
                    responsible or liable for any content, advertising, products and/or other materials on or available
                    from such Third-Party Platforms. Clutch makes no warranties or representations of any kind as to the
                    accuracy, currency, or completeness of any information contained in such Third-Party Platforms and
                    shall have no liability for any damages or injuries of any kind arising from such content or
                    information. You further acknowledge and agree that Clutch shall not be responsible or liable,
                    directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection
                    with use of or reliance on any such content, goods or services available on or through any such
                    other Third-Party Platform. Inclusion of any third-party link does not imply an endorsement or
                    recommendation by Clutch. When you click or link to a Third-Party Platform, the applicable third
                    party’s terms and policies apply.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>LIABILITY FOR INFORMATION POSTED BY OTHER USERS</h2>

            <div>
                <p>
                    It is agreed that under no circumstances shall we bear liability under any applicable laws for the
                    content or information displayed on the website, platform, mobile app or anything constituting the
                    Platform (including without limitation to any damages caused by or resulting from reliance by a User
                    on any information obtained from our platform), or any damages that result from mistakes, omissions,
                    interruptions, deletion of files or emails, errors, defects, viruses, delays in operation or
                    transmission or any failure of performance whether resulting from acts of god, communication
                    failures, theft, destruction, unauthorised access to Clutch’s records, programs or services or
                    otherwise.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>LIMITATION OF LIABILITY</h2>

            <div>

                <p>

                    Clutch will not be liable for any direct, indirect, incidental, special, punitive, consequential or
                    exemplary damages which would include, but is not limited to, lost profits or data, goodwill, damage
                    to reputation, injury or interruptions of service. These limits extend to any and all possible legal
                    claims and theories and whether the claimed damages are financial or non-financial in nature. Clutch
                    shall not be liable for any liability or damage related to or arising out of your use of (or
                    inability to use) the services, the platform or any transaction or interaction with any other user
                    of the services. You understand that Clutch provides the technology and platform for you to interact
                    with other users, and, as such, Clutch cannot and does not guarantee any particular performance.
                </p>
                <p>

                    If you are dissatisfied with any portion of our platform and/or services, your sole and exclusive
                    remedy is to discontinue use of our platform and/or services.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>LIMITATION OF LIABILITY FOR PLATFORM DOWNTIME AND LOSS OF USER DATA</h2>

            <div>

                <p>

                    We shall also not be liable to the users for indirect, special incidental, consequential, punitive
                    or exemplary damages including without damages for loss of goodwill, lost of profits, loss, theft or
                    corruption of user information or the inability to use the websites or any of its features. The
                    User’s sole remedy towards Clutch is to cease use of the services, products and the marketplace.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>MISCELLANEOUS</h2>

            <div>
                <p>

                    A Party may not transfer any of its rights under these terms and conditions to any other person.
                    Clutch may, however, transfer its rights under these terms and conditions where we reasonably
                    believe your rights will not be affected.
                </p>
                <p>

                    These terms and conditions may be varied by Clutch from time to time. Such revised terms will apply
                    to the Website from the date of publication. Users should check the terms and conditions regularly
                    to ensure familiarity with the current version.
                </p>
                <p>

                    These terms and conditions contain the whole agreement between the parties relating to its subject
                    matter and supersede all prior discussions, arrangements or agreements that might have taken place
                    in relation to the terms and conditions.
                </p>
                <p>

                    If any court or competent authority finds that any provision of these terms and conditions (or part
                    of any provision) is invalid, illegal or unenforceable, that provision or part-provision will, to
                    the extent required, be deemed to be deleted, and the validity and enforceability of the other
                    provisions of these terms and conditions will not be affected.
                </p>
                <p>

                    Unless otherwise agreed, no delay, act or omission by a party in exercising any right or remedy will
                    be deemed a waiver of that, or any other, right or remedy.
                </p>
            </div>

        </section>
        <section class="sections">
            <h2>DISPUTE RESOLUTION</h2>

            <div>
                <p>

                    This Arbitration Agreement is part of your contract with Clutch and affects your rights. By signing
                    up to this Agreement, you agree to mandatory binding arbitration and a class action waiver. By
                    signing up to this Agreement, you and Clutch mutually agree to waive your respective rights to
                    resolution of disputes via litigation and agree to resolve any dispute by arbitration, as set forth
                    below:
                </p>
                <p>

                    This agreement to arbitrate is governed by the Arbitration and Mediation Act 2023 and its
                    Arbitration Rules  or any legislation which replaces it.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>APPLICABILITY OF ARBITRATION AGREEMENT</h3>

            <div>
                <p>
                    All claims and disputes (excluding claims for injunctive or other equitable relief as set forth
                    below) in connection with the Agreement or the use of the Platform or Service that cannot be
                    resolved informally shall be resolved by binding arbitration on an individual basis under the terms
                    of this Arbitration Agreement.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>NOTICE REQUIREMENT AND INFORMAL DISPUTE RESOLUTION</h3>

            <div>
                <p>

                    Before either party may seek arbitration, the party must first send to the other party a written
                    Notice of Dispute (“Notice”) describing the nature and basis of the claim or dispute, and the
                    requested relief. A Notice to the Company should be sent to: [Insert official address and legal
                    department contact address for Clutch]۔
                </p>
                <p>

                    After the Notice is received, you and Clutch may attempt to resolve the claim or dispute informally.
                    If you and Clutch do not resolve the claim or dispute within thirty (30) days after the Notice is
                    received, either party may begin an arbitration proceeding. The amount of any settlement offer made
                    by any party shall not be disclosed to the arbitrator until after the arbitrator has determined the
                    amount of the award, if any, to which either party is entitled
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>AGREEMENT TO ARBITRATE</h3>

            <div>
                <p>

                    Unless otherwise agreed to, all arbitration proceedings shall be held in English and the seat of
                    Arbitration shall be Lagos, Nigeria. In the event the parties are unable to settle the dispute
                    difference or controversy within 30 (thirty) days from the date after the Notice of Arbitration is
                    received, the dispute shall be referred to binding online ad-hoc arbitrator presided over by a sole
                    arbitrator agreed upon by the parties. If the Parties are unable to agree on a sole arbitrator
                    within 7 (seven) days of the referral of the dispute to Arbitration, the Chairman of the Chartered
                    Institute of Arbitrators, Nigeria Branch (CIArb) shall be the appointing authority and shall upon
                    the written application of either party appoint a sole arbitrator competent in online arbitration to
                    preside over the arbitration.
                </p>
                <p>

                    The same procedure shall apply to emergency arbitrations for injunctions or urgent preservative or
                    restrictive orders in respect of disputes arising out of or in connection with this Agreement,
                    including any non-contractual obligations arising out of the negotiation of this Agreement.
                </p>
                <p>

                    The language of the arbitration shall be English Language and the seat of arbitration shall be
                    Lagos, Nigeria.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>LIMITATION PERIOD</h3>

            <div>
                <p>

                    If you or the Company pursue arbitration, the arbitration action must be initiated and/or demanded
                    within the statute of limitations
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>AUTHORITY OF ARBITRATOR</h3>

            <div>
                <p>

                    If arbitration is initiated, the arbitrator will decide the rights and liabilities, if any, of you
                    and Clutch, and the dispute will not be consolidated with any other matters or joined with any other
                    cases or parties. The arbitrator shall have the authority to grant motions dispositive of all or
                    part of any claim. The arbitrator shall have the authority to award monetary damages, and to grant
                    any non-monetary remedy or relief available to an individual under applicable law and the Agreement.
                    The arbitrator shall issue a written award and statement of decision describing the essential
                    findings and conclusions on which the award is based, including the calculation of any damages
                    awarded. The arbitrator has the same authority to award relief on an individual basis that a judge
                    in a court of law would have. The award of the arbitrator is final and binding upon you and the
                    Company.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>CONFIDENTIALITY</h3>

            <div>
                <p>
                    All aspects of the arbitration proceeding, including but not limited to the award of the arbitrator
                    and compliance therewith, shall be strictly confidential. The parties agree to maintain
                    confidentiality unless otherwise required by law. This paragraph shall not prevent a party from
                    submitting to a court of law any information necessary to enforce this Agreement, to enforce an
                    arbitration award, or to seek injunctive or equitable relief before the appointment of the
                    arbitrator.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>SEVERABILITY</h3>

            <div>
                <p>
                    If any part or parts of this Arbitration Agreement are found under the law to be invalid or
                    unenforceable by a court of competent jurisdiction, then such specific part or parts shall be of no
                    force and effect and shall be severed and the remainder of the Agreement shall continue in full
                    force and effect.</p>
            </div>

        </section>
        <section class="sections">
            <h3>SURVIVAL OF AGREEMENT</h3>

            <div>
                <p>
                    This Arbitration Agreement will survive the termination of your relationship with the Company.</p>
            </div>

        </section>
        <section class="sections">
            <h3>EMERGENCY EQUITABLE RELIEF</h3>

            <div>
                <p>
                    Notwithstanding the foregoing, either party may seek emergency equitable relief before a court of
                    competent jurisdiction in order to maintain the status quo pending arbitration. A request for
                    interim measures shall not be deemed a waiver of any other rights or obligations under this
                    Arbitration Agreement.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>CLAIMS NOT SUBJECT TO ARBITRATION</h3>

            <div>
                <p>
                    Notwithstanding the foregoing, claims of defamation, criminal actions, and infringement or
                    misappropriation of the other party’s patent, copyright, trademark or trade secrets shall not be
                    subject to this Arbitration Agreement.
                </p>
            </div>

        </section>
        <section class="sections">
            <h3>COURT WITH COMPETENT JURISDICTION</h3>

            <div>
                <p>In any circumstances where the foregoing Arbitration Agreement permits the parties to litigate in
                    court, the parties hereby agree to submit to the jurisdiction of the courts located within Lagos
                    State of the Federal Republic of Nigeria.</p>
            </div>

        </section>
    </div>
    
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
