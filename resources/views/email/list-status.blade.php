@if ($data['status'] == 'suspend')
    <p>Your List {{ $data['listing']->getFullName() }} is suspend by Admin.</p>
@elseif($data['status'] == 'approved')
    <p>Your List {{ $data['listing']->getFullName() }} is Active by Admin.</p>
@endif



<p>Best regards,</p>

<p>Clutch</p>
