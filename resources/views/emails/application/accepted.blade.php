<x-mail::message>
# <div style="text-align: center;"><img src="{{ $message->embed(public_path('images/eru_logo.jpg')) }}" alt="ERU Logo" style="width: 80px; height: 80px; border-radius: 50%;"></div>
<h2 style="text-align: center; color: #003366;">Application Accepted - Action Required</h2>

Dear **{{ $application->first_name }} {{ $application->last_name }}**,

Congratulations! Your admission application (**#APP-{{ str_pad($application->id, 4, '0', STR_PAD_LEFT) }}**) to the **{{ $application->preferred_faculty }}** at the Egyptian Russian University has been administratively **Accepted**.

### Next Steps (Payment & Verification)
To complete your admission process and secure your seat, please proceed to pay the required admission fees.

**Bank Account Details:**
- **Bank Name:** National Bank of Egypt (NBE)
- **Account Name:** Egyptian Russian University
- **Account Number:** 1234-5678-9012-3456
- **IBAN:** EG12345678901234567890

Once you have completed the transfer, please log in to your student portal and upload a clear picture/PDF of the **Payment Receipt**.

<x-mail::button :url="route('student.application.status')" color="success">
Upload Payment Receipt Now
</x-mail::button>

@if($application->admin_message)
<x-mail::panel>
**Message from Admission Office:**<br>
{{ $application->admin_message }}
</x-mail::panel>
@endif

If you have any questions, please contact the admission office at admission@eru.edu.eg.

Best regards,  
**ERU Admission Office**  
Egyptian Russian University
</x-mail::message>
