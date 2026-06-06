@if ($data['status'] == 'checkedout')
    <p>The {{ $data['listing']->getFullName() }} is handed over to the {{ $data['user']->getFullName() }} by
        {{ $data['owner']->getFullName() }}
    </p>
@elseif($data['status'] == 'checkedin')
    <p>The {{ $data['listing']->getFullName() }} is returned to the {{ $data['owner']->getFullName() }} by
        {{ $data['user']->getFullName() }}</p>
@endif



<p>Best regards,</p>

<p>Clutch</p>
