<div class="wrapper">
    <div class="col col_1">
        <div class="logo img">
            <img src="{{ asset('img/logos/alt_colored.png') }}" alt="">
        </div>
        <div class="text">
            A Peer to Peer car sharing marketplace car owners (Hosts) to users. It’s a collaborative way to monetize
            idle cars, offering affordable rentals to personal users to move around.
        </div>
    </div>
    <div class="col col_2">
        <div class="title">Company</div>
        <div class="links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('car-rental') }}">Car rental</a>
            <a href="{{ route('list-your-car') }}">Become a host</a>
            <a href="{{ route('contact') }}">Contact us</a>
        </div>
    </div>
    <div class="col col_3">
        <div class="title">Other Links</div>
        <div class="links">
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
    <div class="col col_4">
        <div class="title">Join our newsletter</div>
        <form class="newsletter_form" action="{{ route('sub.mail') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Enter your email address">
            <button type="submit" class="button submit" style="cursor: pointer; border: 0px;">Subscribe now</button>
        </form>
    </div>
</div>

<div class="copyright">
    <style>
        .copyright .menu {
            display: flex;
            align-items: center;
        }

        .copyright .menu a {
            margin-right: 10px;
            text-decoration: none;
            color: inherit;
            font-weight: 400;
        }

        .copyright .menu a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="menu">
        <a href="/terms">Terms</a>
        <a href="/privacy">Privacy</a>
        <a href="/cookie">Cookie</a>
    </div>
    © <?php echo date('Y'); ?>, Clutch.Africa or its affiliates.
</div>
