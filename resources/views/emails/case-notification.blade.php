{{-- resources/views/emails/case-notification.blade.php --}}

@component('mail::layout')
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            VAWC System - Violence Against Women and Children
        @endcomponent
    @endslot

    # {{ $title }}

    Hello {{ $user->first_name }} {{ $user->last_name }},

    {!! nl2br(e($content)) !!}


    Case Reference:
    @if(isset($data['case_id']))
    Case ID: {{ $data['case_id'] }}
    @endif
    @if(isset($data['case_type']))
    Type: {{ $data['case_type'] }}
    @endif
    @if(isset($data['referral_agency']))
    Referred to: {{ $data['referral_agency'] }}
    @endif


    Important Contacts:
    Emergency: 911
    DSWD: (02) 8931-8101
    PNP Women & Children: 8722-0650

    If you have any questions, please contact your case officer.

    @slot('footer')
        @component('mail::footer')
            © {{ date('Y') }} VAWC System. All rights reserved.<br>
            This is an automated notification. Please do not reply to this email.
        @endcomponent
    @endslot
@endcomponent