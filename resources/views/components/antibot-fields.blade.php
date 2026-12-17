@php
    $a = random_int(2, 9);
    $b = random_int(1, 8);
    $token = \Illuminate\Support\Facades\Crypt::encryptString(json_encode([
        'ts' => time(),
        'sum' => $a + $b,
    ]));
@endphp

{{-- Honeypot-ловушка для ботов --}}
<div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
    <label for="hp_website_{{ $a }}_{{ $b }}">Ваш сайт</label>
    <input id="hp_website_{{ $a }}_{{ $b }}" type="text" name="website" value="" tabindex="-1" autocomplete="off">
</div>

<input type="hidden" name="form_token" value="{{ $token }}">

<div class="bg-[#F2F7FB] border border-[#D3E2EE] rounded-xl p-3.5 flex items-center justify-between gap-4">
    <span class="text-xs text-[#0E2F3F]">
        Защита от ботов: сколько будет <strong class="font-mono">{{ $a }} + {{ $b }}</strong>? *
    </span>
    <input type="number" name="antibot_answer" inputmode="numeric" required placeholder="Ответ"
        class="w-20 bg-white border border-[#D3E2EE] rounded-lg px-3 py-1.5 text-sm font-mono text-center text-[#0E2F3F] focus:outline-none focus:border-[#2CA9CB]">
</div>