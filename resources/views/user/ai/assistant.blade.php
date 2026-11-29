@extends('layouts.app')

@section('title', 'AI Finance Assistant — SAVRA')
@section('page_title', 'AI Finance Assistant')

@section('content')
<div class="container-fluid px-0">
    
    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
            
            <div class="savra-card d-flex flex-column" style="height: 78vh;">
                
                <!-- Chat Header -->
                <div class="p-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between" style="background: rgba(13, 23, 38, 0.65);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: linear-gradient(135deg, #10B981 0%, #20B8A8 100%); color: #0A1220; box-shadow: 0 0 16px rgba(32,184,168,0.4);">
                            <i class="bi bi-robot fs-5 fw-bold"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-white" style="font-family: var(--savra-heading-font);">SAVRA AI Consultant</h6>
                            <small class="text-teal d-flex align-items-center gap-1">
                                <span class="badge rounded-circle p-1 bg-success" style="box-shadow: 0 0 8px #10B981;"></span> Online &amp; Terkoneksi Data Finansial
                            </small>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-3 py-1 font-monospace" style="font-size: 0.72rem; background: rgba(32,184,168,0.12); color: #8CE6C0; border: 1px solid rgba(32,184,168,0.3);">
                        <i class="bi bi-shield-check me-1"></i> Real Data Grounded
                    </span>
                </div>

                <!-- Chat Messages Body -->
                <div id="chatMessages" class="p-4 flex-grow-1 overflow-auto d-flex flex-column gap-3" style="background: rgba(10, 18, 32, 0.45);">
                    
                    <!-- Welcome Bot Message -->
                    <div class="d-flex gap-2" style="max-width: 85%;">
                        <div class="avatar-pill flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.82rem; background: linear-gradient(135deg, #20B8A8 0%, #8CE6C0 100%); color: #0A1220; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            AI
                        </div>
                        <div class="p-3 rounded-4 shadow-sm" style="background: rgba(16, 29, 51, 0.88); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12); color: #E2EAF2; font-size: 0.9rem; line-height: 1.5; box-shadow: 0 8px 24px rgba(0,0,0,0.4);">
                            Halo <strong class="text-white">{{ $user->name }}</strong>! Saya konsultan keuangan cerdas SAVRA. Saya memiliki akses aman ke ringkasan arus kas, saldo, anggaran, dan target tabungan Anda.<br><br>
                            Anda dapat bertanya mengenai kondisi keuangan terkini, rekomendasi belanja, batas aman harian, maupun pos pengeluaran terbesar. Apa yang ingin Anda diskusikan?
                        </div>
                    </div>

                </div>

                <!-- Suggested Quick Queries -->
                <div class="px-3 pt-2 pb-2 border-top border-white border-opacity-10 d-flex flex-wrap gap-2" style="background: rgba(10, 18, 32, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);">
                    <button type="button" class="btn btn-sm rounded-pill py-1 px-3 shadow-sm" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(32,184,168,0.35); color: #8CE6C0; font-size: 0.775rem;" onclick="sendQuickPrompt('Bagaimana kondisi keuangan saya bulan ini?')">
                        📊 Kondisi keuangan saya
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill py-1 px-3 shadow-sm" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(32,184,168,0.35); color: #8CE6C0; font-size: 0.775rem;" onclick="sendQuickPrompt('Apa kategori pengeluaran terbesar saya?')">
                        🔥 Kategori pengeluaran terbesar
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill py-1 px-3 shadow-sm" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(32,184,168,0.35); color: #8CE6C0; font-size: 0.775rem;" onclick="sendQuickPrompt('Berapa batas pengeluaran harian aman saya?')">
                        🛡️ Batas belanja harian aman
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill py-1 px-3 shadow-sm" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(32,184,168,0.35); color: #8CE6C0; font-size: 0.775rem;" onclick="sendQuickPrompt('Apakah saya masih bisa membeli barang seharga 500 ribu?')">
                        🛍️ Apakah bisa beli 500rb?
                    </button>
                </div>

                <!-- Chat Input Area -->
                <div class="p-3 border-top border-white border-opacity-10" style="background: rgba(10, 18, 32, 0.85); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);">
                    <form id="chatForm" onsubmit="event.preventDefault(); submitChatMessage();" class="d-flex gap-2">
                        <input type="text" id="chatInput" class="form-control rounded-pill px-3 py-2" placeholder="Tanyakan apa saja seputar keuangan Anda..." autocomplete="off" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.14); color: #FFFFFF;">
                        <button type="submit" id="sendBtn" class="btn btn-savra-teal rounded-circle p-2 d-flex align-items-center justify-content-center shadow" style="width: 44px; height: 44px;" title="Kirim">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function sendQuickPrompt(text) {
        document.getElementById('chatInput').value = text;
        submitChatMessage();
    }

    async function submitChatMessage() {
        const input = document.getElementById('chatInput');
        const text = input.value.trim();
        if (!text) return;

        const chatBox = document.getElementById('chatMessages');
        const sendBtn = document.getElementById('sendBtn');

        // Append User Message
        const userHtml = `
            <div class="d-flex gap-2 justify-content-end" style="max-width: 85%; align-self: flex-end;">
                <div class="p-3 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #20B8A8 0%, #8CE6C0 100%); color: #0A1220; font-weight: 600; font-size: 0.9rem; box-shadow: 0 4px 18px rgba(32,184,168,0.35);">
                    ${escapeHtml(text)}
                </div>
            </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', userHtml);
        input.value = '';
        chatBox.scrollTop = chatBox.scrollHeight;

        // Append Loading State
        const loadingId = 'loading-' + Date.now();
        const loadingHtml = `
            <div class="d-flex gap-2" id="${loadingId}" style="max-width: 85%;">
                <div class="avatar-pill flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.82rem; background: linear-gradient(135deg, #20B8A8 0%, #8CE6C0 100%); color: #0A1220; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    AI
                </div>
                <div class="p-3 rounded-4 shadow-sm" style="background: rgba(16, 29, 51, 0.7); border: 1px solid rgba(255,255,255,0.09); color: #94A3B8; font-size: 0.85rem;">
                    <span class="spinner-grow spinner-grow-sm text-teal me-1"></span> Menganalisis data keuangan Anda...
                </div>
            </div>
        `;
        chatBox.insertAdjacentHTML('beforeend', loadingHtml);
        chatBox.scrollTop = chatBox.scrollHeight;
        sendBtn.disabled = true;

        try {
            const res = await fetch("{{ route('user.ai.assistant.chat') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                },
                body: JSON.stringify({ message: text })
            });

            const data = await res.json();
            document.getElementById(loadingId).remove();

            if (data.success && data.data) {
                const answer = data.data.answer.replace(/\n/g, '<br>');
                const botHtml = `
                    <div class="d-flex gap-2" style="max-width: 85%;">
                        <div class="avatar-pill flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.82rem; background: linear-gradient(135deg, #20B8A8 0%, #8CE6C0 100%); color: #0A1220; font-weight: 800; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            AI
                        </div>
                        <div class="p-3 rounded-4 shadow-sm" style="background: rgba(16, 29, 51, 0.88); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12); color: #E2EAF2; font-size: 0.9rem; line-height: 1.5; box-shadow: 0 8px 24px rgba(0,0,0,0.4);">
                            ${answer}
                        </div>
                    </div>
                `;
                chatBox.insertAdjacentHTML('beforeend', botHtml);
            }
        } catch (e) {
            document.getElementById(loadingId).remove();
            const errHtml = `
                <div class="d-flex gap-2" style="max-width: 85%;">
                    <div class="avatar-pill flex-shrink-0 bg-danger text-white" style="width: 34px; height: 34px; font-size: 0.82rem; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        !
                    </div>
                    <div class="p-3 rounded-4 bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 shadow-sm" style="font-size: 0.85rem;">
                        Maaf, terjadi kendala saat menghubungkan ke asisten AI. Silakan coba kembali.
                    </div>
                </div>
            `;
            chatBox.insertAdjacentHTML('beforeend', errHtml);
        } finally {
            sendBtn.disabled = false;
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }
</script>
@endpush
