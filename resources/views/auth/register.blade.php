<x-guest-layout>
    <x-authentication-card>

        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        {{-- فرم ارسال OTP --}}
        <form id="otp-send-form">
            @csrf

            <div>
                <x-label for="mobile" value="شماره موبایل" />
                <x-input id="mobile"
                         class="block mt-1 w-full"
                         type="text"
                         name="mobile"
                         required
                         autofocus
                         placeholder="09123456789" />
            </div>

            <div class="mt-4">
                <x-button type="button" id="send-otp" class="w-full justify-center">
                    ارسال کد تأیید
                </x-button>
            </div>
        </form>

        {{-- فرم ثبت نام --}}
        <form method="POST" action="{{ route('register') }}" id="register-form" class="hidden mt-6">
            @csrf

            <input type="hidden" name="mobile" id="mobile_confirm">

            <div>
                <x-label for="otp" value="کد تأیید" />
                <x-input id="otp"
                         class="block mt-1 w-full"
                         type="text"
                         name="otp"
                         required
                         placeholder="کد ۶ رقمی" />
            </div>

            <div class="mt-4">
                <x-label for="name" value="نام" />
                <x-input id="name"
                         class="block mt-1 w-full"
                         type="text"
                         name="name"
                         required />
            </div>

            <div class="mt-4">
                <x-button class="w-full justify-center">
                    ثبت نام
                </x-button>
            </div>

        </form>

        <script>

            const sendOtpBtn = document.querySelector('#send-otp');
            const otpSendForm = document.querySelector('#otp-send-form');
            const registerForm = document.querySelector('#register-form');
            const mobileInput = document.querySelector('#mobile');
            const mobileConfirm = document.querySelector('#mobile_confirm');

            sendOtpBtn.addEventListener('click', async () => {

                const mobile = mobileInput.value.trim();

                if (!/^09\d{9}$/.test(mobile)) {
                    showToast('شماره موبایل معتبر نیست', 'error');
                    return;
                }

                sendOtpBtn.disabled = true;
                sendOtpBtn.textContent = 'در حال ارسال...';

                try {

                    const response = await fetch('/send-otp', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            mobile: mobile
                        })
                    });

                    const data = await response.json();

                    alert(data.message);

                    if (data.status) {

                        otpSendForm.classList.add('hidden');
                        registerForm.classList.remove('hidden');
                        mobileConfirm.value = mobile;

                    }

                } catch (error) {

                    console.error(error);
                    alert('خطا در ارسال درخواست');

                }

                sendOtpBtn.disabled = false;
                sendOtpBtn.textContent = 'ارسال کد تأیید';

            });

        </script>

    </x-authentication-card>
</x-guest-layout>
