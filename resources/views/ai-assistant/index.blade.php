@extends('layouts.app')

@section('title', 'AI Assistant Rekomendasi Pestisida')

@section('content')
<div class="container py-4">

    {{-- Header / Hero Section --}}
    <div class="row mb-4">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow-sm p-4 text-white position-relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%); border-radius: 20px;">
                
                {{-- Glow decoration --}}
                <div class="position-absolute" style="top: -30px; right: -30px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); pointer-events: none;"></div>

                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 2;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge px-3 py-1 text-dark fw-bold" style="background: #fde047; border-radius: 20px; font-size: 0.75rem;">
                                <i class="bi bi-stars me-1"></i>AI Powered Decision Support
                            </span>
                            <span class="badge bg-white bg-opacity-25 px-3 py-1 text-white border border-white border-opacity-25" style="border-radius: 20px; font-size: 0.75rem;">
                                <i class="bi bi-shield-check me-1"></i>AHP & TOPSIS Engine
                            </span>
                        </div>
                        <h2 class="fw-extrabold mb-1" style="letter-spacing: -0.5px;">AI Assistant Rekomendasi Pestisida</h2>
                        <p class="mb-0 text-white-50 fs-6">
                            Tanyakan rekomendasi pestisida menggunakan bahasa sehari-hari. Keputusan tetap dihitung akurat oleh mesin SPK AHP & TOPSIS.
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="button" id="btnResetChat" class="btn btn-outline-light btn-sm px-3 py-2 fw-semibold d-flex align-items-center gap-1" style="border-radius: 10px;" title="Reset Percakapan">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>Reset Chat</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Chat Container --}}
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">

                {{-- Chat Status Bar --}}
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="position-relative">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white" 
                                 style="width: 44px; height: 44px; background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 10px rgba(16,185,129,0.3);">
                                <i class="bi bi-robot fs-5"></i>
                            </div>
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle" style="width: 12px; height: 12px;"></span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">AI Assistant Rekomendasi Pestisida Padi</h6>
                            <small class="text-muted d-flex align-items-center gap-1">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0" style="font-size: 0.7rem;">Online & Terhubung Database SPK</span>
                            </small>
                        </div>
                    </div>

                    <div id="activeContextBadge" class="d-none d-md-flex align-items-center gap-2">
                        @if(!empty($sessionContext['varietas']) || !empty($sessionContext['opt']) || !empty($sessionContext['budget_max']))
                            <div class="badge bg-light text-dark border px-3 py-2 d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt-fill text-success"></i>
                                <span>Konteks: <strong>{{ $sessionContext['varietas'] ?? 'Semua Varietas' }}</strong>
                                &bull; <strong>{{ $sessionContext['opt'] ?? 'Semua OPT' }}</strong>
                                @if(!empty($sessionContext['budget_max']))
                                    &bull; <strong class="text-success">Maks. Rp{{ number_format($sessionContext['budget_max'], 0, ',', '.') }}</strong>
                                @endif
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Chat Messages Area --}}
                <div id="chatMessagesContainer" class="card-body p-4 bg-slate-50" style="background-color: #f8fafc; min-height: 480px; max-height: 600px; overflow-y: auto;">
                    
                    {{-- Welcome Message from AI --}}
                    <div class="d-flex gap-3 mb-4 message-bubble-ai">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" 
                             style="width: 38px; height: 38px; background: linear-gradient(135deg, #10b981, #059669); margin-top: 2px;">
                            <i class="bi bi-robot fs-6"></i>
                        </div>
                        <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 16px; border-top-left-radius: 4px; max-width: 82%;">
                            <p class="mb-2 text-dark">
                                👋 <strong>Halo!</strong> Saya adalah <strong>AI Assistant Rekomendasi Pestisida Padi</strong>.
                            </p>
                            <p class="mb-2 text-secondary" style="font-size: 0.93rem;">
                                Saya siap membantu Anda menemukan rekomendasi pestisida yang paling sesuai dan terukur berdasarkan data sistem pendukung keputusan (AHP & TOPSIS). Anda dapat berkonsultasi secara bertahap menggunakan bahasa sehari-hari — termasuk menyebutkan <strong>anggaran</strong> yang Anda miliki.
                            </p>
                            <div class="p-2 px-3 rounded bg-light border mb-2 text-secondary" style="font-size: 0.88rem;">
                                <strong>💡 Contoh Percakapan:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    <li><em>"Saya menanam Inpari 32 dan terserang Wereng Batang Cokelat."</em></li>
                                    <li><em>"Padi Ciherang kena Penggerek Batang, budget saya 70 ribu."</em></li>
                                    <li><em>"Ada pestisida untuk Blas yang harganya di bawah 100 ribu?"</em></li>
                                    <li><em>"Bandingkan Virtako dengan Prevathon."</em></li>
                                </ul>
                            </div>
                            <small class="text-muted d-block border-top pt-2" style="font-size: 0.8rem;">
                                <i class="bi bi-info-circle me-1 text-success"></i>Rekomendasi dihitung murni dari database master & algoritma SPK (AHP-TOPSIS). Selalu ikuti petunjuk label kemasan resmi.
                            </small>
                        </div>
                    </div>

                    {{-- Render Session Chat History if Available --}}
                    @if(!empty($chatHistory) && is_array($chatHistory))
                        @foreach($chatHistory as $chat)
                            @if($chat['role'] === 'user')
                                <div class="d-flex justify-content-end mb-4 message-bubble-user">
                                    <div class="card border-0 shadow-sm p-3 text-white" 
                                         style="background: linear-gradient(135deg, #059669, #10b981); border-radius: 16px; border-top-right-radius: 4px; max-width: 80%;">
                                         <div class="message-content" style="white-space: pre-wrap; font-size: 0.95rem;">{{ $chat['content'] }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="d-flex gap-3 mb-4 message-bubble-ai">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" 
                                         style="width: 38px; height: 38px; background: linear-gradient(135deg, #10b981, #059669); margin-top: 2px;">
                                        <i class="bi bi-robot fs-6"></i>
                                    </div>
                                    <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 16px; border-top-left-radius: 4px; max-width: 82%;">
                                        <div class="message-content text-dark" style="font-size: 0.94rem;">{!! nl2br(e($chat['content'])) !!}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif

                    {{-- Typing / Loading Indicator Bubble (Hidden by default) --}}
                    <div id="typingIndicator" class="d-none d-flex gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" 
                             style="width: 38px; height: 38px; background: linear-gradient(135deg, #10b981, #059669); margin-top: 2px;">
                            <i class="bi bi-robot fs-6"></i>
                        </div>
                        <div class="card border-0 shadow-sm p-3 bg-white d-flex align-items-center" style="border-radius: 16px; border-top-left-radius: 4px; width: 100px;">
                            <div class="typing-dots d-flex align-items-center gap-1">
                                <span class="dot bg-success rounded-circle" style="width: 8px; height: 8px; animation: bounce 1.4s infinite ease-in-out both;"></span>
                                <span class="dot bg-success rounded-circle" style="width: 8px; height: 8px; animation: bounce 1.4s infinite ease-in-out both; animation-delay: 0.2s;"></span>
                                <span class="dot bg-success rounded-circle" style="width: 8px; height: 8px; animation: bounce 1.4s infinite ease-in-out both; animation-delay: 0.4s;"></span>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Quick Prompt Suggestions Pills --}}
                <div class="bg-white px-4 pt-3 pb-2 border-top">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-lightbulb-fill text-warning" style="font-size: 0.85rem;"></i>
                        <span class="text-muted fw-bold" style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px;">Contoh Pertanyaan Cepat:</span>
                    </div>
                    <div class="d-flex gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
                        @foreach($quickPrompts as $prompt)
                            <button type="button" class="btn btn-light btn-sm text-nowrap quick-prompt-btn px-3 py-1 border shadow-2xs" 
                                    style="border-radius: 20px; font-size: 0.82rem; background: #f8fafc;"
                                    data-prompt="{{ $prompt }}">
                                <i class="bi bi-chat-dots me-1 text-success"></i>{{ $prompt }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Chat Input Form --}}
                <div class="card-footer bg-white border-0 p-4">
                    <form id="chatForm" class="d-flex flex-column gap-2">
                        @csrf
                        <div class="input-group position-relative shadow-sm" style="border-radius: 14px; overflow: hidden; border: 1.5px solid #cbd5e1;">
                            <input type="text" id="userInput" name="message" class="form-control border-0 py-3 ps-4 pe-5" 
                                   placeholder="Tuliskan pertanyaan Anda di sini (misal: Saya menanam Inpari 32 dan terserang wereng coklat)..." 
                                   autocomplete="off" maxlength="1000" style="font-size: 0.95rem;">
                            
                            <button type="submit" id="btnSend" class="btn btn-success px-4 d-flex align-items-center gap-2 fw-bold" 
                                    style="border-radius: 0 12px 12px 0;">
                                <span>Kirim</span>
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-1 px-1">
                            <small class="text-muted" style="font-size: 0.78rem;">
                                <i class="bi bi-shield-lock-fill text-success me-1"></i>Privasi terjaga
                            </small>
                            <small class="text-muted" style="font-size: 0.78rem;">
                                Tekan <strong>Enter</strong> untuk mengirim
                            </small>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>

@push('styles')
<style>
    @keyframes bounce {
        0%, 80%, 100% {
            transform: scale(0);
        }
        40% {
            transform: scale(1);
        }
    }

    .quick-prompt-btn:hover {
        background-color: #ecfdf5 !important;
        border-color: #10b981 !important;
        color: #064e3b !important;
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }

    .message-content h1, .message-content h2, .message-content h3, .message-content h4 {
        font-size: 1.05rem;
        font-weight: 700;
        margin-top: 8px;
        margin-bottom: 6px;
        color: #064e3b;
    }

    .message-content p {
        margin-bottom: 8px;
    }

    .message-content p:last-child {
        margin-bottom: 0;
    }

    .message-content ul, .message-content ol {
        margin-bottom: 8px;
        padding-left: 20px;
    }

    .message-content li {
        margin-bottom: 4px;
    }

    .message-content code {
        background: #f1f5f9;
        color: #0f172a;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.85em;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatForm = document.getElementById('chatForm');
    const userInput = document.getElementById('userInput');
    const btnSend = document.getElementById('btnSend');
    const btnResetChat = document.getElementById('btnResetChat');
    const chatContainer = document.getElementById('chatMessagesContainer');
    const typingIndicator = document.getElementById('typingIndicator');
    const quickPromptBtns = document.querySelectorAll('.quick-prompt-btn');
    const activeContextBadge = document.getElementById('activeContextBadge');

    const csrfToken = document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';

    // Auto scroll to bottom
    function scrollToBottom() {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
    scrollToBottom();

    // Markdown Parser Helper (dengan dukungan tabel)
    function parseMarkdown(text) {
        if (!text) return '';
        let html = text
            // Escape HTML entities to prevent XSS
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");

        // Headers
        html = html.replace(/^### (.*$)/gim, '<h5 class="fw-bold text-success mt-2 mb-1">$1</h5>');
        html = html.replace(/^## (.*$)/gim, '<h4 class="fw-bold text-dark mt-2 mb-1">$1</h4>');

        // Bold & Italic
        html = html.replace(/\*\*\*(.*?)\*\*\*/gim, '<strong><em>$1</em></strong>');
        html = html.replace(/\*\*(.*?)\*\*/gim, '<strong>$1</strong>');
        html = html.replace(/\*(.*?)\*/gim, '<em>$1</em>');

        // Inline Code
        html = html.replace(/`(.*?)`/gim, '<code class="bg-light text-dark px-1 rounded border">$1</code>');

        // Tables (GitHub Flavored Markdown)
        const tableRegex = /((?:^\|.+\|\s*$\n?)+)/gm;
        html = html.replace(tableRegex, function(tableBlock) {
            const rows = tableBlock.trim().split('\n');
            if (rows.length < 2) return tableBlock;
            let tableHtml = '<div class="table-responsive my-2"><table class="table table-sm table-bordered table-hover" style="font-size:0.85rem">';
            rows.forEach((row, idx) => {
                // Skip separator row (|---|---|)
                if (/^\|\s*[-: ]+\s*\|/.test(row)) return;
                const cells = row.split('|').filter((_, i, arr) => i > 0 && i < arr.length - 1);
                if (idx === 0) {
                    tableHtml += '<thead class="table-success"><tr>';
                    cells.forEach(c => { tableHtml += `<th>${c.trim()}</th>`; });
                    tableHtml += '</tr></thead><tbody>';
                } else {
                    tableHtml += '<tr>';
                    cells.forEach(c => { tableHtml += `<td>${c.trim()}</td>`; });
                    tableHtml += '</tr>';
                }
            });
            tableHtml += '</tbody></table></div>';
            return tableHtml;
        });

        // Bullet lists
        html = html.replace(/^\- (.*$)/gim, '<li class="mb-1">$1</li>');

        // Line breaks
        html = html.replace(/\n/g, '<br>');

        return html;
    }

    // Append user message
    function appendUserMessage(text) {
        const bubble = document.createElement('div');
        bubble.className = 'd-flex justify-content-end mb-4 message-bubble-user';
        bubble.innerHTML = `
            <div class="card border-0 shadow-sm p-3 text-white" 
                 style="background: linear-gradient(135deg, #059669, #10b981); border-radius: 16px; border-top-right-radius: 4px; max-width: 80%;">
                <div class="message-content" style="white-space: pre-wrap; font-size: 0.95rem;">${escapeHtml(text)}</div>
            </div>
        `;
        chatContainer.insertBefore(bubble, typingIndicator);
        scrollToBottom();
    }

    // Append AI message
    function appendAiMessage(htmlContent) {
        const bubble = document.createElement('div');
        bubble.className = 'd-flex gap-3 mb-4 message-bubble-ai';
        bubble.innerHTML = `
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" 
                 style="width: 38px; height: 38px; background: linear-gradient(135deg, #10b981, #059669); margin-top: 2px;">
                <i class="bi bi-robot fs-6"></i>
            </div>
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 16px; border-top-left-radius: 4px; max-width: 82%;">
                <div class="message-content text-dark" style="font-size: 0.94rem;">${htmlContent}</div>
            </div>
        `;
        chatContainer.insertBefore(bubble, typingIndicator);
        scrollToBottom();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }

    // Send Message Handler
    async function sendMessage(messageText) {
        const text = messageText.trim();
        if (!text) return;

        appendUserMessage(text);
        userInput.value = '';
        userInput.disabled = true;
        btnSend.disabled = true;
        btnSend.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span><span>Menjawab...</span>';

        // Show typing indicator
        typingIndicator.classList.remove('d-none');
        scrollToBottom();

        try {
            const response = await fetch("{{ route('ai.assistant.chat') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({ message: text })
            });

            const data = await response.json();

            // Hide typing indicator
            typingIndicator.classList.add('d-none');

            if (response.ok && data.status === 'success') {
                const parsedReply = parseMarkdown(data.reply);
                appendAiMessage(parsedReply);

                // Update context badge dengan varietas, OPT, dan budget
                if (data.context) {
                    const hasCtx = data.context.varietas || data.context.opt || data.context.budget_max;
                    if (hasCtx && activeContextBadge) {
                        let ctxHtml = `<i class="bi bi-geo-alt-fill text-success"></i><span>Konteks: <strong>${data.context.varietas || 'Semua Varietas'}</strong> &bull; <strong>${data.context.opt || 'Semua OPT'}</strong>`;
                        if (data.context.budget_max) {
                            const fmt = new Intl.NumberFormat('id-ID').format(data.context.budget_max);
                            ctxHtml += ` &bull; <strong class="text-success">Maks. Rp${fmt}</strong>`;
                        }
                        ctxHtml += '</span>';
                        activeContextBadge.innerHTML = `<div class="badge bg-light text-dark border px-3 py-2 d-flex align-items-center gap-2">${ctxHtml}</div>`;
                        activeContextBadge.classList.remove('d-none');
                    }
                }
            } else {
                appendAiMessage(`⚠️ <span class="text-danger">Maaf, terjadi kendala saat memproses jawaban: ${data.message || 'Silakan coba lagi.'}</span>`);
            }
        } catch (error) {
            console.error('Chat Error:', error);
            typingIndicator.classList.add('d-none');
            appendAiMessage(`⚠️ <span class="text-danger">Terjadi kesalahan koneksi ke server. Pastikan jaringan Anda stabil.</span>`);
        } finally {
            userInput.disabled = false;
            btnSend.disabled = false;
            btnSend.innerHTML = '<span>Kirim</span><i class="bi bi-send-fill"></i>';
            userInput.focus();
            scrollToBottom();
        }
    }

    // Submit Event
    chatForm.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage(userInput.value);
    });

    // Quick Prompts Click Event
    quickPromptBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const prompt = this.getAttribute('data-prompt');
            if (prompt) {
                sendMessage(prompt);
            }
        });
    });

    // Reset Chat Handler dengan SweetAlert2
    btnResetChat.addEventListener('click', function () {
        Swal.fire({
            title: 'Reset Percakapan?',
            text: 'Riwayat percakapan dan konteks rekomendasi saat ini akan dibersihkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-arrow-counterclockwise me-1"></i> Ya, Reset Chat',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-danger px-4 py-2 fw-semibold shadow-sm',
                cancelButton: 'btn btn-light px-4 py-2 fw-semibold border'
            },
            buttonsStyling: false
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch("{{ route('ai.assistant.reset') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        }
                    });

                    if (response.ok) {
                        Toast.fire({
                            icon: 'success',
                            title: 'Percakapan berhasil direset'
                        }).then(() => {
                            window.location.reload();
                        });
                    }
                } catch (err) {
                    console.error(err);
                    window.location.reload();
                }
            }
        });
    });
});
</script>
@endpush
@endsection
