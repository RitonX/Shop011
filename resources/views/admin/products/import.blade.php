<x-admin-layout>
    <x-slot name="title">ورود محصولات از اکسل</x-slot>

    <div class="p-6 max-w-xl">
        <h2 class="text-xl font-bold mb-6">
            بروزرسانی / ورود محصولات از اکسل
        </h2>

        <a href="{{ route('admin.products.template') }}"
           class="bg-gray-700 text-white px-4 py-2 rounded mb-6 inline-block">
            دانلود قالب اکسل
        </a>

        <!-- بخش نمایش پیام‌ها توسط جاوا اسکریپت -->
        <div id="message-box" class="hidden mb-4 p-4 rounded"></div>

        <form id="importForm" method="POST" action="{{ route('admin.products.import') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" id="fileInput" class="border p-2 w-full mb-4" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">

            <button type="submit" id="submitBtn" class="bg-green-600 text-white px-4 py-2 rounded disabled:opacity-50">
                آپلود و بروزرسانی
            </button>

            <div class="w-full bg-gray-200 rounded mt-4 hidden" id="progress-container">
                <div id="progress" class="bg-green-600 text-xs text-white text-center p-1 rounded transition-all duration-300" style="width:0%">
                    0%
                </div>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById("importForm");
        const progressContainer = document.getElementById("progress-container");
        const progress = document.getElementById("progress");
        const submitBtn = document.getElementById("submitBtn");
        const messageBox = document.getElementById("message-box");

        form.addEventListener("submit", function(e) {
            e.preventDefault();

            // مخفی کردن پیام‌های قبلی
            messageBox.classList.add('hidden');
            messageBox.innerHTML = '';
            
            submitBtn.disabled = true;
            submitBtn.innerText = "در حال پردازش...";
            progressContainer.classList.remove('hidden');

            let data = new FormData(form);
            let xhr = new XMLHttpRequest();

            xhr.open("POST", form.action);
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
            xhr.setRequestHeader('Accept', 'application/json'); // درخواست JSON

            xhr.upload.addEventListener("progress", function(e) {
                if (e.lengthComputable) {
                    let percent = Math.round((e.loaded / e.total) * 100);
                    progress.style.width = percent + "%";
                    progress.innerText = percent + "%";
                    
                    if(percent === 100) {
                        progress.innerText = "در حال ذخیره در دیتابیس (لطفا صبر کنید)...";
                    }
                }
            });

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = "آپلود و بروزرسانی";

                    try {
                        let response = JSON.parse(xhr.responseText);

                        messageBox.classList.remove('hidden');

                        if (xhr.status === 200) {
                            progress.innerText = "انجام شد ✅";
                            progress.classList.replace('bg-green-600', 'bg-blue-600');
                            
                            messageBox.classList.add('bg-green-100', 'text-green-800');
                            messageBox.classList.remove('bg-red-100', 'text-red-800');
                            messageBox.innerHTML = `<b>${response.message}</b>`;

                            setTimeout(function() {
                                location.reload();
                            }, 1500);

                        } else if (xhr.status === 422) {
                            // خطاهای ولیدیشن یا خطاهای فایل اکسل
                            progress.innerText = "خطا در پردازش ❌";
                            progress.style.width = "100%";
                            progress.classList.replace('bg-green-600', 'bg-red-600');

                            messageBox.classList.add('bg-red-100', 'text-red-800');
                            messageBox.classList.remove('bg-green-100', 'text-green-800');
                            
                            let errorHtml = '<b>خطاهای زیر در فایل یافت شد:</b><ul class="mt-2 list-disc list-inside">';
                            if(response.errors && Array.isArray(response.errors)) {
                                response.errors.forEach(err => {
                                    errorHtml += `<li>ردیف ${err.row}: ${err.error}</li>`;
                                });
                            } else {
                                errorHtml += `<li>فرمت فایل نامعتبر است.</li>`;
                            }
                            errorHtml += '</ul>';
                            messageBox.innerHTML = errorHtml;
                        }
                    } catch (e) {
                        showToast("خطای ناشناخته در ارتباط با سرور", 'error');
                        console.error(xhr.responseText);
                    }
                }
            };

            xhr.send(data);
        });
    </script>
</x-admin-layout>
