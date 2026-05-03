<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ویرایش پروفایل
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4">

            {{-- هشدار تکمیل آدرس --}}
            @if(!$user->address || !$user->city)
                <div class="mb-4 bg-yellow-50 border border-yellow-300 text-yellow-800 px-4 py-3 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <span>برای ثبت سفارش، لطفاً آدرس و شهر خود را تکمیل کنید.</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    {{-- اطلاعات پایه --}}
                    <h3 class="font-semibold text-gray-700 mb-4 pb-2 border-b">اطلاعات پایه</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">نام و نام خانوادگی *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">شماره موبایل</label>
                            <input type="text" value="{{ $user->mobile }}" disabled
                                   class="w-full rounded-xl border-gray-200 bg-gray-50 text-gray-500 shadow-sm cursor-not-allowed">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">دسته شغلی</label>
                            <input type="text" name="job_category" value="{{ old('job_category', $user->job_category) }}"
                                   placeholder="مثلاً: خرده‌فروش، رستوران، کافه..."
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    {{-- اطلاعات آدرس --}}
                    <h3 class="font-semibold text-gray-700 mb-4 pb-2 border-b">آدرس تحویل سفارش</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">شهر *</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}"
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">کد پستی</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">آدرس کامل *</label>
                            <textarea name="address" rows="3"
                                      class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $user->address) }}</textarea>
                            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- نقشه --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center justify-between">
                            <span>
                                موقعیت روی نقشه
                                <span class="text-gray-400 font-normal text-xs">(اختیاری — روی نقشه کلیک کنید)</span>
                            </span>
                            <button type="button" onclick="findMyBatchLocation()" 
                                    class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg border border-indigo-200 flex items-center gap-1 hover:bg-indigo-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                یافتن موقعیت من
                            </button>
                        </label>

                        <div id="map" class="w-full h-72 rounded-xl border border-gray-200 z-0 shadow-inner"></div>

                        <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude',  $user->latitude) }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude) }}">

                        <p id="location-text" class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded-lg border border-dashed border-gray-300">
                            @if($user->latitude && $user->longitude)
                                <span class="text-indigo-600 font-bold">✓ موقعیت ثبت شده:</span> {{ $user->latitude }}, {{ $user->longitude }}
                            @else
                                <span class="text-orange-600">⚠️ موقعیتی انتخاب نشده است</span>
                            @endif
                        </p>
                    </div>

                    <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-colors">
                        ذخیره اطلاعات
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Leaflet Map --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @push('scripts')
    <script>
        const defaultLat = {{ $user->latitude  ?? 35.6892 }};
        const defaultLng = {{ $user->longitude ?? 51.3890 }};

        // استفاده از تایل‌های مناسب برای شبکه ایران (OSM یا جایگزین‌های پایدار)
        const map = L.map('map').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        function updateLocation(lat, lng, zoom = null) {
            document.getElementById('latitude').value  = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);
            document.getElementById('location-text').innerHTML =
                '<span class="text-indigo-600 font-bold">✓ موقعیت جدید:</span> ' + lat.toFixed(6) + ', ' + lng.toFixed(6);
            
            if (zoom) {
                map.setView([lat, lng], zoom);
            }
            marker.setLatLng([lat, lng]);
        }

        marker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            updateLocation(pos.lat, pos.lng);
        });

        map.on('click', function (e) {
            updateLocation(e.latlng.lat, e.latlng.lng);
        });

        // تابع یافتن موقعیت کاربر (GPS)
        function findMyBatchLocation() {
            if (!navigator.geolocation) {
                showToast('مرورگر شما از قابلیت مکان‌یابی پشتیبانی نمی‌کند.', 'error');
                return;
            }

            showToast('در حال دریافت موقعیت...', 'info');

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    updateLocation(lat, lng, 16);
                    showToast('موقعیت شما یافت شد.', 'success');
                },
                (error) => {
                    console.error('Geolocation error:', error);
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            showToast('دسترسی به مکان قطع است. لطفاً لوکیشن گوشی را روشن کنید.', 'warning');
                            break;
                        case error.POSITION_UNAVAILABLE:
                            showToast('اطلاعات مکان در دسترس نیست.', 'error');
                            break;
                        case error.TIMEOUT:
                            showToast('زمان درخواست به پایان رسید.', 'error');
                            break;
                        default:
                            showToast('خطایی در دریافت مکان رخ داد.', 'error');
                    }
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }
    </script>
    @endpush

</x-app-layout>
