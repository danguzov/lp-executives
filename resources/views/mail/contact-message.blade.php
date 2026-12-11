From: {!! $senderName !!} {!! $senderEmail !!}

Name: {!! $senderName !!}
Email: {!! $senderEmail !!}
@if (filled($company))
Company: {!! $company !!}
@endif
@if (filled($phone))
Phone: {!! $phone !!}
@endif
@if (filled($messageBody))

Message:
{!! $messageBody !!}
@endif

-- 
This is a notification that a contact form was submitted on your website (LP Executives {{ $siteUrl }}).
