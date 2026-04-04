<x-mail::message>
# <div style="text-align: center;"><img src="{{ $message->embed(public_path('images/eru_logo.jpg')) }}" alt="ERU Logo" style="width: 80px; height: 80px; border-radius: 50%;"></div>
<h2 style="text-align: center; color: #198754;">Final Admission Confirmed!</h2>

Dear **{{ $application->first_name }} {{ $application->last_name }}**,

We are thrilled to inform you that your payment for application **#APP-{{ str_pad($application->id, 4, '0', STR_PAD_LEFT) }}** has been successfully verified by our finance department.

**You are now officially admitted to the {{ $application->preferred_faculty }}!** 🎉

### Important Final Step
Please visit the university campus within the next **3 Days** to:
1. Submit your original physical documents.
2. Sign your final enrollment papers.
3. Collect your official ERU Student ID card.

@if($application->admin_message)
<x-mail::panel>
**Note from Admission Office:**<br>
{{ $application->admin_message }}
</x-mail::panel>
@endif

<x-mail::button :url="route('student.application.status')">
View Admission Status
</x-mail::button>

We look forward to welcoming you to the campus.

Best regards,  
**ERU Admission & Student Affairs**  
Egyptian Russian University
</x-mail::message>
