<x-mail::message>
# Welcome to Egyptian Russian University!

Dear {{ $user->name }},

Congratulations! We are pleased to inform you that your admission request has been **Accepted**.

You can now log in to our student portal using the following credentials:

**Email:** {{ $user->email }}  
**Password:** `{{ $password }}`

<x-mail::button :url="route('login')">
Login to Student Portal
</x-mail::button>

We look forward to seeing you on campus and supporting you throughout your academic journey.

Best regards,  
**ERU Admission Office**  
Egyptian Russian University
</x-mail::message>
