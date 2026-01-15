@component('mail::message')
# New message from {{ $contact->name }}

**Email to:** {{ $contact->email }}

**Message:**
{{ $contact->message }}

Best Regards,
{{ config('app.name') }}
@endcomponent
