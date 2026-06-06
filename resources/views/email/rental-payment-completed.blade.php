{{-- <p>Dear {{ $data['owner']->getFullName() }}</p>

<p>I hope this email finds you well. We wanted to inform you that {{ $data['user']->getFullName() }} has completed
    payment of rental request for {{ $data['listing']->getFullName() }}. </p>

    <p>{{ $data['user']->getFullName() }} has paid the payment for against the {{ $data['listing']->getFullName() }}, Please review</p> --}}

<p>  {{ $data['user']->getFullName() }} has paid the payment against the {{ $data['listing']->getFullName() }}, Please review</p>
{{-- <p> Your payment for the order of the {{ $data['listing']->getFullName() }} has been approved by the admin, please contact with the owner to take the car</p> --}}

<p>Best regards,</p>

<p>Clutch</p>
