@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-[14px] text-[#0c5959] mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
