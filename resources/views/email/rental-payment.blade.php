@if ($recipientType === 'user')
    <p>Dear {{ $data['user']->getFullName() }}</p>
    <p>Your order for the {{ $data['listing']->getFullName() }} has been approved. Please pay for it.</p>
    <p>
        <a href="{{ $data['route'] }}">Pay Now</a>
    </p>
@elseif($recipientType === 'admin')
    Order for the {{ $data['listing']->getFullName() }} by the {{ $data['user']->getFullName() }} has been approved by
    {{ $data['owner']->getFullName() }}
@endif

<p>Best regards,</p>

<p>Clutch</p>
