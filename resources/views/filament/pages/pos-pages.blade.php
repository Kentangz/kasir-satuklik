<x-filament-panels::page>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <style>
        @keyframes modal-appear {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-modal-appear {
            animation: modal-appear 0.3s ease-out forwards;
        }
    </style>

    @livewire('pos')

    <script>
        function paymentSuccessTimer() {
            return {
                seconds: 10,
                init() {
                    const interval = setInterval(() => {
                        this.seconds--;
                        if (this.seconds <= 0) {
                            clearInterval(interval);
                            this.$wire.set('showConfirmationModal', false);
                        }
                    }, 1000);
                }
            }
        }
        // Simple toast system
        window.__toasts = [];
        window.showToast = function(message, type = 'success') {
            const id = Date.now() + Math.random();
            const toast = {
                id,
                message,
                type
            };
            window.__toasts.push(toast);
            const container = document.getElementById('toast-container');
            if (container) {
                const el = document.createElement('div');
                el.className = `pointer-events-auto mb-2 px-3 py-2 rounded-lg shadow text-sm text-white ${type==='success' ? 'bg-green-600' : (type==='error' ? 'bg-red-600' : 'bg-gray-800')}`;
                el.textContent = message;
                container.appendChild(el);
                setTimeout(() => {
                    el.classList.add('opacity-0');
                    setTimeout(() => el.remove(), 200);
                }, 2000);
            }
        }
    </script>

    {{-- Script untuk handle printer --}}
    <script src="{{ asset('js/printer-thermal.js') }}"></script>

    {{-- Script untuk Layar Fullscreen --}}
    <script src="{{ asset('js/full-screen.js') }}"></script>

    <!-- Toast container -->
    <div id="toast-container" class="fixed top-4 right-4 z-[60] flex flex-col items-end pointer-events-none"></div>

</x-filament-panels::page>