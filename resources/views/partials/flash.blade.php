@if (session('success') || session('error') || $errors->any())
    <div class="flash-stack" role="region" aria-label="Notifikasi">
        @if (session('success'))
            <div class="flash flash-success" role="status" aria-live="polite" data-autodismiss="6000"><span
                    class="flash-icon" aria-hidden="true">✓</span>
                <p>{{ session('success') }}</p><button type="button" data-dismiss
                    aria-label="Tutup notifikasi">×</button>
            </div>
        @endif
        @if (session('error'))
            <div class="flash flash-error" role="alert" aria-live="assertive" data-autodismiss="9000"><span
                    class="flash-icon" aria-hidden="true">!</span>
                <p>{{ session('error') }}</p><button type="button" data-dismiss
                    aria-label="Tutup notifikasi">×</button>
            </div>
        @endif
        @if ($errors->any())
            <div class="flash flash-error" role="alert" aria-live="assertive" data-autodismiss="9000"><span
                    class="flash-icon" aria-hidden="true">!</span>
                <p>{{ $errors->first() }}</p><button type="button" data-dismiss
                    aria-label="Tutup notifikasi">×</button>
            </div>
        @endif
    </div>
@endif
