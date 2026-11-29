@extends('layouts.app')

@section('title', 'AI Smart Recording — SAVRA')
@section('page_title', 'AI Smart Recording')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Pencatatan Keuangan Bahasa Alami (AI Smart Recording)</h5>
        <p class="text-muted small mb-0">Ketik atau ucapkan kalimat transaksi sehari-hari Anda. AI SAVRA akan mengekstrak nominal, memisahkan pemasukan/pengeluaran, mencocokkan kategori, dan membuat draft sebelum Anda simpan.</p>
    </div>

    <div class="row g-4">
        
        <!-- Left: Input Prompt Area -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-chat-left-dots text-teal me-2"></i>Teks / Percakapan Transaksi</h6>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Natural Language</span>
                </div>

                <div class="mb-3">
                    <textarea id="aiPromptInput" class="form-control" rows="5" placeholder="Contoh: Tadi pagi saya menerima gaji Rp5.000.000, lalu membeli makan siang Rp25.000 dan kopi Rp12.000."></textarea>
                </div>

                <!-- One-click Demo Templates -->
                <div class="mb-3">
                    <small class="text-muted fw-semibold d-block mb-2">Contoh Kalimat Siap Pakai:</small>
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill py-1 px-2" style="font-size: 0.75rem;" onclick="setTemplate(1)">
                            Gaji + Makan siang + Kopi
                        </button>
                        <button type="button" class="btn btn-sm btn-light border rounded-pill py-1 px-2" style="font-size: 0.75rem;" onclick="setTemplate(2)">
                            Isi bensin 50rb & belanja 150rb
                        </button>
                        <button type="button" class="btn btn-sm btn-light border rounded-pill py-1 px-2" style="font-size: 0.75rem;" onclick="setTemplate(3)">
                            Bonus proyek 2.5 juta
                        </button>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" id="micBtn" class="btn btn-savra-outline" onclick="toggleVoiceRecognition()" title="Rekam Suara (Speech-to-Text)">
                        <i class="bi bi-mic"></i>
                    </button>
                    <button type="button" id="parseBtn" class="btn btn-savra-teal flex-grow-1" onclick="parseNaturalLanguage()">
                        <span id="btnSpinner" class="spinner-border spinner-border-sm d-none me-1"></span>
                        <i class="bi bi-cpu me-1" id="btnIcon"></i> Ekstrak Draft Transaksi
                    </button>
                </div>

                <div class="mt-4 p-3 rounded-4 small text-muted" style="background: rgba(32,184,168,0.07); border: 1px solid rgba(32,184,168,0.18); backdrop-filter: blur(8px);">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    <strong>Aturan Keamanan AI:</strong> Transaksi tidak akan disimpan ke database sampai Anda meninjau draft dan menekan tombol konfirmasi.
                </div>
            </div>
        </div>

        <!-- Right: Draft Transactions & Confirmation -->
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between">
                
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0 text-white"><i class="bi bi-card-checklist text-teal me-2"></i>Draft Transaksi Terdeteksi</h6>
                        <span id="draftCountBadge" class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.08); color: #CBD5E1; border: 1px solid rgba(255,255,255,0.14);">0 Draft</span>
                    </div>

                    <!-- Empty State -->
                    <div id="draftEmptyState" class="text-center py-5 text-muted">
                        <i class="bi bi-robot fs-1 text-muted mb-2 d-block"></i>
                        <h6 class="fw-bold text-white">Belum Ada Draft</h6>
                        <p class="small mb-0">Tuliskan kalimat transaksi Anda di sebelah kiri lalu klik "Ekstrak Draft Transaksi".</p>
                    </div>

                    <!-- Form with extracted editable items -->
                    <form id="confirmDraftForm" action="{{ route('user.ai.smart_recording.confirm') }}" method="POST" class="d-none">
                        @csrf
                        <div id="draftContainer" class="d-flex flex-column gap-3 mb-4">
                            <!-- Injected dynamically via JS -->
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top border-white border-opacity-10">
                            <button type="button" class="btn btn-outline-secondary rounded-3 text-white" onclick="clearDrafts()">
                                Bersihkan Draft
                            </button>
                            <button type="submit" class="btn btn-savra-teal px-4">
                                <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi & Simpan ke Database
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    const availableCategories = {!! json_encode($categories) !!};

    function setTemplate(idx) {
        const input = document.getElementById('aiPromptInput');
        if (idx === 1) {
            input.value = "Tadi pagi saya menerima gaji Rp5.000.000, lalu membeli makan siang Rp25.000 dan kopi Rp12.000.";
        } else if (idx === 2) {
            input.value = "Isi bensin pertamax 50rb di spbu dan belanja bulanan di supermarket 150 ribu.";
        } else if (idx === 3) {
            input.value = "Alhamdulillah dapat transfer fee freelance desain web sebesar 2.5 juta hari ini.";
        }
    }

    async function parseNaturalLanguage() {
        const promptText = document.getElementById('aiPromptInput').value.trim();
        if (promptText.length < 4) {
            alert('Silakan tuliskan kalimat transaksi terlebih dahulu.');
            return;
        }

        const parseBtn = document.getElementById('parseBtn');
        const spinner = document.getElementById('btnSpinner');
        const icon = document.getElementById('btnIcon');

        parseBtn.disabled = true;
        spinner.classList.remove('d-none');
        icon.classList.add('d-none');

        try {
            const res = await fetch("{{ route('user.ai.smart_recording.parse') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                },
                body: JSON.stringify({ prompt: promptText })
            });

            const data = await res.json();

            if (data.success && data.drafts && data.drafts.length > 0) {
                renderDrafts(data.drafts);
            } else {
                alert('AI tidak menemukan transaksi yang jelas. Coba sebutkan nominal (contoh: Rp 50.000 atau 50rb).');
            }
        } catch (e) {
            alert('Terjadi kesalahan saat memproses data AI.');
        } finally {
            parseBtn.disabled = false;
            spinner.classList.add('d-none');
            icon.classList.remove('d-none');
        }
    }

    function renderDrafts(drafts) {
        const container = document.getElementById('draftContainer');
        const emptyState = document.getElementById('draftEmptyState');
        const form = document.getElementById('confirmDraftForm');
        const countBadge = document.getElementById('draftCountBadge');

        container.innerHTML = '';
        emptyState.classList.add('d-none');
        form.classList.remove('d-none');
        countBadge.innerText = `${drafts.length} Draft Siap Disimpan`;
        countBadge.className = "badge bg-teal-subtle text-teal rounded-pill";

        drafts.forEach((draft, idx) => {
            let catOptions = '';
            availableCategories.forEach(cat => {
                const selected = (draft.category_id && draft.category_id == cat.id) || (!draft.category_id && cat.type === draft.type) ? 'selected' : '';
                catOptions += `<option value="${cat.id}" ${selected}>${cat.name} (${cat.type})</option>`;
            });

            const html = `
                <div class="p-3 rounded-4 position-relative" id="draftItem${idx}" style="background: rgba(13, 23, 38, 0.78); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 4px 16px rgba(0,0,0,0.3); border-left: 4px solid ${draft.type === 'income' ? '#20B8A8' : '#F27886'} !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge ${draft.type === 'income' ? 'bg-success' : 'bg-danger'} rounded-pill text-uppercase">
                            ${draft.type === 'income' ? 'Pemasukan' : 'Pengeluaran'}
                        </span>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="document.getElementById('draftItem${idx}').remove()">
                            <i class="bi bi-x-circle"></i> Hapus Draft
                        </button>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nominal (Rp)</label>
                            <input type="number" step="any" min="1" name="transactions[${idx}][amount]" class="form-control form-control-sm font-monospace fw-bold" value="${draft.amount}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="transactions[${idx}][category_id]" class="form-select form-select-sm" required>
                                ${catOptions}
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <input type="text" name="transactions[${idx}][description]" class="form-control form-control-sm" value="${draft.description || ''}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal</label>
                            <input type="date" name="transactions[${idx}][transaction_date]" class="form-control form-control-sm" value="${draft.transaction_date}" required>
                        </div>
                        <input type="hidden" name="transactions[${idx}][type]" value="${draft.type}">
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        });
    }

    function clearDrafts() {
        document.getElementById('draftContainer').innerHTML = '';
        document.getElementById('confirmDraftForm').classList.add('d-none');
        document.getElementById('draftEmptyState').classList.remove('d-none');
        document.getElementById('draftCountBadge').innerText = '0 Draft';
        document.getElementById('draftCountBadge').className = 'badge rounded-pill px-3 py-1';
        document.getElementById('draftCountBadge').style.background = 'rgba(255,255,255,0.08)';
        document.getElementById('draftCountBadge').style.color = '#CBD5E1';
        document.getElementById('draftCountBadge').style.border = '1px solid rgba(255,255,255,0.14)';
    }

    // Web Speech API Voice Recognition
    let recognition;
    function toggleVoiceRecognition() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SpeechRecognition) {
            alert('Browser Anda tidak mendukung Web Speech API. Gunakan Google Chrome untuk merekam suara.');
            return;
        }

        const micBtn = document.getElementById('micBtn');

        if (!recognition) {
            recognition = new SpeechRecognition();
            recognition.lang = 'id-ID';
            recognition.continuous = false;
            recognition.interimResults = false;

            recognition.onstart = function() {
                micBtn.classList.add('btn-danger', 'text-white');
                micBtn.classList.remove('btn-savra-outline');
            };

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                const input = document.getElementById('aiPromptInput');
                input.value = (input.value ? input.value + ' ' : '') + transcript;
            };

            recognition.onend = function() {
                micBtn.classList.remove('btn-danger', 'text-white');
                micBtn.classList.add('btn-savra-outline');
            };

            recognition.onerror = function() {
                micBtn.classList.remove('btn-danger', 'text-white');
                micBtn.classList.add('btn-savra-outline');
            };
        }

        recognition.start();
    }
</script>
@endpush
