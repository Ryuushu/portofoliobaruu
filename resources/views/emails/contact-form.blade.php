@component('mail::message')
# {{ $locale ?? 'en' === 'en' ? 'New Contact Form Submission' : 'Pesan Baru dari Form Kontak' }}

**{{ $locale ?? 'en' === 'en' ? 'From' : 'Dari' }}:** {{ $contact->name }}

**Email:** {{ $contact->email }}

@if($contact->subject)
**{{ $locale ?? 'en' === 'en' ? 'Subject' : 'Subjek' }}:** {{ $contact->subject }}
@endif

---

{{ $contact->message }}

---

{{ $locale ?? 'en' === 'en' ? 'Received at' : 'Diterima pada' }}: {{ $contact->created_at->format('d M Y, H:i') }}

@component('mail::button', ['url' => url('/admin/contacts/' . $contact->id)])
{{ $locale ?? 'en' === 'en' ? 'View in Dashboard' : 'Lihat di Dashboard' }}
@endcomponent

{{ $locale ?? 'en' === 'en' ? 'Thanks' : 'Terima Kasih' }},<br>
{{ config('app.name') }}
@endcomponent
