@extends('layouts.app')

@section('title', 'Edit Profil - Relora')

@section('footer_links')
    <span class="text-slate-400">&copy; {{ date('Y') }} COD Market Malang. Prioritas Aman &amp; Terverifikasi.</span>
@endsection

@php
    $input = 'w-full h-11 px-4 rounded-xl bg-white border border-slate-200 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#076653]/25 transition';
    $inputErr = 'border-red-400 focus:ring-red-500/20';
    $baris = 'grid sm:grid-cols-[130px_1fr] gap-x-4 gap-y-2 items-start';
    $label = 'text-xs font-semibold text-slate-800 sm:pt-3.5';

    $provinsiNow   = old('provinsi', $user->provinsi ?: 'Jawa Timur');
    $kotaNow       = old('kota', $user->kota ?: 'Malang');
    $teleponTampil = old('telepon', trim(chunk_split((string) $user->telepon, 4, ' ')));
    $namaTampilNow = old('name', $user->name);
    $daftarKota    = $wilayah[$provinsiNow] ?? [];
@endphp

@section('content')
<form id="form-profil" method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" novalidate data-wilayah="{{ json_encode($wilayah, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}">
    @csrf
    @method('PATCH')

    <div class="-mt-7 -mx-4 sm:-mx-7 mb-6 bg-white border-b border-slate-100 px-4 sm:px-7 h-12 flex items-center gap-3 text-sm">
        <a href="{{ route('profil') }}" aria-label="Kembali ke Profil" class="text-slate-700 hover:text-[#076653] transition">
            <x-icon name="arrow-left" class="w-5 h-5" />
        </a>
        <a href="{{ route('profil') }}" class="text-slate-500 hover:text-slate-800 transition">Profil</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5 text-slate-400" />
        <span class="font-bold text-slate-900">Edit Profil</span>
    </div>

    <div class="grid lg:grid-cols-[5fr_9fr] gap-6 lg:gap-8 lg:px-8 items-start">
        <section class="bg-white rounded-[28px] border border-slate-100 shadow-sm px-6 py-10 flex flex-col items-center text-center">
            <div class="relative">
                <div class="w-[116px] h-[116px] rounded-full border-4 border-emerald-400 p-1">
                    <img id="foto-preview" src="{{ $user->foto_profil ? asset($user->foto_profil) : '' }}" alt="Foto profil" class="{{ $user->foto_profil ? '' : 'hidden' }} w-full h-full rounded-full object-cover">
                    <div id="foto-inisial" class="{{ $user->foto_profil ? 'hidden' : '' }} brand-grad w-full h-full rounded-full flex items-center justify-center text-4xl font-bold text-[#0C342C]">
                        {{ mb_strtoupper(mb_substr($namaTampilNow, 0, 1)) }}
                    </div>
                </div>
                <button type="button" id="btn-foto" aria-label="Ganti foto profil"
                        class="absolute right-0 bottom-1 w-8 h-8 rounded-full bg-[#0F5C50] text-white ring-2 ring-white flex items-center justify-center hover:bg-[#0B4A40] transition">
                    <x-icon name="camera" class="w-4 h-4" />
                </button>
            </div>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png" class="hidden">
            <p id="foto-pesan" class="hidden mt-3 text-xs text-red-600"></p>

            <h2 id="nama-tampil" class="mt-5 text-2xl font-bold text-slate-900 break-words max-w-full">{{ $namaTampilNow }}</h2>
            <span class="mt-2 inline-flex items-center gap-1 bg-emerald-100 text-[#076653] text-[11px] font-semibold px-3 py-1 rounded-full">
                <x-icon name="check" class="w-3 h-3" /> Terverifikasi
            </span>
            <p class="mt-2 text-sm text-slate-400 break-all">{{ $user->email }}</p>
        </section>

        <section class="bg-white rounded-[28px] border border-slate-100 shadow-sm p-6 sm:p-8">
            <h1 class="flex items-center gap-3 text-xl font-bold text-slate-900">
                <x-icon name="pencil" class="w-5 h-5 text-[#076653]" :filled="true" /> Edit Profil
            </h1>

            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 text-red-700 text-xs px-4 py-3">
                    <p class="font-semibold mb-1">Periksa kembali isian kamu:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach (array_unique($errors->all()) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-6 space-y-5">
                <div class="{{ $baris }}">
                    <label for="name" class="{{ $label }}">Nama Pengguna</label>
                    <input id="name" name="name" type="text" maxlength="50" value="{{ $namaTampilNow }}" class="{{ $input }} @error('name') {{ $inputErr }} @enderror">
                </div>

                <div class="{{ $baris }}">
                    <label for="email" class="{{ $label }}">Email</label>
                    <input id="email" type="email" value="{{ $user->email }}" disabled class="w-full h-11 px-4 rounded-xl bg-slate-100 border border-slate-200 text-sm text-slate-500 cursor-not-allowed">
                </div>

                <div class="{{ $baris }}">
                    <label for="telepon" class="{{ $label }}">Nomor Telepon</label>
                    <input id="telepon" name="telepon" type="text" inputmode="numeric" value="{{ $teleponTampil }}" placeholder="0812 3456 7890" class="{{ $input }} @error('telepon') {{ $inputErr }} @enderror">
                </div>

                <div class="{{ $baris }}">
                    <label for="provinsi" class="{{ $label }}">Lokasi</label>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="relative">
                            <x-icon name="pin" class="w-4 h-4 text-[#076653] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" :filled="true" />
                            <select id="provinsi" name="provinsi" class="{{ $input }} appearance-none pl-10 pr-9 @error('provinsi') {{ $inputErr }} @enderror">
                                @foreach (array_keys($wilayah) as $p)
                                    <option value="{{ $p }}" @selected($provinsiNow === $p)>{{ $p }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron-down" class="w-4 h-4 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                        <div class="relative">
                            <select id="kota" name="kota" aria-label="Kota" data-kota-terpilih="{{ $kotaNow }}" class="{{ $input }} appearance-none pr-9 @error('kota') {{ $inputErr }} @enderror">
                                @foreach ($daftarKota as $k)
                                    <option value="{{ $k }}" @selected($kotaNow === $k)>{{ $k }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron-down" class="w-4 h-4 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                        </div>
                    </div>
                </div>

                <div class="{{ $baris }}">
                    <label for="bio" class="{{ $label }}">Bio</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="200" class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm leading-relaxed text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#076653]/25 transition resize-none @error('bio') {{ $inputErr }} @enderror">{{ old('bio', $user->bio) }}</textarea>
                </div>
            </div>

            <div class="mt-7 flex items-center justify-end gap-3">
                <a href="{{ route('profil') }}" class="h-11 px-6 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 inline-flex items-center hover:bg-slate-50 transition">Batal</a>
                <button type="submit" id="btn-simpan" class="h-11 px-5 rounded-xl bg-[#0F5C50] text-sm font-bold text-white inline-flex items-center gap-2 hover:bg-[#0B4A40] transition">
                    <x-icon name="save" class="w-4 h-4" /> Simpan Perubahan
                </button>
            </div>
        </section>
    </div>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/profil-edit.js') }}"></script>
@endpush