<style>
    @keyframes sgPopIn {
        0% { opacity: 0; transform: scale(0.92) translateY(8px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    .sg-pop-card {
        animation: sgPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>

{{-- Global Centered Notification & Confirmation Popup --}}
<div id="sg-center-popup" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="sg-popup-title">
    <div class="sg-pop-card bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 text-center relative">
        <button type="button" onclick="closeCenterPopup()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors" aria-label="Tutup">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div id="sg-popup-icon-wrap" class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-4">
            <span id="sg-popup-icon"></span>
        </div>

        <h3 id="sg-popup-title" class="text-base font-black text-slate-900 tracking-tight">Informasi</h3>
        <p id="sg-popup-message" class="text-xs text-slate-600 mt-2 leading-relaxed font-medium"></p>

        <div id="sg-popup-actions" class="mt-6 flex items-center justify-center gap-2.5">
            <button type="button" id="sg-popup-cancel" onclick="closeCenterPopup()" class="hidden flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">
                Batal
            </button>
            <button type="button" id="sg-popup-confirm" class="flex-1 py-2.5 px-5 bg-[#0052cc] hover:bg-[#0047b3] text-white font-bold text-xs rounded-xl shadow-md transition-all active:scale-95">
                OK, Mengerti
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const iconTemplates = {
        success: {
            wrap: 'bg-emerald-50 text-emerald-600 border border-emerald-200',
            svg: '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
            defaultTitle: 'Berhasil',
            btnClass: 'flex-1 py-2.5 px-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition-all active:scale-95'
        },
        error: {
            wrap: 'bg-rose-50 text-rose-600 border border-rose-200',
            svg: '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
            defaultTitle: 'Terjadi Kesalahan',
            btnClass: 'flex-1 py-2.5 px-5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md transition-all active:scale-95'
        },
        warning: {
            wrap: 'bg-amber-50 text-amber-600 border border-amber-200',
            svg: '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
            defaultTitle: 'Perhatian',
            btnClass: 'flex-1 py-2.5 px-5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-md transition-all active:scale-95'
        },
        danger: {
            wrap: 'bg-rose-50 text-rose-600 border border-rose-200',
            svg: '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>',
            defaultTitle: 'Konfirmasi Hapus',
            btnClass: 'flex-1 py-2.5 px-5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md shadow-rose-600/20 transition-all active:scale-95'
        },
        info: {
            wrap: 'bg-blue-50 text-[#0052cc] border border-blue-200',
            svg: '<svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
            defaultTitle: 'Informasi',
            btnClass: 'flex-1 py-2.5 px-5 bg-[#0052cc] hover:bg-[#0047b3] text-white font-bold text-xs rounded-xl shadow-md shadow-blue-600/20 transition-all active:scale-95'
        }
    };

    let confirmHandler = null;

    window.closeCenterPopup = function () {
        const modal = document.getElementById('sg-center-popup');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        confirmHandler = null;
    };

    window.showCenterPopup = function (optsOrMsg, maybeType, maybeTitle) {
        const opts = (typeof optsOrMsg === 'string')
            ? { message: optsOrMsg, type: maybeType || 'info', title: maybeTitle }
            : (optsOrMsg || {});

        const type = iconTemplates[opts.type] ? opts.type : 'info';
        const cfg = iconTemplates[type];

        const modal = document.getElementById('sg-center-popup');
        const iconWrap = document.getElementById('sg-popup-icon-wrap');
        const iconEl = document.getElementById('sg-popup-icon');
        const titleEl = document.getElementById('sg-popup-title');
        const msgEl = document.getElementById('sg-popup-message');
        const cancelBtn = document.getElementById('sg-popup-cancel');
        const confirmBtn = document.getElementById('sg-popup-confirm');
        if (!modal) return;

        iconWrap.className = 'w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-4 ' + cfg.wrap;
        iconEl.innerHTML = cfg.svg;
        titleEl.textContent = opts.title || cfg.defaultTitle;
        msgEl.textContent = opts.message || '';

        cancelBtn.classList.add('hidden');
        confirmBtn.className = cfg.btnClass;
        confirmBtn.textContent = opts.confirmText || 'OK, Mengerti';
        confirmHandler = null;
        confirmBtn.onclick = window.closeCenterPopup;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        confirmBtn.focus();
    };

    window.showCenterConfirm = function (opts) {
        const type = iconTemplates[opts?.type] ? opts.type : 'danger';
        const cfg = iconTemplates[type];

        const modal = document.getElementById('sg-center-popup');
        const iconWrap = document.getElementById('sg-popup-icon-wrap');
        const iconEl = document.getElementById('sg-popup-icon');
        const titleEl = document.getElementById('sg-popup-title');
        const msgEl = document.getElementById('sg-popup-message');
        const cancelBtn = document.getElementById('sg-popup-cancel');
        const confirmBtn = document.getElementById('sg-popup-confirm');
        if (!modal) return;

        iconWrap.className = 'w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-4 ' + cfg.wrap;
        iconEl.innerHTML = cfg.svg;
        titleEl.textContent = opts?.title || cfg.defaultTitle;
        msgEl.textContent = opts?.message || 'Apakah Anda yakin ingin melanjutkan?';

        cancelBtn.textContent = opts?.cancelText || 'Batal';
        cancelBtn.classList.remove('hidden');
        confirmBtn.className = cfg.btnClass;
        confirmBtn.textContent = opts?.confirmText || 'Ya, Lanjutkan';

        confirmHandler = typeof opts?.onConfirm === 'function' ? opts.onConfirm : null;
        confirmBtn.onclick = function () {
            const cb = confirmHandler;
            window.closeCenterPopup();
            if (cb) cb();
        };

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        cancelBtn.focus();
    };

    window.confirmFormSubmit = function (event, message, title, confirmText, type) {
        if (event && event.preventDefault) event.preventDefault();
        const form = event?.target?.closest('form') || event?.target;
        window.showCenterConfirm({
            title: title || 'Konfirmasi Hapus',
            message: message || 'Yakin ingin menghapus data ini?',
            confirmText: confirmText || 'Ya, Hapus',
            cancelText: 'Batal',
            type: type || 'danger',
            onConfirm: function () {
                if (form && typeof form.submit === 'function') {
                    form.submit();
                }
            }
        });
        return false;
    };

    // Fallback: alihkan native alert() ke popup tengah
    window.alert = function (msg) {
        window.showCenterPopup({ message: String(msg ?? ''), type: 'info' });
    };

    // Tutup saat klik backdrop atau tekan Escape
    document.getElementById('sg-center-popup')?.addEventListener('click', function (e) {
        if (e.target === this) window.closeCenterPopup();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('sg-center-popup');
            if (modal && !modal.classList.contains('hidden')) window.closeCenterPopup();
        }
    });

    @if(session('success'))
        document.addEventListener('DOMContentLoaded', function () {
            window.showCenterPopup({ title: 'Berhasil', message: @json(session('success')), type: 'success' });
        });
    @elseif(session('error'))
        document.addEventListener('DOMContentLoaded', function () {
            window.showCenterPopup({ title: 'Pemberitahuan', message: @json(session('error')), type: 'error' });
        });
    @elseif(session('warning'))
        document.addEventListener('DOMContentLoaded', function () {
            window.showCenterPopup({ title: 'Perhatian', message: @json(session('warning')), type: 'warning' });
        });
    @elseif(session('info'))
        document.addEventListener('DOMContentLoaded', function () {
            window.showCenterPopup({ title: 'Informasi', message: @json(session('info')), type: 'info' });
        });
    @endif
})();
</script>
