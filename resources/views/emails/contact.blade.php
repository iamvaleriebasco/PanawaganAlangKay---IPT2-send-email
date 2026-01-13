@component('mail::message')
# New message from {{ $contact->name }}

**Email:** {{ $contact->email }}

**Message:**
{{ $contact->message }}

Regards,
{{ config('app.name') }}
@endcomponent
