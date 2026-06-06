{{-- <p>Dear {{$data['owner']->getFullName()}}</p>

<p>I hope this email finds you well. We wanted to inform you that there is a new rental request for your car. 
Someone is interested in renting your {{$data['listing']->getFullName()}} for the specified dates.</p>

<p>Here are the details of the request:</p>

<p>Renter's Name: {{$data['driver']->getFullName()}}</p>
<p>Contact Information: {{$data['driver']->email}}</p>
<p>Requested Rental Dates: {{$data['start_date']}} to {{$data['end_date']}}</p>

<p>Please take a moment to review the details and respond accordingly. You can either accept, decline, or contact the renter for further discussion. It's important to coordinate with the renter to finalize the rental details, such as pickup and drop-off arrangements, pricing, and any specific terms or conditions you may have.</p>

<p>If you have any questions or concerns regarding this request, please feel free to reach out to us. We're here to assist you throughout the process.</p>

<p>Thank you for using our platform for renting out your car. We appreciate your trust in our service.</p> --}}

{{$data['driver']->getFullName()}} Placed order for your {{$data['listing']->getFullName()}}, Please review the order 

<p>Best regards,</p>

<p>Clutch</p>