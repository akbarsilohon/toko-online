@if(session('success') || session('error') || $errors->any())
    <style>
        .alert-container { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; font-family: var(--body-font); }
        .custom-alert { padding: 15px 20px; border-radius: 8px; color: #ffffff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); display: flex; align-items: center; justify-content: space-between; min-width: 300px; max-width: 450px; animation: slideIn 0.3s ease-out forwards; transition: opacity 0.3s ease, transform 0.3s ease; }
        .alert-success { background-color: #2ecc71; border-left: 6px solid #27ae60; }
        .alert-error { background-color: #e74c3c; border-left: 6px solid #c0392b; }
        .alert-content { display: flex; flex-direction: column; margin-right: 15px; }
        .alert-title { font-weight: bold; font-size: 14px; margin-bottom: 3px; }
        .alert-message { font-size: 13px; opacity: 0.9; }
        .alert-close { background: none; border: none; color: white; font-size: 20px; cursor: pointer; opacity: 0.7; line-height: 1; padding: 0; }
        @keyframes slideIn { from { transform: translateX(120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    </style>

    <div class="alert-container">
        @if(session('success'))
            <div class="custom-alert alert-success" id="alert-success">
                <div class="alert-content">
                    <span class="alert-title">Berhasil!</span>
                    <span class="alert-message">{{ session('success') }}</span>
                </div>
                <button class="alert-close" onclick="closeAlert('alert-success')">&times;</button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="custom-alert alert-error" id="alert-error">
                <div class="alert-content">
                    <span class="alert-title">Gagal!</span>
                    <span class="alert-message">
                        {{ session('error') ?? $errors->first() }}
                    </span>
                </div>
                <button class="alert-close" onclick="closeAlert('alert-error')">&times;</button>
            </div>
        @endif
    </div>

    <script>
        function closeAlert(id) {
            const alertElement = document.getElementById(id);
            if (alertElement) {
                alertElement.style.opacity = '0';
                alertElement.style.transform = 'scale(0.9)';
                setTimeout(() => { alertElement.remove(); }, 300);
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            const successAlert = document.getElementById('alert-success');
            const errorAlert = document.getElementById('alert-error');
            if (successAlert) { setTimeout(() => { closeAlert('alert-success'); }, 5000); }
            if (errorAlert) { setTimeout(() => { closeAlert('alert-error'); }, 5000); }
        });
    </script>
@endif