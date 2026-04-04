@extends('layouts.student')

@section('content')
<div class="row g-4" id="main-chat-container">
    
    <!-- Hero Header -->
    <div class="col-12">
        <div class="card bg-primary text-white p-5 border-0 shadow-lg" style="background: linear-gradient(135deg, #003366 0%, #001f3f 100%) !important; border-radius: 30px; overflow: hidden; position: relative;">
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <div class="col-lg-8">
                    <h1 class="display-6 fw-bold mb-2">ERU Admission Advisor</h1>
                    <p class="lead mb-0 op-8" id="hero-sub">Get instant answers about requirements and departments.</p>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <div class="bg-white p-2 rounded-circle d-inline-block shadow">
                       <img src="https://ui-avatars.com/api/?name=ERU&background=fff&color=003366&size=100" class="rounded-circle" alt="eru">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Box -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg d-flex flex-column" style="border-radius: 30px; height: 600px;">
            <div class="card-header bg-white border-0 p-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle rounded-circle p-2 me-3">
                        <i data-feather="cpu" class="text-primary" style="width: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Admission Advisor</h5>
                        <small id="ai-status" class="text-warning fw-medium">Connecting...</small>
                    </div>
                </div>
                <button class="btn btn-light btn-sm rounded-pill px-3" onclick="clearChat()">
                    <i data-feather="trash-2" class="icon-sm"></i>
                </button>
            </div>

            <div class="card-body p-0 flex-grow-1 bg-light position-relative" style="overflow: hidden;">
                <div id="chat-messages" class="p-4" style="height: 100%; overflow-y: auto; scroll-behavior: smooth;">
                    <!-- Messages will be injected here -->
                </div>
                
                <div id="typing-indicator" class="position-absolute bottom-0 start-0 p-4 w-100" style="display: none; background: linear-gradient(to top, rgba(248,250,252,1), rgba(248,250,252,0)); z-index: 5;">
                    <div class="d-flex align-items-center text-primary">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        <small class="fw-bold">Typing...</small>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 p-4">
                <div class="input-group p-1 border shadow-sm" style="border-radius: 50px; background: #fdfdfd;">
                    <input type="text" id="chat-query" class="form-control border-0 bg-transparent py-3 ps-4" placeholder="Type your question..." style="box-shadow: none !important;">
                    <button class="btn btn-primary rounded-pill px-4 me-1 d-flex align-items-center" id="send-btn" style="background: #003366; border: none;">
                        <i data-feather="send" style="width: 18px;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Side -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 mb-4" id="contact-info-card" style="border-radius: 25px; min-height: 200px;">
            <h6 class="fw-bold mb-3 text-primary">Contact Admissions</h6>
            <div id="contact-loader" class="text-center py-5">
                <div class="spinner-border text-muted opacity-25" role="status"></div>
            </div>
            <div id="contact-data" style="display: none;">
                <p class="small mb-2"><i data-feather="phone" class="icon-sm me-2"></i> <span id="c-phone"></span></p>
                <p class="small mb-2"><i data-feather="mail" class="icon-sm me-2"></i> <span id="c-mail">admission@eru.edu.eg</span></p>
                <p class="small mb-0"><i data-feather="map-pin" class="icon-sm me-2"></i> <span id="c-addr"></span></p>
            </div>
        </div>

        <div class="card bg-light border-0 p-4" style="border-radius: 25px;">
            <h6 class="fw-bold mb-3">Quick Actions</h6>
            <div class="d-grid gap-2">
                <button class="btn btn-white shadow-sm rounded-pill text-start btn-quick">Faculties available?</button>
                <button class="btn btn-white shadow-sm rounded-pill text-start btn-quick">Medicine fees?</button>
                <button class="btn btn-white shadow-sm rounded-pill text-start btn-quick">How to apply?</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let CURRENT_LANG = 'en';
const API_URL = "{{ env('AI_BACKEND_URL', 'http://127.0.0.1:8001') }}";

async function loadContact() {
    try {
        const res = await fetch(`${API_URL}/contact`);
        const data = await res.json();
        const loader = document.getElementById('contact-loader');
        const contactData = document.getElementById('contact-data');
        if (loader) loader.style.display = 'none';
        if (contactData) {
            contactData.style.display = 'block';
            document.getElementById('c-phone').innerText = data.mobile[0];
            document.getElementById('c-addr').innerText = CURRENT_LANG === 'ar' ? data.address_ar : data.address;
        }
        if (typeof feather !== 'undefined') feather.replace();
    } catch(e) {
        console.error("Failed to load contact info:", e);
    }
}

function startWelcome() {
    const msg = CURRENT_LANG === 'ar' 
        ? "مرحباً بك! أنا مستشارك الأكاديمي للقبول في الجامعة المصرية الروسية. كيف يمكنني مساعدتك اليوم؟"
        : "Welcome! I am your Academic Admission Advisor for ERU. How can I assist you today?";
    appendMsg(msg);
}

document.addEventListener('DOMContentLoaded', function() {
    loadContact();
    startWelcome();
    checkHealth();
});

const chatBox = document.getElementById('chat-messages');
const input = document.getElementById('chat-query');
const btn = document.getElementById('send-btn');
const typing = document.getElementById('typing-indicator');
const statusText = document.getElementById('ai-status');

async function checkHealth() {
    try {
        const res = await fetch(`${API_URL}/health`);
        if(res.ok) {
            statusText.innerText = CURRENT_LANG === 'ar' ? "متصل" : "Online";
            statusText.className = "text-success fw-medium";
        }
    } catch(e) {
        statusText.innerText = CURRENT_LANG === 'ar' ? "جارِ الاتصال..." : "Connecting...";
        statusText.className = "text-warning fw-medium";
    }
}
setInterval(checkHealth, 5000);
checkHealth();

function appendMsg(text, isUser = false) {
    const wrap = document.createElement('div');
    wrap.className = `d-flex mb-4 ${isUser ? 'justify-content-end' : ''}`;
    
    const avatar = isUser ? '' : `
        <div class="flex-shrink-0 me-3">
            <img src="https://ui-avatars.com/api/?name=ERU&background=003366&color=fff" class="rounded-circle shadow-sm" style="width: 40px; height: 40px;" alt="bot">
        </div>
    `;

    const userAvatar = isUser ? `
        <div class="flex-shrink-0 ms-3">
            <img src="{{ (!empty(Auth::user()->photo)) ? url('upload/admin_images/'.Auth::user()->photo) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=cc0000&color=fff' }}" class="rounded-circle shadow-sm" style="width: 40px; height: 40px;" alt="user">
        </div>
    ` : '';

    const style = isUser ? 'background: #003366; color: white; border-radius: 20px; border-top-right-radius: 0;' : 'background: white; border-radius: 20px; border-top-left-radius: 0; box-shadow: 0 5px 15px rgba(0,0,0,0.05);';

    wrap.innerHTML = `
        ${avatar}
        <div class="p-3" style="max-width: 80%; ${style}">
            <p class="mb-0 small">${text.replace(/\n/g, '<br>')}</p>
        </div>
        ${userAvatar}
    `;

    chatBox.appendChild(wrap);
    chatBox.scrollTop = chatBox.scrollHeight;
    feather.replace();
}

async function sendMessage() {
    const val = input.value.trim();
    if (!val) return;

    appendMsg(val, true);
    input.value = '';
    typing.style.display = 'block';

    try {
        const res = await fetch(`${API_URL}/chat`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: val })
        });
        const data = await res.json();
        typing.style.display = 'none';
        appendMsg(data.reply);
    } catch (e) {
        typing.style.display = 'none';
        appendMsg(CURRENT_LANG === 'ar' ? "عذراً، حدث خطأ في الاتصال بالمستشار." : "Sorry, could not connect to the advisor.");
    }
}

btn.addEventListener('click', sendMessage);
input.addEventListener('keypress', (e) => { if(e.key === 'Enter') sendMessage(); });
document.querySelectorAll('.btn-quick').forEach(b => {
    b.addEventListener('click', function() {
        input.value = this.innerText;
        sendMessage();
    });
});

function clearChat() {
    chatBox.innerHTML = '';
}
</script>
@endpush
@endsection
