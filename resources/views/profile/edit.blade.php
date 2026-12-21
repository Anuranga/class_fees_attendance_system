@extends('layouts.app')

@section('title', 'Profile & Theme Settings')
@section('page-title', 'Profile & Portal Customization')
@section('page-subtitle', 'Update your profile picture, custom portal name, and theme color')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    photoPreview: null,
    removePhoto: false,
    selectedColor: '{{ old('theme_color', $user->theme_color ?: 'indigo') }}'
}">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
        @csrf
        @method('PUT')

        <div class="p-6 border-b border-slate-200/80 flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-slate-200 shadow-xs shrink-0 flex items-center justify-center text-white font-extrabold text-xl gradient-brand">
                <template x-if="photoPreview">
                    <img :src="photoPreview" class="w-full h-full object-cover" alt="Profile Preview">
                </template>
                <template x-if="!photoPreview && !removePhoto && '{{ $user->profile_photo_url ? '1' : '' }}' === '1'">
                    <img src="{{ $user->profile_photo_url }}" class="w-full h-full object-cover" alt="{{ $user->name }}">
                </template>
                <template x-if="!photoPreview && (removePhoto || '{{ $user->profile_photo_url ? '1' : '' }}' !== '1')">
                    <span>{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </template>
            </div>
            <div class="flex-1 min-w-0">
                <h2 class="text-base font-extrabold text-slate-900">Profile Picture</h2>
                <p class="text-xs text-slate-500 mt-0.5">Upload a photo or take one with your camera (auto-compressed to JPEG).</p>

                <input type="hidden" name="photo_base64" id="profile_photo_base64">
                <input type="hidden" name="remove_photo" :value="removePhoto ? '1' : '0'">
                <input type="file" name="photo" id="profile_photo_file" accept="image/*" class="hidden"
                       @change="removePhoto = false; compressProfilePhoto($event.target)">
                <input type="file" id="profile_photo_camera" accept="image/*" capture="user" class="hidden"
                       @change="removePhoto = false; compressProfilePhoto($event.target)">

                <div class="mt-2.5 flex flex-wrap items-center gap-2">
                    <label for="profile_photo_camera"
                           class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-xs transition-colors">
                        <i class="fa-solid fa-camera"></i>
                        <span>Camera</span>
                    </label>
                    <label for="profile_photo_file"
                           class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-image"></i>
                        <span>Upload Photo</span>
                    </label>
                    <button type="button"
                            x-show="photoPreview || ('{{ $user->profile_photo_url ? '1' : '' }}' === '1' && !removePhoto)"
                            @click="photoPreview = null; removePhoto = true; document.getElementById('profile_photo_file').value = ''; document.getElementById('profile_photo_camera').value = ''; document.getElementById('profile_photo_base64').value = '';"
                            class="px-2.5 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer inline-flex items-center gap-1">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Remove</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Your Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
            </div>

            @if(!$user->isAssistant())
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Portal / Institute Brand Name (Optional)</label>
                    <input type="text" name="brand_name" value="{{ old('brand_name', $user->brand_name) }}"
                           placeholder="e.g. Sipsara Academy or Mr. Perera Classes"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Shown in your sidebar header, student ID passes, and fee receipts instead of a generic portal name.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Portal Accent Color Theme</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($palettes as $key => $palette)
                            <label class="relative rounded-xl border-2 p-3 cursor-pointer transition-all flex items-center gap-2.5"
                                   :class="selectedColor === '{{ $key }}' ? 'border-slate-900 bg-slate-50 shadow-xs' : 'border-slate-200 hover:border-slate-300'">
                                <input type="radio" name="theme_color" value="{{ $key }}" x-model="selectedColor" class="sr-only">
                                <span class="w-7 h-7 rounded-lg shrink-0 shadow-xs flex items-center justify-center text-white text-xs"
                                      style="background: {{ $palette['gradient'] }};">
                                    <i class="fa-solid fa-check" x-show="selectedColor === '{{ $key }}'"></i>
                                </span>
                                <span class="text-xs font-bold text-slate-800 truncate">{{ $palette['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md transition-all cursor-pointer inline-flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Save Profile & Theme</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function compressProfilePhoto(fileInput) {
    if (!fileInput || !fileInput.files || !fileInput.files[0]) return;
    const file = fileInput.files[0];
    if (!file.type.match(/^image\//)) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        const img = new Image();
        img.onload = function() {
            const maxDim = 600;
            let width = img.width;
            let height = img.height;
            if (width > maxDim || height > maxDim) {
                if (width > height) {
                    height = Math.round((height * maxDim) / width);
                    width = maxDim;
                } else {
                    width = Math.round((width * maxDim) / height);
                    height = maxDim;
                }
            }
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            canvas.getContext('2d').drawImage(img, 0, 0, width, height);
            const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            const b64 = document.getElementById('profile_photo_base64');
            if (b64) {
                b64.value = dataUrl;
                fileInput.value = '';
            }
            const root = document.querySelector('[x-data]');
            if (root && root._x_dataStack && root._x_dataStack[0]) {
                root._x_dataStack[0].photoPreview = dataUrl;
            }
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
@endsection
