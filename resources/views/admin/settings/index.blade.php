@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Site Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Nama Website</label>
            <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']->value ?? '') }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
        </div>

        <!-- Site Description -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Deskripsi Website</label>
            <textarea name="site_description" rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">{{ old('site_description', $settings['site_description']->value ?? '') }}</textarea>
        </div>

        <!-- Max File Upload -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Maksimum Upload (Bytes)</label>
            <input type="number" name="max_file_upload"
                   value="{{ old('max_file_upload', $settings['max_file_upload']->value ?? 1048576) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
            <small class="text-gray-500">Minimal 1048576 (1MB)</small>
        </div>

        <!-- Forum Enabled -->
        <div class="mb-4 flex items-center gap-2">
            <input type="checkbox" name="forum_enabled" value="1"
                   {{ old('forum_enabled', $settings['forum_enabled']->value ?? false) ? 'checked' : '' }}>
            <label class="text-sm font-medium text-gray-700">Aktifkan Forum</label>
        </div>

        <!-- Registration Enabled -->
        <div class="mb-4 flex items-center gap-2">
            <input type="checkbox" name="registration_enabled" value="1"
                   {{ old('registration_enabled', $settings['registration_enabled']->value ?? false) ? 'checked' : '' }}>
            <label class="text-sm font-medium text-gray-700">Aktifkan Pendaftaran User Baru</label>
        </div>

        <!-- Google OAuth -->
        <div class="mb-6 flex items-center gap-2">
            <input type="checkbox" name="google_oauth_enabled" value="1"
                   {{ old('google_oauth_enabled', $settings['google_oauth_enabled']->value ?? false) ? 'checked' : '' }}>
            <label class="text-sm font-medium text-gray-700">Aktifkan Login dengan Google</label>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
