<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', [
            'user' => Auth::user(),
            'palettes' => User::THEME_PALETTES,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $hasBase64Photo = $request->filled('photo_base64') && str_starts_with((string) $request->input('photo_base64'), 'data:image/');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:120'],
            'theme_color' => ['required', 'string', Rule::in(array_keys(User::THEME_PALETTES))],
            'photo' => $hasBase64Photo ? ['nullable'] : ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,heic,heif,avif', 'max:10240'],
            'photo_base64' => ['nullable', 'string'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $photoPath = $user->profile_photo_path;

        if ($hasBase64Photo) {
            $base64Data = (string) $request->input('photo_base64');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
                $data = substr($base64Data, strpos($base64Data, ',') + 1);
                $decoded = base64_decode($data);
                if ($decoded !== false) {
                    if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                        Storage::disk('public')->delete($user->profile_photo_path);
                    }
                    $extension = strtolower($type[1]) === 'png' ? 'png' : 'jpg';
                    $filename = 'profiles/'.Str::random(40).'.'.$extension;
                    Storage::disk('public')->put($filename, $decoded);
                    $photoPath = $filename;
                }
            }
        } elseif ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $photoPath = $request->file('photo')->store('profiles', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $photoPath = null;
        }

        $user->update([
            'name' => trim($validated['name']),
            'profile_photo_path' => $photoPath,
            'brand_name' => $user->isAssistant() ? $user->brand_name : (trim((string) ($validated['brand_name'] ?? '')) ?: null),
            'theme_color' => $user->isAssistant() ? $user->theme_color : $validated['theme_color'],
        ]);

        return back()->with('success', 'Profile picture, branding, and theme color updated!');
    }
}
