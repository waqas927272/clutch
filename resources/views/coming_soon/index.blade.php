<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Home Page - Clutch</title>
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts-->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&amp;display=swap" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset("coming_soon/css/styles.css") }}" rel="stylesheet" />
</head>
<body>
    <style>
        .right.form_section{
            position: absolute;
            width: 37%;
            min-width: 700px;
            height:80vh;
            top: 0;
            right: 0;
            padding-top: 2rem;
        }
        #submitButton {
    font-size: 22px!important;
    padding: 14px!important;
}
    </style>
    <!-- Background Video-->
    <video class="bg-video" playsinline="playsinline" autoplay="autoplay" muted="muted" loop="loop"><source src="{{ asset("coming_soon/assets/mp4/bg.mp4")}}" type="video/mp4" /></video>
    <!-- Masthead-->
    <div class="masthead">
        <div class="masthead-content text-white">
            <div class="container-fluid px-4 px-lg-0">
                <div class="d-flex justify-center">
                    <img src="{{asset('img/CLUTCH_White.png')}}" alt="" style="width:20rem;filter: brightness(100);max-width: 100%;" class="logo mb-5 mx-auto">
                </div>
                <h1 class="fst-italic lh-1 mb-4">Hang Tight, We're Cooking Up Something Awesome!</h1>
                <p class="mb-5">We know you can't wait, and neither can we! Our developers are in turbo mode, putting the finishing touches on this site.</p>
                <div class="d-flex justify-center">
                    <div class="col-auto">
                            <a href="https://forms.gle/Shdnv69nChRReGnR9" target="_blank">
                                <button class="btn btn-primary " id="submitButton">Join Wait List</button>
                            </a>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="right form_section">-->
    <!--    <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSeeH574USCs5KLISfFjJm9TKhV2nVnRAw4GaaHWRv9evrQ1Cw/viewform?embedded=true" width="640" height="1142" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe>-->
    <!--</div>-->
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="{{ asset("coming_soon/js/scripts.js")}}"></script>

</body>
</html>
