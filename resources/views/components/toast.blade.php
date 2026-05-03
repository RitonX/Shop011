{{-- Toast Container --}}
<div id="toast-container" class="fixed top-5 left-5 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

<script>
/**
 * سیستم اعلان (Toast) حرفه‌ای و سبک
 */
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    // تنظیمات ظاهر بر اساس نوع
    const config = {
        success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-800', icon: 'M5 13l4 4L19 7' },
        error:   { bg: 'bg-red-50',   border: 'border-red-200',   text: 'text-red-800',   icon: 'M6 18L18 6M6 6l12 12' },
        warning: { bg: 'bg-yellow-50', border: 'border-yellow-200', text: 'text-yellow-800', icon: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' },
        info:    { bg: 'bg-blue-50',   border: 'border-blue-200',   text: 'text-blue-800',   icon: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' }
    }[type] || config.success;

    const toast = document.createElement('div');
    toast.className = `flex items-center p-4 min-w-[300px] rounded-2xl shadow-lg border ${config.bg} ${config.border} ${config.text} 
                       pointer-events-auto transform translate-x-[-120%] transition-all duration-500 ease-out z-[9999]`;
    
    toast.innerHTML = `
        <div class="flex-shrink-0 ml-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${config.icon}"></path>
            </svg>
        </div>
        <div class="text-sm font-medium">${message}</div>
        <button class="ml-auto mr-4 text-gray-400 hover:text-gray-600 focus:outline-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    `;

    container.appendChild(toast);

    // انیمیشن ورود
    requestAnimationFrame(() => {
        toast.classList.remove('translate-x-[-120%]');
    });

    // بستن دستی
    toast.querySelector('button').onclick = () => {
        toast.classList.add('opacity-0', 'scale-95');
        setTimeout(() => toast.remove(), 300);
    };

    // بستن خودکار بعد از ۵ ثانیه
    setTimeout(() => {
        if (toast.parentNode) {
            toast.classList.add('opacity-0', 'scale-95');
            setTimeout(() => toast.remove(), 300);
        }
    }, 5000);
}

// گوش دادن به پیام‌های سشن لاراول
window.addEventListener('DOMContentLoaded', () => {
    @if(session('success')) showToast("{{ session('success') }}", 'success'); @endif
    @if(session('error'))   showToast("{{ session('error') }}", 'error'); @endif
    @if(session('warning')) showToast("{{ session('warning') }}", 'warning'); @endif
    @if(session('status'))  showToast("{{ session('status') }}", 'info'); @endif
    
    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast("{{ $error }}", 'error');
        @endforeach
    @endif
});
</script>