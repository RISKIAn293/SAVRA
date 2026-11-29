@extends('layouts.app')

@section('title', 'AI Configuration — Developer SAVRA')
@section('page_title', 'Konfigurasi Sistem AI')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Pengaturan Integrasi AI & Large Language Model</h5>
        <p class="text-muted small mb-0">Konfigurasikan API Key Google Gemini, pemilihan model generative, dan status sistem AI cerdas SAVRA.</p>
    </div>

    <div class="row g-4">
        
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-sliders text-teal me-2"></i>Konfigurasi AI Provider</h6>

                <form action="{{ route('developer.ai.config.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Master Switch Sistem AI</label>
                        <select name="ai_enabled" class="form-select" required>
                            <option value="1" {{ $aiEnabled === '1' ? 'selected' : '' }}>Aktif (AI Smart Recording & Chatbot Berfungsi)</option>
                            <option value="0" {{ $aiEnabled === '0' ? 'selected' : '' }}>Nonaktifkan Seluruh Fitur AI</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilihan Model AI</label>
                        <select name="ai_model" class="form-select" required>
                            <option value="gemini-1.5-flash" {{ $aiModel === 'gemini-1.5-flash' ? 'selected' : '' }}>Google Gemini 1.5 Flash (Cepat & Efisien)</option>
                            <option value="gemini-1.5-pro" {{ $aiModel === 'gemini-1.5-pro' ? 'selected' : '' }}>Google Gemini 1.5 Pro (Penalaran Kompleks)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Google Gemini API Key (Opsional)</label>
                        <input type="password" name="gemini_api_key" class="form-control" value="{{ $apiKey }}" placeholder="AIzaSy...">
                        <small class="text-muted" style="font-size: 0.75rem;">
                            Jika dikosongkan, SAVRA secara otomatis beralih ke <strong>Rule-based Intelligent Heuristic Engine</strong> lokal yang tetap mampu membedakan pemasukan/pengeluaran dan menjawab konsultasi keuangan secara offline!
                        </small>
                    </div>

                    <button type="submit" class="btn btn-savra-teal">
                        <i class="bi bi-check-lg me-1"></i> Simpan Konfigurasi AI
                    </button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-cpu text-teal me-2"></i>Arsitektur Hybrid AI SAVRA</h6>
                
                <div class="list-group list-group-flush small">
                    <div class="list-group-item px-0 py-2 border-light">
                        <strong class="d-block text-dark">Mode 1: External LLM (Gemini)</strong>
                        <span class="text-muted">Memanfaatkan model Google Gemini untuk pemahaman bahasa alami yang sangat fleksibel dan percakapan interaktif bebas.</span>
                    </div>
                    <div class="list-group-item px-0 py-2 border-light">
                        <strong class="d-block text-dark">Mode 2: Local Heuristic Engine</strong>
                        <span class="text-muted">Parser berbasis regex dan pohon keputusan kata kunci finansial bahasa Indonesia. Menjamin sistem tetap berjalan 100% tanpa internet atau kuota API.</span>
                    </div>
                    <div class="list-group-item px-0 py-2 border-light">
                        <strong class="d-block text-dark">Grounding Data Riil</strong>
                        <span class="text-muted">Semua jawaban AI dibatasi ketat oleh database aktual pengguna yang sedang login. AI tidak pernah menebak atau mengarang saldo fiktif.</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
