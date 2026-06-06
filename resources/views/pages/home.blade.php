@extends('layouts.home')

@section('content')
    {{-- <script src="https://cdn.tailwindcss.com"></script>
     <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clifford: '#da373d',
                    }
                }
            }
        }
    </script> --}} 
    <link href="{{ asset('pages/css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('pages/css/home/main.css') }}" rel="stylesheet">
    <script src="{{ asset('pages/js/main.js') }}"></script>

    <style type="text/css">
        img {
            object-fit: cover;
        }
    </style>

    <div class="mx-auto flex max-w-[1224px] flex-col items-center px-4">
        <div class="mb-8 mt-4 flex w-full flex-wrap-reverse justify-center sm:my-16 xl:justify-between">
            <div class="w-full max-w-[585px]">
                <div class="sm:pl-3">
                    <h1 class=" clt-t5p0cn">
                        Rent the perfect
                        <div class="flex whitespace-nowrap">car to&nbsp;<div class="relative w-full text-left"><span
                                    class="absolute h-[85px] overflow-hidden whitespace-nowrap opacity-0  animate-hero-text-cycle-0">run</span><span
                                    class="absolute h-[85px] overflow-hidden whitespace-nowrap opacity-0  animate-hero-text-cycle-1">upgrade</span><span
                                    class="absolute h-[85px] overflow-hidden whitespace-nowrap opacity-0  animate-hero-text-cycle-2">unwind</span>
                            </div>
                        </div>
                        <div class="flex whitespace-nowrap">
                            <div class="relative w-full text-left">
                                <span
                                    class="absolute h-[85px] overflow-hidden whitespace-nowrap opacity-0  animate-hero-text-cycle-slow-0">
                                    errands easier
                                </span>
                                <span
                                    class="absolute h-[85px] overflow-hidden whitespace-nowrap opacity-0  animate-hero-text-cycle-slow-1">
                                    your vacation
                                </span>
                                <span
                                    class="absolute h-[85px] overflow-hidden whitespace-nowrap opacity-0  animate-hero-text-cycle-slow-2">
                                    this weekend
                                </span>
                                <span></span>
                            </div>&nbsp;
                        </div>
                    </h1>

                    <p class="!mb-6 !mt-4 text-gray-90 sm:!mb-8 clt-1nhbtnn">Choose from thousands of cars in your area
                        shared <br class="hidden sm:flex"> by owners - Drive yourself!
                    </p>
                </div>
                <div class="-mx-6 flex px-3 sm:mx-0 sm:px-0 md:w-[585px]">
                    <div
                        class="relative w-full bg-white focus-within:border-blue-60 !shadow-[0px_6px_16px_rgba(0,0,0,0.08)] !focus-within:border-gray-30">
                        <button
                            class="bottom-auto left-1 top-auto !min-w-[32px] !text-[18px] !px-8 !py-4 !text-[22px] clt-3ax5wr"
                            tabindex="0" type="button"> <a href="driver/dashboard">
                            Rent a Car
                    </a></button>
                    </div>
                </div>
            </div>
            <div class="relative h-[250px] sm:h-[340px] lg:h-[402px]">

                <img src="{{ asset('pages/img/home/homepage-upper-500x333.jpg') }} " alt="Couple with storage boxes"
                    class="mr-6 rounded-xl sm:rounded-3xl h-[170px] w-[255px] sm:h-[230px] sm:w-[345px] lg:h-[265px] lg:w-[400px] xl:h-[320px] xl:w-[475px]">

                <img src="{{ asset('pages/img/home/homepage-lower-400x267.jpg') }}" alt="Parked car"
                    class="absolute right-0 rounded-xl shadow-[0px_30px_60px_0px_rgba(0,0,0,0.12),0px_14px_30px_0px_rgba(0,0,0,0.12)] sm:rounded-3xl bottom-6 h-[90px] w-[160px] sm:bottom-8 sm:h-[125px] sm:w-[220px] lg:bottom-8 lg:h-[160px] lg:w-[285px] xl:bottom-3 xl:h-[195px] xl:w-[340px]">
            </div>
        </div>
    </div>

    {{-- Sliding Business Logos --}}
    <div class="business-logos w-screen overflow-x-hidden border-y border-gray-10 bg-gray-0 py-8">
        <div class="m-auto hidden h-[70px] w-screen flex-wrap items-center justify-evenly xl:flex"><img
                src="{{ asset('pages/img/logos/1.png') }}" height="40px" alt="Forbes-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:40px"><img
                src="{{ asset('pages/img/logos/2.png') }}" height="33px" alt="MyCover-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:33px"><img
                src="{{ asset('pages/img/logos/3.png') }}" height="28px" alt="techpoint-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:28px"><img
                src="{{ asset('pages/img/logos/4.png') }}" height="15px" alt="Bloomberg-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:15px"><img
                src="{{ asset('pages/img/logos/5.png') }}" height="26px" alt="Techcrunch-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:26px"><img
                src="{{ asset('pages/img/logos/6.png') }}" height="26px" alt="vanguard-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:26px"><img
                src="{{ asset('pages/img/logos/7.png') }}" height="40px" alt="Axios-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:40px"><img
                src="{{ asset('pages/img/logos/8.png') }}" height="24px" alt="TalkOfNaija-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:24px"><img
                src="{{ asset('pages/img/logos/9.png') }}" height="39px" alt="Businessinsider-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:39px">
        </div>
        <div class="flex h-[70px] animate-banner-scroll items-center xl:hidden"><img
                src="{{ asset('pages/img/logos/1.png') }}" height="40px" alt="Forbes-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:40px;margin-left:0px"><img
                src="{{ asset('pages/img/logos/2.png') }}" height="33px" alt="MyCover-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:33px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/3.png') }}" height="28px" alt="techpoint-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:28px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/4.png') }}" height="15px" alt="Bloomberg-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:15px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/5.png') }}" height="26px" alt="Techcrunch-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:26px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/6.png') }}" height="26px" alt="vanguard-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:26px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/7.png') }}" height="40px" alt="Axios-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:40px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/8.png') }}" height="24px" alt="TalkOfNaija-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:24px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/9.png') }}" height="39px" alt="Businessinsider-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:39px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/1.png') }}" height="40px" alt="Forbes-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:40px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/2.png') }}" height="33px" alt="MyCover-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:33px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/3.png') }}" height="28px" alt="Techpoint-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:28px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/4.png') }}" height="15px" alt="Bloomberg-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:15px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/5.png') }}" height="26px" alt="Techcrunch-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:26px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/6.png') }}" height="26px" alt="Vanguard-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:26px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/7.png') }}" height="40px" alt="Axios-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:40px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/8.png') }}" height="24px" alt="TalkOfNaija-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:24px;margin-left:60px"><img
                src="{{ asset('pages/img/logos/9.png') }}" height="39px" alt="Businessinsider-logo"
                class="mb-1 object-scale-down xl:px-2" loading="lazy" style="height:39px;margin-left:60px"></div>
    </div>

    {{-- Reviews --}}
    <div class="items-center w-full max-w-[1224px] mx-auto pt-16">
        <div class="px-6 md:mb-4">
            <h2 class="text-center clt-1huccze">Hear from car renters who love using Clutch!</h2>
        </div>
        <div class="flex-col justify-center sm:flex sm:flex-wrap sm:justify-center sm:overflow-visible">
            <div class="block w-full pb-2 pt-7 md:pb-5">
                <div id="carousel_container-parent" class="relative">
                    <div class="absolute hidden md:flex left-0 z-[11] h-full w-[80px] items-center justify-center"
                        style="background: linear-gradient(90deg, rgb(255, 255, 255) 20%, rgba(255, 255, 255, 0));">
                        <button id="carousel_left_button"
                            class="!m-px h-11 w-11 !rounded-full !border !border-solid !border-black !bg-white !p-1  clt-1e4h62r"
                            tabindex="0" type="button"><svg viewBox="0 0 32 32" data-testid="ChevronLeftIcon"
                                fill="currentColor" color="inherit" font-size="1.5rem" focusable="false"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                style="user-select: none; width: 1em; height: 1em; display: inline-block; flex-shrink: 0; transition: all 300ms cubic-bezier(0.4, 0, 0.2, 1) 0s;">
                                <path
                                    d="M20.7071 6.29289C20.3166 5.90237 19.6834 5.90237 19.2929 6.29289L10.2929 15.2929C9.90237 15.6834 9.90237 16.3166 10.2929 16.7071L19.2929 25.7071C19.6834 26.0976 20.3166 26.0976 20.7071 25.7071C21.0976 25.3166 21.0976 24.6834 20.7071 24.2929L12.4142 16L20.7071 7.70711C21.0976 7.31658 21.0976 6.68342 20.7071 6.29289Z">
                                </path>
                            </svg></button>
                    </div>
                    <div class="absolute hidden md:flex right-0 z-[11] h-full w-[80px] items-center justify-center"
                        style="background: linear-gradient(270deg, rgb(255, 255, 255) 20%, rgba(255, 255, 255, 0));">
                        <button id="carousel_right_button"
                            class="!m-px h-11 w-11 !rounded-full !border !border-solid !border-black !bg-white !p-1  clt-1e4h62r"
                            tabindex="0" type="button"><svg viewBox="0 0 32 32" data-testid="ChevronRightIcon"
                                fill="currentColor" color="inherit" font-size="1.5rem" focusable="false"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                style="user-select: none; width: 1em; height: 1em; display: inline-block; flex-shrink: 0; transition: all 300ms cubic-bezier(0.4, 0, 0.2, 1) 0s;">
                                <path
                                    d="M12.2929 6.29289C12.6834 5.90237 13.3166 5.90237 13.7071 6.29289L22.7071 15.2929C23.0976 15.6834 23.0976 16.3166 22.7071 16.7071L13.7071 25.7071C13.3166 26.0976 12.6834 26.0976 12.2929 25.7071C11.9024 25.3166 11.9024 24.6834 12.2929 24.2929L20.5858 16L12.2929 7.70711C11.9024 7.31658 11.9024 6.68342 12.2929 6.29289Z">
                                </path>
                            </svg></button>
                    </div>
                    <div class="scrollbar-hide flex w-full overflow-hidden overflow-x-auto after:w-3 after:content-[''] md:pr-[80px] md:after:w-0 md:after:content-none"
                        id="carousel_container" style="gap:1.5rem;padding-left:24px;padding-right:24px">
                        <div class="flex flex-row">
                            <div class="mr-2">
                                <div
                                    class="flex h-[40px] min-h-[40px] w-[40px] min-w-[40px] items-center justify-center overflow-hidden rounded-full no-underline border-2 border-solid border-white box-border shadow-md flex justify-center items-center overflow-hidden rounded-full !h-[45px] !min-h-[45px] !w-[45px] !min-w-[45px]">
                                    <img class="h-full w-full object-cover"
                                        src="{{ asset('pages/img/reviews/004640.png') }}" loading="lazy" alt="profile">
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <p class=" clt-4o2nho">Adigu</p>
                                    </div><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="my-1 flex flex-col gap-1">
                                    <p class="m-h-[150px] line-clamp-5 w-[267px] overflow-hidden text-ellipsis ">
                                        Mr. Kunle is an exceptional host. Renting through him saved me over 70,000 Naira
                                        compared to traditional car rental prices!</p>
                                    <p class=" clt-qkk71c">Abuja</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row">
                            <div class="mr-2">
                                <div
                                    class="flex h-[40px] min-h-[40px] w-[40px] min-w-[40px] items-center justify-center overflow-hidden rounded-full no-underline border-2 border-solid border-white box-border shadow-md flex justify-center items-center overflow-hidden rounded-full !h-[45px] !min-h-[45px] !w-[45px] !min-w-[45px]">
                                    <img class="h-full w-full object-cover"
                                        src="{{ asset('pages/img/reviews/004800.png') }}" loading="lazy" alt="profile">
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <p class=" clt-4o2nho">David</p>
                                    </div><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="my-1 flex flex-col gap-1">
                                    <p class="m-h-[150px] line-clamp-5 w-[267px] overflow-hidden text-ellipsis ">
                                        The car owner, Nonso's attention to detail was exceptional. He even gave us free
                                        biscuits when we came for pickup</p>
                                    <p class=" clt-qkk71c">Lagos</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row">
                            <div class="mr-2">
                                <div
                                    class="flex h-[40px] min-h-[40px] w-[40px] min-w-[40px] items-center justify-center overflow-hidden rounded-full no-underline border-2 border-solid border-white box-border shadow-md flex justify-center items-center overflow-hidden rounded-full !h-[45px] !min-h-[45px] !w-[45px] !min-w-[45px]">
                                    <img class="h-full w-full object-cover"
                                        src="{{ asset('pages/img/reviews/004828.png') }}" loading="lazy" alt="profile">
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <p class=" clt-4o2nho">Davis</p>
                                    </div><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="my-1 flex flex-col gap-1">
                                    <p class="m-h-[150px] line-clamp-5 w-[267px] overflow-hidden text-ellipsis ">
                                        Best car rental experience. Impeccably clean car, fresh smell, very professional
                                        host</p>
                                    <p class=" clt-qkk71c">Abuja</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row">
                            <div class="mr-2">
                                <div
                                    class="flex h-[40px] min-h-[40px] w-[40px] min-w-[40px] items-center justify-center overflow-hidden rounded-full no-underline border-2 border-solid border-white box-border shadow-md flex justify-center items-center overflow-hidden rounded-full !h-[45px] !min-h-[45px] !w-[45px] !min-w-[45px]">
                                    <img class="h-full w-full object-cover"
                                        src="{{ asset('pages/img/reviews/004560.jpg') }}" loading="lazy" alt="profile">
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <p class=" clt-4o2nho">Udhedhe</p>
                                    </div><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="my-1 flex flex-col gap-1">
                                    <p class="m-h-[150px] line-clamp-5 w-[267px] overflow-hidden text-ellipsis ">
                                        The driver was highly organized, ensuring my vehicle remained in excellent condition
                                        throughout.
                                    </p>
                                    <p class=" clt-qkk71c">Abuja</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row">
                            <div class="mr-2">
                                <div
                                    class="flex h-[40px] min-h-[40px] w-[40px] min-w-[40px] items-center justify-center overflow-hidden rounded-full no-underline border-2 border-solid border-white box-border shadow-md flex justify-center items-center overflow-hidden rounded-full !h-[45px] !min-h-[45px] !w-[45px] !min-w-[45px]">
                                    <img class="h-full w-full object-cover"
                                        src="https://d3euylfisilp84.cloudfront.net/21738/80276/80x80/80276.jpeg"
                                        loading="lazy" alt="profile">
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <p class=" clt-4o2nho">Phillip</p>
                                    </div><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="my-1 flex flex-col gap-1">
                                    <p class="m-h-[150px] line-clamp-5 w-[267px] overflow-hidden text-ellipsis ">
                                        Fantastic experience! The car was clean, well-maintained, and exactly as described.
                                        The owner was friendly and accommodating.</p>
                                    <p class=" clt-qkk71c">Lagos</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row">
                            <div class="mr-2">
                                <div
                                    class="flex h-[40px] min-h-[40px] w-[40px] min-w-[40px] items-center justify-center overflow-hidden rounded-full no-underline border-2 border-solid border-white box-border shadow-md flex justify-center items-center overflow-hidden rounded-full !h-[45px] !min-h-[45px] !w-[45px] !min-w-[45px]">
                                    <img class="h-full w-full object-cover"
                                        src="https://s3-us-west-1.amazonaws.com/neiybor-compressed-production/users/4721/small/cf9173afc7-andy.jpg"
                                        loading="lazy" alt="profile">
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <p class=" clt-4o2nho">Andy</p>
                                    </div><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg><svg viewBox="0 0 32 32" data-testid="StarFillIcon" fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#FFAE00" font-size="1.25rem" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.1033 4.81699C15.4701 4.07374 16.5299 4.07374 16.8967 4.81699L19.8818 10.8654C20.0275 11.1606 20.309 11.3652 20.6348 11.4125L27.3096 12.3824C28.1298 12.5016 28.4574 13.5096 27.8638 14.0881L23.0339 18.7962C22.7982 19.0259 22.6906 19.3569 22.7463 19.6813L23.8865 26.3292C24.0266 27.1461 23.1691 27.769 22.4355 27.3834L16.4653 24.2446C16.174 24.0915 15.826 24.0915 15.5346 24.2446L9.56447 27.3834C8.83084 27.769 7.97341 27.1461 8.11352 26.3292L9.25372 19.6813C9.30936 19.3569 9.20181 19.0259 8.96613 18.7962L4.13615 14.0881C3.54263 13.5096 3.87014 12.5016 4.69036 12.3824L11.3652 11.4125C11.6909 11.3652 11.9725 11.1606 12.1182 10.8654L15.1033 4.81699Z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="my-1 flex flex-col gap-1">
                                    <p class="m-h-[150px] line-clamp-5 w-[267px] overflow-hidden text-ellipsis ">
                                        Best deal in town! Clutch prices are unbeatable, making it the smart choice for
                                        savvy travelers. Five stars for affordability!</p>
                                    <p class=" clt-qkk71c">Lagos</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Accordion Section --}}
    <div class="flex flex-col md:flex-row items-center w-full max-w-[1224px] gap-x-6 mx-auto gap-y-3 px-2 pb-6pt-8 py-16">

        <img src="{{ asset('pages/img/car-in-garage.jpg') }}" loading="lazy" alt="Animated Car in garage"
            class="max-h-[448px] overflow-hidden rounded-3xl !shadow-xl">

        <div class="flex h-fit flex-col justify-between gap-y-4">
            <div id="accordionWrapper">
                <div
                    class="accordion-item cursor-pointer select-none bg-white px-8 py-7 !shadow-[0px_7.5px_20px_0px_rgba(0,0,0,0.07),0px_2px_6px_0px_rgba(0,0,0,0.05),0px_1px_3px_0px_rgba(2,139,255,0.05)] clt-m8v3qh">
                    <div class="accordion-header flex items-center gap-1">
                        <h6 class="clt-1gixg1s">Easy</h6>
                        <svg class="accordion-item-icon transition-transform duration-200" viewBox="0 0 32 32"
                            data-testid="ChevronDownBoldIcon" fill="currentColor"
                            style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;"
                            color="#028BFF" font-size="27" focusable="false" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.25468 12.4146C8.80747 11.8618 9.70372 11.8618 10.2565 12.4146L16.0001 18.1582L21.7437 12.4146C22.2965 11.8618 23.1927 11.8618 23.7455 12.4146C24.2983 12.9674 24.2983 13.8636 23.7455 14.4164L17.001 21.1609C16.4482 21.7137 15.552 21.7137 14.9992 21.1609L8.25468 14.4164C7.70189 13.8636 7.70189 12.9674 8.25468 12.4146Z">
                            </path>
                        </svg>
                    </div>
                    <div
                        class="accordion-content grid overflow-hidden transition-all duration-200 grid-rows-[1fr] opacity-100">
                        <div class="overflow-hidden">
                            <div class="flex w-full flex-col gap-y-[18px] md:w-[600px]">
                                <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="LocationPinIcon"
                                        fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#0079E1" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.3189 27.7322C15.3189 27.7322 15.319 27.7323 16 27C16.6811 27.7322 16.6814 27.7319 16.6814 27.7319C16.2975 28.089 15.7028 28.0892 15.3189 27.7322Z">
                                        </path>
                                        <path fill-rule="evenodd"
                                            d="M16 10C13.7909 10 12 11.7909 12 14C12 16.2091 13.7909 18 16 18C18.2091 18 20 16.2091 20 14C20 11.7909 18.2091 10 16 10ZM14 14C14 12.8954 14.8954 12 16 12C17.1046 12 18 12.8954 18 14C18 15.1046 17.1046 16 16 16C14.8954 16 14 15.1046 14 14Z">
                                        </path>
                                        <path fill-rule="evenodd"
                                            d="M15.3189 27.7322L16 27L16.6814 27.7319L16.9421 27.4889C17.1087 27.3335 17.3477 27.1102 17.6376 26.8386C18.2174 26.2955 19.0013 25.5586 19.8176 24.7839C21.423 23.2601 23.2307 21.5179 23.7845 20.8684C24.9153 19.5421 25.6916 17.945 26.0334 16.2267C26.4282 14.2421 26.2255 12.1851 25.4512 10.3156C24.6769 8.4462 23.3656 6.84837 21.6831 5.7242C20.0008 4.60007 18.0235 4 16 4C13.9765 4 11.9985 4.60002 10.3161 5.7242C8.63365 6.84837 7.32234 8.4462 6.548 10.3156C5.77366 12.1851 5.57106 14.2421 5.96581 16.2267C6.3076 17.945 7.08389 19.5421 8.21471 20.8684C8.76853 21.518 10.5765 23.2602 12.1821 24.7839C12.9984 25.5586 13.7825 26.2956 14.3623 26.8387C14.6523 27.1103 14.8913 27.3335 15.0579 27.4889L15.3189 27.7322ZM11.4272 7.38713C12.7808 6.48273 14.3721 6 16 6C17.6278 6 19.2184 6.48268 20.572 7.38713C21.9255 8.29154 22.9805 9.57701 23.6034 11.081C24.2264 12.585 24.3894 14.2399 24.0718 15.8365C23.7969 17.2189 23.1723 18.5038 22.2626 19.5708C21.7961 20.118 20.092 21.766 18.4407 23.3332C17.6286 24.104 16.848 24.8378 16.2703 25.3791L16 25.6321L15.7295 25.379C15.1517 24.8378 14.371 24.104 13.5588 23.3332C11.9073 21.7659 10.2031 20.1179 9.73664 19.5708C8.82688 18.5038 8.20235 17.2189 7.92738 15.8365C7.6098 14.2399 7.77279 12.585 8.39576 11.081C9.01873 9.57701 10.0737 8.29154 11.4272 7.38713Z">
                                        </path>
                                    </svg>
                                    <p class=" clt-1jl9pum">Flexible rentals near you</p>
                                </div>
                                <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="CalendarIcon"
                                        fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#0079E1" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M21 17C21 16.4477 21.4477 16 22 16C22.5523 16 23 16.4477 23 17C23 17.5523 22.5523 18 22 18C21.4477 18 21 17.5523 21 17Z">
                                        </path>
                                        <path
                                            d="M18 20C17.4477 20 17 20.4477 17 21C17 21.5523 17.4477 22 18 22C18.5523 22 19 21.5523 19 21C19 20.4477 18.5523 20 18 20Z">
                                        </path>
                                        <path
                                            d="M17 17C17 16.4477 17.4477 16 18 16C18.5523 16 19 16.4477 19 17C19 17.5523 18.5523 18 18 18C17.4477 18 17 17.5523 17 17Z">
                                        </path>
                                        <path
                                            d="M14 20C13.4477 20 13 20.4477 13 21C13 21.5523 13.4477 22 14 22C14.5523 22 15 21.5523 15 21C15 20.4477 14.5523 20 14 20Z">
                                        </path>
                                        <path
                                            d="M13 17C13 16.4477 13.4477 16 14 16C14.5523 16 15 16.4477 15 17C15 17.5523 14.5523 18 14 18C13.4477 18 13 17.5523 13 17Z">
                                        </path>
                                        <path
                                            d="M10 20C9.44772 20 9 20.4477 9 21C9 21.5523 9.44772 22 10 22C10.5523 22 11 21.5523 11 21C11 20.4477 10.5523 20 10 20Z">
                                        </path>
                                        <path fill-rule="evenodd"
                                            d="M9 3C8.44772 3 8 3.44772 8 4V5H7.11538C5.24473 5 4 6.73011 4 8.5V23.5C4 25.2699 5.24473 27 7.11538 27H24.8846C26.7553 27 28 25.2699 28 23.5V8.5C28 6.73011 26.7553 5 24.8846 5H24V4C24 3.44772 23.5523 3 23 3C22.4477 3 22 3.44772 22 4V5H10V4C10 3.44772 9.55228 3 9 3ZM22 8V7H10V8C10 8.55228 9.55228 9 9 9C8.44772 9 8 8.55228 8 8V7H7.11538C6.64945 7 6 7.50847 6 8.5V11H26V8.5C26 7.50847 25.3505 7 24.8846 7H24V8C24 8.55228 23.5523 9 23 9C22.4477 9 22 8.55228 22 8ZM26 13H6V23.5C6 24.4915 6.64945 25 7.11538 25H24.8846C25.3505 25 26 24.4915 26 23.5V13Z8">
                                        </path>
                                    </svg>
                                    <p class=" clt-1jl9pum">Any day, any time</p>
                                </div>
                                <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="CheckCircleIcon"
                                        fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#0079E1" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M21.7071 13.7071C22.0976 13.3166 22.0976 12.6834 21.7071 12.2929C21.3166 11.9024 20.6834 11.9024 20.2929 12.2929L14 18.5858L11.7071 16.2929C11.3166 15.9024 10.6834 15.9024 10.2929 16.2929C9.90237 16.6834 9.90237 17.3166 10.2929 17.7071L13.2929 20.7071C13.6834 21.0976 14.3166 21.0976 14.7071 20.7071L21.7071 13.7071Z">
                                        </path>
                                        <path
                                            d="M16 4C13.6266 4 11.3066 4.70379 9.33316 6.02236C7.35977 7.34094 5.8217 9.21509 4.91345 11.4078C4.0052 13.6005 3.76756 16.0133 4.23058 18.3411C4.6936 20.6689 5.83649 22.8071 7.51472 24.4853C9.19296 26.1635 11.3311 27.3064 13.6589 27.7694C15.9867 28.2324 18.3995 27.9948 20.5922 27.0866C22.7849 26.1783 24.6591 24.6402 25.9776 22.6668C27.2962 20.6935 28 18.3734 28 16C28 12.8174 26.7357 9.76516 24.4853 7.51472C22.2349 5.26428 19.1826 4 16 4ZM10.4443 7.6853C12.0888 6.58649 14.0222 6 16 6C18.6522 6 21.1957 7.05357 23.0711 8.92893C24.9464 10.8043 26 13.3478 26 16C26 17.9778 25.4135 19.9112 24.3147 21.5557C23.2159 23.2002 21.6541 24.4819 19.8268 25.2388C17.9996 25.9957 15.9889 26.1937 14.0491 25.8079C12.1093 25.422 10.3275 24.4696 8.92894 23.0711C7.53041 21.6725 6.578 19.8907 6.19215 17.9509C5.8063 16.0111 6.00433 14.0004 6.76121 12.1732C7.51809 10.3459 8.79981 8.78412 10.4443 7.6853Z">
                                        </path>
                                    </svg>
                                    <p class=" clt-1jl9pum">No hassle and hidden fees</p>
                                </div>
                                <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="MessageRoundIcon"
                                        fill="currentColor"
                                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                        color="#0079E1" focusable="false" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M9.18662 21.0469L8.9312 22.0988C8.74542 22.8639 8.41461 23.7395 7.95487 24.5865C9.23444 24.3758 10.4933 23.959 11.4069 23.3135L12.1865 22.7626L13.1051 23.0223C14.0992 23.3033 15.1668 23.457 16.2819 23.457C22.069 23.457 26.25 19.4548 26.25 15.1035C26.25 10.7522 22.069 6.75 16.2819 6.75C10.4948 6.75 6.31386 10.7522 6.31386 15.1035C6.31386 17.0144 7.08389 18.8076 8.44567 20.2578L9.18662 21.0469ZM6.37064 26.7439C6.29358 26.7462 6.21699 26.7478 6.14094 26.7488C5.79778 26.7533 5.46536 26.7448 5.14865 26.7244C4.93311 26.7104 4.72484 26.691 4.5254 26.6663C4.17684 26.623 4.16769 25.9684 4.44961 25.7633C4.51971 25.7123 4.58899 25.6583 4.65739 25.6014C4.90905 25.3921 5.14872 25.1445 5.37281 24.8711C5.40811 24.828 5.44302 24.7843 5.47753 24.74C6.19794 23.8151 6.74382 22.6311 6.98768 21.6268C5.31583 19.8464 4.31386 17.5762 4.31386 15.1035C4.31386 9.38542 9.67215 4.75 16.2819 4.75C22.8917 4.75 28.25 9.38542 28.25 15.1035C28.25 20.8216 22.8917 25.457 16.2819 25.457C14.9829 25.457 13.7322 25.278 12.561 24.9468C10.8536 26.1533 8.44112 26.6826 6.37064 26.7439Z">
                                        </path>
                                    </svg>
                                    <p class=" clt-1jl9pum">Easy communication</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="accordion-item cursor-pointer select-none bg-white px-8 py-7 !shadow-[0px_7.5px_20px_0px_rgba(0,0,0,0.07),0px_2px_6px_0px_rgba(0,0,0,0.05),0px_1px_3px_0px_rgba(2,139,255,0.05)] clt-m8v3qh">
                <div class="accordion-header flex items-center gap-1">
                    <h6 class="clt-1gixg1s">Safe</h6>
                    <svg class="accordion-item-icon transition-transform duration-200" viewBox="0 0 32 32"
                        data-testid="ChevronDownBoldIcon" fill="currentColor"
                        style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;" color="#028BFF"
                        font-size="27" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.25468 12.4146C8.80747 11.8618 9.70372 11.8618 10.2565 12.4146L16.0001 18.1582L21.7437 12.4146C22.2965 11.8618 23.1927 11.8618 23.7455 12.4146C24.2983 12.9674 24.2983 13.8636 23.7455 14.4164L17.001 21.1609C16.4482 21.7137 15.552 21.7137 14.9992 21.1609L8.25468 14.4164C7.70189 13.8636 7.70189 12.9674 8.25468 12.4146Z">
                        </path>
                    </svg>
                </div>
                <div
                    class="accordion-content grid overflow-hidden transition-all duration-200 grid-rows-[1fr] opacity-100">
                    <div class="overflow-hidden">
                        <div class="flex w-full flex-col gap-y-[18px] md:w-[600px]">
                            <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="IdentificationIcon" fill="currentColor"
                                    style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                    color="#079C7B" focusable="false" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14 2C12.8954 2 12 2.89543 12 4V5.58579C12 6.11622 12.2107 6.62493 12.5858 7L14.5858 9C15.3668 9.78105 16.6332 9.78105 17.4142 9L19.4142 7C19.7893 6.62493 20 6.11622 20 5.58579V4C20 2.89543 19.1046 2 18 2H14ZM14 4H18V5.58579L16 7.58579L14 5.58579V4Z">
                                    </path>
                                    <path
                                        d="M10 6H5.5C3.66872 6 2 7.35857 2 9.25V22.75C2 24.6414 3.66872 26 5.5 26H26.5C28.3313 26 30 24.6414 30 22.75V9.25C30 7.35857 28.3313 6 26.5 6H22V6.1202C22 6.68081 21.7647 7.21568 21.3514 7.5945L20.9091 8H26.5C27.4301 8 28 8.65614 28 9.25V22.75C28 23.3439 27.4301 24 26.5 24H5.5C4.56986 24 4 23.3439 4 22.75V9.25C4 8.65614 4.56986 8 5.5 8H11.0909L10.6486 7.5945C10.2353 7.21569 10 6.68081 10 6.1202V6Z">
                                    </path>
                                    <path
                                        d="M7 13C7 11.3431 8.34315 10 10 10C11.6569 10 13 11.3431 13 13C13 14.6569 11.6569 16 10 16C8.34315 16 7 14.6569 7 13ZM10 12C9.44772 12 9 12.4477 9 13C9 13.5523 9.44772 14 10 14C10.5523 14 11 13.5523 11 13C11 12.4477 10.5523 12 10 12Z">
                                    </path>
                                    <path
                                        d="M9 19C8.44772 19 8 19.4477 8 20V21C8 21.5523 7.55228 22 7 22C6.44772 22 6 21.5523 6 21V20C6 18.3431 7.34315 17 9 17H11C12.6569 17 14 18.3431 14 20V21C14 21.5523 13.5523 22 13 22C12.4477 22 12 21.5523 12 21V20C12 19.4477 11.5523 19 11 19H9Z">
                                    </path>
                                    <path
                                        d="M19 11C18.4477 11 18 11.4477 18 12C18 12.5523 18.4477 13 19 13H25C25.5523 13 26 12.5523 26 12C26 11.4477 25.5523 11 25 11H19Z">
                                    </path>
                                    <path
                                        d="M18 16C18 15.4477 18.4477 15 19 15H25C25.5523 15 26 15.4477 26 16C26 16.5523 25.5523 17 25 17H19C18.4477 17 18 16.5523 18 16Z">
                                    </path>
                                    <path
                                        d="M19 19C18.4477 19 18 19.4477 18 20C18 20.5523 18.4477 21 19 21H22C22.5523 21 23 20.5523 23 20C23 19.4477 22.5523 19 22 19H19Z">
                                    </path>
                                </svg>
                                <p class=" clt-1jl9pum">KYC on all users</p>
                            </div>
                            <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="ShieldLockIcon" fill="currentColor"
                                    style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                    color="#079C7B" focusable="false" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M11.9999 13C10.8954 13.0001 10 13.8955 10 15V19C10 20.1046 10.8954 21 12 21H20C21.1046 21 22 20.1046 22 19V15C22 13.8954 21.1046 13 20 13L20 12.8885C20.0008 11.9758 20.0019 10.768 19.5193 9.80279C19.2451 9.25442 18.8191 8.77979 18.1946 8.456C17.588 8.14144 16.8542 8 15.9999 8C15.1457 8 14.4119 8.14144 13.8053 8.45599C13.1808 8.77978 12.7547 9.2544 12.4805 9.80277C11.9979 10.768 11.999 11.9759 11.9998 12.8886L11.9999 13ZM20 15H12V19H20V15ZM17.9999 13C17.9999 11.9241 17.9779 11.1922 17.7305 10.6972C17.6297 10.4956 17.4933 10.3452 17.274 10.2315C17.0369 10.1086 16.6457 10 15.9999 10C15.3542 10 14.963 10.1086 14.7259 10.2315C14.5066 10.3452 14.3702 10.4956 14.2694 10.6972C14.0219 11.1922 13.9999 11.9241 13.9999 13H17.9999Z">
                                    </path>
                                    <path
                                        d="M14.9748 2.30873C15.637 2.06791 16.363 2.06791 17.0252 2.30873L26.0252 5.58146C27.2092 6.01201 28 7.13478 28 8.39797V17.676C28 17.9951 27.9498 18.3256 27.834 18.6469C25.5259 25.0527 19.1967 28.5694 17.1287 29.5808C16.4259 29.9246 15.6183 29.9469 14.8948 29.6293C12.7855 28.7032 6.43883 25.4369 4.14674 18.6106C4.04479 18.307 4 17.9943 4 17.694V8.399C4 7.1364 4.79021 6.01221 5.97477 5.58146L14.9748 2.30873ZM16.3417 4.18832C16.121 4.10804 15.879 4.10804 15.6583 4.18832L6.65826 7.46105C6.26206 7.60512 6 7.97956 6 8.399V17.694C6 17.7983 6.01586 17.894 6.04271 17.9739C8.05013 23.9525 13.6944 26.918 15.6989 27.798C15.8765 27.8761 16.0688 27.8729 16.25 27.7842C18.262 26.8001 23.9308 23.5795 25.9524 17.9689C25.9824 17.8856 26 17.7868 26 17.676V8.39797C26 7.97913 25.7385 7.60532 25.3417 7.46105L16.3417 4.18832Z">
                                    </path>
                                </svg>
                                <p class=" clt-1jl9pum">Extra layer insurance to cover accidents</p>
                            </div>
                            <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="MoneyBagIcon" fill="currentColor"
                                    style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                    color="#079C7B" focusable="false" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M15 14C15 13.4477 15.4477 13 16 13C16.5523 13 17 13.4477 17 14V15H18C18.5523 15 19 15.4477 19 16C19 16.5523 18.5523 17 18 17H14.5C14.2239 17 14 17.2239 14 17.5C14 17.7761 14.2239 18 14.5 18H17.5C18.8807 18 20 19.1193 20 20.5C20 21.8807 18.8807 23 17.5 23H17V24C17 24.5523 16.5523 25 16 25C15.4477 25 15 24.5523 15 24V23H13C12.4477 23 12 22.5523 12 22C12 21.4477 12.4477 21 13 21H17.5C17.7761 21 18 20.7761 18 20.5C18 20.2239 17.7761 20 17.5 20H14.5C13.1193 20 12 18.8807 12 17.5C12 16.1193 13.1193 15 14.5 15H15V14Z">
                                    </path>
                                    <path fill-rule="evenodd"
                                        d="M10.6864 10.5064L8.7627 6.17805L9.4001 5.7C10.2499 5.06263 12.1967 4 16.0001 4C19.8035 4 21.7503 5.06263 22.6001 5.7L23.2375 6.17805L21.3137 10.5066C23.5487 12.872 25 16.6912 25 21V22.0505C25.6186 22.6818 26 23.5463 26 24.5C26 26.433 24.433 28 22.5 28H9.5C7.567 28 6 26.433 6 24.5C6 23.5463 6.38141 22.6818 7 22.0505V21C7 16.6911 8.45134 12.8718 10.6864 10.5064ZM12.65 10L11.2691 6.89308C12.0827 6.48567 13.5552 6 16.0001 6C18.445 6 19.9175 6.48567 20.7311 6.89308L19.3502 10H12.65ZM23 22.8671V21C23 17.1662 21.7273 13.936 19.9707 12H12.0293C10.2727 13.936 9 17.1662 9 21V22.8671L8.42848 23.4503C8.16137 23.7229 8 24.0906 8 24.5C8 25.3284 8.67157 26 9.5 26H22.5C23.3284 26 24 25.3284 24 24.5C24 24.0906 23.8386 23.7229 23.5715 23.4503L23 22.8671Z">
                                    </path>
                                </svg>
                                <p class=" clt-1jl9pum">Dispute handling and refunds</p>
                            </div>
                            <div class="flex w-fit items-center gap-x-[10px]">
                                    <svg class="ctl-t6y0cv" viewBox="0 0 32 32" data-testid="DollarSignIcon" fill="currentColor"
                                    style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                                    color="#079C7B" focusable="false" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M15 3C15 2.44772 15.4477 2 16 2C16.5523 2 17 2.44772 17 3V7.03475C18.3117 7.12653 19.6828 7.40804 20.8674 7.97214C22.3788 8.69184 23.6673 9.92093 23.9864 11.8356C24.0772 12.3804 23.7091 12.8956 23.1644 12.9864C22.6196 13.0772 22.1044 12.7092 22.0136 12.1644C21.8327 11.0791 21.1212 10.3082 20.0075 9.77786C18.873 9.23762 17.4087 9 16 9C14.5264 9 12.9212 9.1268 11.7167 9.56479C11.1214 9.78127 10.6905 10.0505 10.4151 10.3565C10.159 10.641 9.99997 10.9963 9.99997 11.5C9.99997 12.0361 10.1496 12.4088 10.3861 12.7081C10.6389 13.028 11.0374 13.321 11.6174 13.5971C12.5068 14.0206 13.5985 14.313 14.8501 14.6481C15.3046 14.7698 15.7801 14.8972 16.2747 15.0385C16.6734 15.1524 17.0879 15.2632 17.5072 15.3753C18.8162 15.7251 20.1724 16.0876 21.2424 16.5971C21.9749 16.946 22.6702 17.403 23.183 18.0518C23.7121 18.7213 24 19.5361 24 20.5C24 21.4962 23.659 22.3285 23.0714 22.9814C22.503 23.613 21.7464 24.0312 20.9667 24.3148C19.7446 24.7592 18.3041 24.9292 17 24.9809V29C17 29.5523 16.5523 30 16 30C15.4477 30 15 29.5523 15 29V24.9653C13.6882 24.8735 12.3172 24.592 11.1325 24.0279C9.62117 23.3082 8.33269 22.0791 8.01358 20.1644C7.92278 19.6196 8.2908 19.1044 8.83557 19.0136C9.38034 18.9228 9.89557 19.2908 9.98637 19.8356C10.1673 20.9209 10.8788 21.6918 11.9924 22.2221C13.1269 22.7624 14.5913 23 16 23C17.4735 23 19.0788 22.8732 20.2832 22.4352C20.8785 22.2187 21.3094 21.9495 21.5848 21.6435C21.8409 21.3589 22 21.0037 22 20.5C22 19.9639 21.8504 19.5912 21.6139 19.2919C21.361 18.972 20.9625 18.679 20.3825 18.4029C19.4932 17.9794 18.4014 17.687 17.1498 17.3519C16.6955 17.2302 16.2196 17.1028 15.7253 16.9615C15.3266 16.8476 14.9122 16.7368 14.4929 16.6248C13.1838 16.2749 11.8275 15.9124 10.7575 15.4029C10.025 15.054 9.32976 14.597 8.81698 13.9482C8.28786 13.2787 7.99997 12.4639 7.99997 11.5C7.99997 10.5037 8.3409 9.67148 8.92855 9.01854C9.49694 8.387 10.2535 7.96873 11.0332 7.68521C12.2554 7.24079 13.6959 7.07077 15 7.01907V3Z">
                                    </path>
                                </svg>
                                <p class=" clt-1jl9pum">Secure, automatic payments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Turn car into cash --}}
    <div
        class=" flex flex-col items-center w-full max-w-[1224px] mx-auto mb-11 mt-2 items-center px-4 lg:flex-row-reverse lg:items-center lg:gap-x-16">
        <img src="{{ asset('pages/img/become-an-owner.jpg') }}" loading="lazy" alt="Become an owner"
            class="overflow-hidden rounded-3xl w-full md:max-w-[566px] md:max-h-[318px] xl:max-w-[675px] xl:max-h-[450px]">
        <div class="max-w-none py-4 md:max-w-[498px]">
            <h6 class=" clt-1huccze">Turn the car you already have into cash</h6>
            <p class="pb-4 pt-3 clt-o77kem">List your car today! Earn millions in passive income.</p>
            <button class=" clt-13h4ui8" tabindex="0" type="button">
                <a href="list-your-car">
                    <p class=" clt-6ov3d8">Become a host</p>
                </a>
            </button>
        </div>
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
