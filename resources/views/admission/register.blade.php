<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ERU Admission | Egyptian Russian University</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --eru-red: #cc0000;
    --eru-blue: #003366;
    --eru-gold: #c5a059;
    --eru-dark: #1a1a1a;
    --eru-light: #f8f9fa;
}

body {
    font-family: 'Outfit', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    position: relative;
}

/* VIDEO BACKGROUND */
#bg-video{
    position: fixed;
    right: 0;
    bottom: 0;
    min-width: 100%;
    min-height: 100%;
    object-fit: cover;
    z-index: -2;
}

/* Overlay فوق الفيديو */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: rgba(0, 20, 50, 0.55);
    z-index: -1;
}

.container {
    position: relative;
    z-index: 1;
}

.container {
    background: rgba(255, 255, 255, 0.95);
    padding: 3rem;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 500px;
    backdrop-filter: blur(10px);
    margin: 20px;
}

.logo-container {
    text-align: center;
    margin-bottom: 2rem;
}

.logo-container h1 {
    color: var(--eru-blue);
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.logo-container p {
    color: var(--eru-gold);
    margin: 5px 0 0;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--eru-dark);
    font-weight: 600;
    font-size: 0.9rem;
}

input, select, textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e1e1;
    border-radius: 10px;
    font-family: inherit;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--eru-blue);
    box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
}

.btn-submit {
    width: 100%;
    padding: 14px;
    background-color: var(--eru-blue);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 1rem;
}

.btn-submit:hover {
    background-color: #002244;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.alert {
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>
</head>

<body>

<!-- VIDEO BACKGROUND -->
<video autoplay muted loop id="bg-video">
    <source src="{{ asset('videos/eru_campus.mp4') }}" type="video/mp4">
</video>

<div class="container">

<div class="logo-container">
<img src="/images/eru_logo.jpg" alt="ERU Logo"
style="width: 90px; height: 90px; object-fit: contain; border-radius: 50%; border: 3px solid #003366; margin-bottom: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">

<h1>Egyptian Russian University</h1>
<p>Admission Portal</p>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
<ul style="margin: 0; padding-left: 20px;">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('admission.register.store') }}" method="POST">
@csrf

<div class="form-group">
<label for="full_name">Full Name</label>
<input type="text" name="full_name" id="full_name" required placeholder="Enter your full name">
</div>

<div class="form-group">
<label for="email">Email Address</label>
<input type="email" name="email" id="email" required placeholder="Enter your email">
</div>

<div class="form-group">
<label for="phone">Phone Number</label>
<input type="text" name="phone" id="phone" required placeholder="Enter your phone number">
</div>

<div class="form-group">
<label for="high_school_grade">High School Grade (%)</label>
<input type="text" name="high_school_grade" id="high_school_grade" required placeholder="e.g. 95%">
</div>

<div class="form-group">
<label for="major_interest">Major Interest</label>
<select name="major_interest" id="major_interest" required>
<option value="" disabled selected>Select a faculty</option>
<option value="Engineering">Faculty of Engineering</option>
<option value="Pharmacy">Faculty of Pharmacy</option>
<option value="Oral and Dental Medicine">Faculty of Oral and Dental Medicine</option>
<option value="Management, Professional Technology and Computers">Faculty of Management, Professional Technology and Computers</option>
<option value="Artificial Intelligence">Faculty of Artificial Intelligence</option>
<option value="Fine Arts">Faculty of Fine Arts</option>
</select>
</div>

<div class="form-group">
<label for="message">Additional Message (Optional)</label>
<textarea name="message" id="message" rows="3" placeholder="Tell us more about yourself"></textarea>
</div>

<button type="submit" class="btn-submit">Submit Application</button>

<div style="text-align: center; margin-top: 1.5rem;">
<p style="color: #666; font-size: 0.9rem; margin: 0;">Already registered?</p>

<a href="{{ route('login') }}"
style="color: var(--eru-blue); font-weight: 700; text-decoration: none; font-size: 1rem;">
Log in here →
</a>

</div>

</form>
</div>

</body>
</html>