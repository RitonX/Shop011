<x-guest-layout>
    <x-authentication-card>

        <x-slot name="logo">
            <div class="flex flex-col justify-center items-center">
                <x-authentication-card-logo />
                <h2 class="text-lg font-semibold text-green-800">
                    فروش و ثبت عمده مواد غذایی
                </h2>
            </div>
            
        </x-slot>

        {{-- فرم شماره موبایل برای ارسال کد --}}
        <form id="otp-send-form">
            @csrf

            <div>
                <x-label for="mobile" value="{{ __('شماره موبایل') }}" />
                <x-input id="mobile"
                         class="block mt-1 w-full"
                         type="text"
                         name="mobile"
                         :value="old('mobile')"
                         required
                         autofocus
                         placeholder="مثلاً 09114190909" />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <x-button type="button" id="send-otp" class="w-full justify-center">
                    ارسال کد تأیید
                </x-button>
            </div>
        </form>

        {{-- فرم وارد کردن کد OTP برای ورود --}}
        <form method="POST" action="{{ route('login') }}" id="otp-login-form" class="hidden mt-6">
            @csrf

            {{-- در این input شماره موبایل از فرم اول منتقل می‌شود --}}
            <input type="hidden" id="mobile_confirm" name="mobile">

            <div>
                <x-label for="otp" value="{{ __('کد تأیید پیامک‌شده') }}" />
                <x-input id="otp"
                         class="block mt-1 w-full"
                         type="text"
                         name="otp"
                         required
                         placeholder="کد ۶ رقمی تأیید" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <x-button class="w-full justify-center">
                    ورود
                </x-button>
            </div>
        </form>

        {{-- ⚙️ JavaScript برای کنترل نمایش فرم‌ها و ارسال OTP --}}
        <script>
            const sendOtpBtn = document.querySelector('#send-otp');
            const otpSendForm = document.querySelector('#otp-send-form');
            const otpLoginForm = document.querySelector('#otp-login-form');
            const mobileInput = document.querySelector('#mobile');
            const mobileConfirm = document.querySelector('#mobile_confirm');

            sendOtpBtn.addEventListener('click', async () => {
                const mobile = mobileInput.value.trim();

                if (!/^09\d{9}$/.test(mobile)) {
                    showToast('شماره موبایل معتبر نیست.', 'error');
                    return;
                }

                sendOtpBtn.disabled = true;
                sendOtpBtn.textContent = 'در حال ارسال...';

                // ارسال درخواست ارسال کد تأیید
                const response = await fetch('/send-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ mobile: mobile })
                });

                const data = await response.json();

                alert(data.message);

                if (data.status) {
                    otpSendForm.classList.add('hidden');
                    otpLoginForm.classList.remove('hidden');
                    mobileConfirm.value = mobile;
                }

                sendOtpBtn.disabled = false;
                sendOtpBtn.textContent = 'ارسال کد تأیید';
            });

                    
            // ✅ جلوگیری از رفرش صفحه با Enter
            otpSendForm.addEventListener('submit', (e) => {
                e.preventDefault();
                sendOtpBtn.click();
            });
        </script>

    </x-authentication-card>
</x-guest-layout>
