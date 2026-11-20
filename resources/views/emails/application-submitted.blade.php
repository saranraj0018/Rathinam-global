@component('mail::message')
{{-- Logo embedded inside the e-mail itself (CID), so it shows even when the site URL is blocked --}}
@isset($message)
<p style="text-align:center; margin:0 0 20px;">
<img src="{{ $message->embed(public_path('images/logo.png')) }}" alt="Rathinam Global Deemed to be University" width="220" style="max-width:220px; height:auto; display:inline-block;">
</p>
@endisset

# Congratulations!

You have been successfully registered for the **Ph.D. programme** at
**Rathinam Global Deemed to be University**.

@if(!empty($app->full_name))
**Applicant Name:** {{ $app->full_name }}
@endif

@if(!empty($app->application_no))
**Application Number:** {{ $app->application_no }}
@endif

Our admissions team will review your application and contact you.

If this e-mail landed in your **Spam** or **Junk** folder, please mark it as **Not Spam**
so that you receive our future updates in your inbox.

Thank you for applying.

Regards,<br>
Admissions Office<br>
Rathinam Global Deemed to be University
@endcomponent
