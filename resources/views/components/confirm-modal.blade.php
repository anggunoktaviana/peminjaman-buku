{{-- Custom Confirm Modal Component --}}
<div id="confirmModal" class="confirm-overlay" style="display: none;">
    <div class="confirm-box">
        <div class="confirm-icon">
            <i class="fas fa-question"></i>
        </div>
        <h3 class="confirm-title" id="confirmTitle">Konfirmasi</h3>
        <p class="confirm-message" id="confirmMessage">Apakah Anda yakin?</p>
        <div class="confirm-actions">
            <button type="button" class="confirm-btn confirm-btn-cancel" onclick="confirmNo()">
                Batal
            </button>
            <button type="button" class="confirm-btn confirm-btn-yes" onclick="confirmYes()">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<style>
.confirm-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: confirmFadeIn 0.2s ease;
}
@keyframes confirmFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
.confirm-box {
    background: white;
    border-radius: 20px;
    padding: 36px 32px;
    max-width: 400px;
    width: 100%;
    text-align: center;
    box-shadow: 0 30px 70px -20px rgba(15, 23, 42, 0.4);
    animation: confirmPop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
@keyframes confirmPop {
    from { opacity: 0; transform: scale(0.9) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.confirm-icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, #dbeafe, #e0e7ff);
    color: #3b82f6;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.15);
}
.confirm-title {
    font-size: 1.4rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.5px;
    margin-bottom: 8px;
}
.confirm-message {
    color: #64748b;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 28px;
}
.confirm-actions {
    display: flex;
    gap: 10px;
}
.confirm-btn {
    flex: 1;
    padding: 13px 24px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
    font-family: inherit;
}
.confirm-btn-cancel {
    background: #f1f5f9;
    color: #475569;
}
.confirm-btn-cancel:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.confirm-btn-yes {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
}
.confirm-btn-yes:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(59, 130, 246, 0.5);
}
</style>

<script>
var confirmCallback = null;

function showConfirm(message, callback, title) {
    document.getElementById('confirmTitle').textContent = title || 'Konfirmasi';
    document.getElementById('confirmMessage').textContent = message;
    confirmCallback = callback;
    document.getElementById('confirmModal').style.display = 'flex';
}

function confirmYes() {
    document.getElementById('confirmModal').style.display = 'none';
    if (confirmCallback) {
        confirmCallback();
        confirmCallback = null;
    }
}

function confirmNo() {
    document.getElementById('confirmModal').style.display = 'none';
    confirmCallback = null;
}

// Tutup dengan tombol Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') confirmNo();
});
</script>