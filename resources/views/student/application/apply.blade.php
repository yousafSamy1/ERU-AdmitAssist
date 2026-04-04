@extends('layouts.student')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white p-4 text-center rounded-top-4">
            <h2 class="mb-0 fw-bold"><i data-feather="file-text" class="me-2"></i> University Application Form</h2>
            <p class="mb-0 text-white-50">Please fill out all required fields carefully and upload the necessary documents.</p>
        </div>
        <div class="card-body p-4 p-md-5">
            
            @if($errors->any())
                <div class="alert alert-danger rounded-3 shadow-sm border-0">
                    <h5 class="alert-heading fw-bold"><i data-feather="alert-triangle" class="me-2"></i>Please fix the following errors:</h5>
                    <ul class="mb-0 mb-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('student.application.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Section 1: Personal Information -->
                <h4 class="text-primary mt-4 mb-3 border-bottom pb-2">1. Personal Information</h4>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $user->name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Last Name *</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date of Birth *</label>
                        <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Gender *</label>
                        <select name="gender" id="gender_select" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nationality *</label>
                        <select name="nationality" id="nationality_select" class="form-select" required>
                            <option value="">Select Nationality</option>
                            <option value="Egyptian" {{ old('nationality') == 'Egyptian' ? 'selected' : '' }}>Egyptian</option>
                            <option value="Other" {{ old('nationality') == 'Other' ? 'selected' : '' }}>Other (International)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Country of Residence *</label>
                        <input type="text" name="country_of_residence" class="form-control" value="{{ old('country_of_residence') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">City *</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone Number *</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $user->phone) }}" required>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address *</label>
                        <textarea name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email Address *</label>
                        <input type="email" name="email_address" class="form-control" value="{{ old('email_address', $user->email) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Emergency Contact Name *</label>
                        <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Emergency Contact Phone *</label>
                        <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone') }}" required>
                    </div>
                </div>

                <!-- Section 2: Identification -->
                <h4 class="text-primary mt-5 mb-3 border-bottom pb-2">2. Identification Information</h4>
                <div class="row g-3">
                    <div class="col-md-6" id="egyptian_id_div">
                        <label class="form-label fw-semibold">National ID Number (For Egyptian Students)</label>
                        <input type="text" name="national_id_number" class="form-control" value="{{ old('national_id_number') }}">
                    </div>
                    <div class="col-md-6 international-fields d-none">
                        <label class="form-label fw-semibold">Passport Number (For International Students)</label>
                        <input type="text" name="passport_number" class="form-control" value="{{ old('passport_number') }}">
                    </div>
                    <div class="col-md-6 international-fields d-none">
                        <label class="form-label fw-semibold">Passport Expiry Date</label>
                        <input type="date" name="passport_expiry_date" class="form-control" value="{{ old('passport_expiry_date') }}">
                    </div>
                    <div class="col-md-6 international-fields d-none">
                        <label class="form-label fw-semibold">Country of Passport Issue</label>
                        <input type="text" name="country_of_passport_issue" class="form-control" value="{{ old('country_of_passport_issue') }}">
                    </div>
                </div>

                <!-- Section 3: Academic -->
                <h4 class="text-primary mt-5 mb-3 border-bottom pb-2">3. Academic Information</h4>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">High School Name *</label>
                        <input type="text" name="high_school_name" class="form-control" value="{{ old('high_school_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">High School Country *</label>
                        <input type="text" name="high_school_country" class="form-control" value="{{ old('high_school_country') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Graduation Year *</label>
                        <input type="number" name="high_school_graduation_year" class="form-control" min="1990" max="2030" value="{{ old('high_school_graduation_year') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Certificate Type *</label>
                        <select name="high_school_certificate_type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="Thanaweya Amma">Thanaweya Amma</option>
                            <option value="IGCSE">IGCSE</option>
                            <option value="American Diploma">American Diploma</option>
                            <option value="IB">IB</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">High School Score / GPA *</label>
                        <input type="text" name="high_school_score" class="form-control" placeholder="e.g. 95% or 3.8" value="{{ old('high_school_score') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Major / Program Applying For *</label>
                        <input type="text" name="major_applied_for" class="form-control" value="{{ old('major_applied_for') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Preferred Faculty / Department *</label>
                        <select name="preferred_faculty" class="form-select" required>
                            <option value="">Select Faculty</option>
                            <option value="Faculty of Medicine">Faculty of Medicine</option>
                            <option value="Faculty of Dentistry">Faculty of Dentistry</option>
                            <option value="Faculty of Pharmacy">Faculty of Pharmacy</option>
                            <option value="Faculty of Engineering">Faculty of Engineering</option>
                            <option value="Faculty of AI">Faculty of Artificial Intelligence</option>
                            <option value="Faculty of Business">Faculty of Business</option>
                        </select>
                    </div>
                </div>

                <!-- Section 4: Required Documents -->
                <h4 class="text-primary mt-5 mb-3 border-bottom pb-2">4. Required Documents</h4>
                <p class="text-muted small">Max 5MB per file. Formats: JPG, PNG, PDF.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Personal Photo *</label>
                        <input type="file" name="personal_photo" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Birth Certificate *</label>
                        <input type="file" name="birth_certificate" class="form-control" required>
                    </div>
                    <div class="col-md-6 egyptian-fields">
                        <label class="form-label fw-semibold">National ID Card (Front) *</label>
                        <input type="file" name="national_id_front" class="form-control">
                    </div>
                    <div class="col-md-6 egyptian-fields">
                        <label class="form-label fw-semibold">National ID Card (Back) *</label>
                        <input type="file" name="national_id_back" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">High School Certificate *</label>
                        <input type="file" name="high_school_certificate" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">High School Transcript *</label>
                        <input type="file" name="high_school_transcript" class="form-control" required>
                    </div>
                </div>

                <!-- Section 5: International Documents -->
                <div class="international-fields d-none">
                    <h4 class="text-primary mt-5 mb-3 border-bottom pb-2">5. International Student Documents</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Passport Copy *</label>
                            <input type="file" name="passport_copy" class="form-control" id="passport_copy">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student Visa (if available)</label>
                            <input type="file" name="student_visa" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Translated High School Certificate *</label>
                            <input type="file" name="translated_high_school_certificate" class="form-control" id="translated_high_school_certificate">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Certificate Equivalency (Ministry of Education) *</label>
                            <input type="file" name="certificate_equivalency" class="form-control" id="certificate_equivalency">
                        </div>
                    </div>
                </div>

                <!-- Section 6: Optional Documents -->
                <h4 class="text-primary mt-5 mb-3 border-bottom pb-2">6. Optional Documents</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">English Language Certificate</label>
                        <input type="file" name="english_language_certificate" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Personal Statement</label>
                        <input type="file" name="personal_statement" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Recommendation Letter</label>
                        <input type="file" name="recommendation_letter" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">CV / Resume</label>
                        <input type="file" name="cv_resume" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Certificates of Achievement</label>
                        <input type="file" name="certificates_of_achievement" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sports Certificates</label>
                        <input type="file" name="sports_certificates" class="form-control">
                    </div>
                </div>

                <!-- Section 7: Medical & Military -->
                <h4 class="text-primary mt-5 mb-3 border-bottom pb-2">7. Medical & Military Information</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Medical Check Report</label>
                        <input type="file" name="medical_check_report" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vaccination Record</label>
                        <input type="file" name="vaccination_record" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Any Medical Conditions?</label>
                        <textarea name="any_medical_conditions" rows="2" class="form-control" placeholder="Describe if any...">{{ old('any_medical_conditions') }}</textarea>
                    </div>
                </div>

                <div class="row g-3 mt-2 military-fields d-none">
                    <div class="col-md-12">
                        <div class="alert alert-warning border-0 shadow-sm rounded-3">
                            <h6 class="fw-bold mb-1"><i data-feather="shield" class="me-2"></i> Military Status (For Egyptian Male Students)</h6>
                            <p class="mb-2 small">Please upload Form 2 or Form 6 Military documentation.</p>
                            <input type="file" name="military_status_document" class="form-control form-control-sm w-50" id="military_doc">
                        </div>
                    </div>
                </div>

                <div class="mt-5 text-center">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                        <i data-feather="check-circle" class="me-2"></i> Submit Application
                    </button>
                    <p class="text-muted mt-3 small">By submitting, you confirm that all provided information is accurate.</p>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nationalitySelect = document.getElementById('nationality_select');
        const genderSelect = document.getElementById('gender_select');
        
        const intlFields = document.querySelectorAll('.international-fields');
        const egyFields = document.querySelectorAll('.egyptian-fields');
        const milFields = document.querySelectorAll('.military-fields');

        // Required toggles
        const intlInputs = ['passport_copy', 'translated_high_school_certificate', 'certificate_equivalency'];
        
        function updateFormFields() {
            const isEgy = nationalitySelect.value === 'Egyptian';
            const isMale = genderSelect.value === 'Male';

            // International vs Egyptian
            if(nationalitySelect.value !== '') {
                if(isEgy) {
                    intlFields.forEach(el => el.classList.add('d-none'));
                    egyFields.forEach(el => el.classList.remove('d-none'));
                    intlInputs.forEach(id => {
                        let f = document.getElementById(id);
                        if(f) f.removeAttribute('required');
                    });
                    document.querySelector('input[name="national_id_front"]').setAttribute('required', 'required');
                    document.querySelector('input[name="national_id_back"]').setAttribute('required', 'required');
                } else {
                    intlFields.forEach(el => el.classList.remove('d-none'));
                    egyFields.forEach(el => el.classList.add('d-none'));
                    intlInputs.forEach(id => {
                        let f = document.getElementById(id);
                        if(f) f.setAttribute('required', 'required');
                    });
                    document.querySelector('input[name="national_id_front"]').removeAttribute('required');
                    document.querySelector('input[name="national_id_back"]').removeAttribute('required');
                }
            }

            // Military status (Egyptian + Male)
            if (isEgy && isMale) {
                milFields.forEach(el => el.classList.remove('d-none'));
                document.getElementById('military_doc').setAttribute('required', 'required');
            } else {
                milFields.forEach(el => el.classList.add('d-none'));
                document.getElementById('military_doc').removeAttribute('required');
            }
        }

        nationalitySelect.addEventListener('change', updateFormFields);
        genderSelect.addEventListener('change', updateFormFields);
        
        // Initial run for old() values
        updateFormFields();
    });
</script>
@endpush
@endsection
