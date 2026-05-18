@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full bg-[#EAEFEF] border-none rounded-[10px] focus:ring-2 focus:ring-[#0c5959] text-[15px] py-3.5 px-4 text-[#0c5959] placeholder-[#79a6a6] mb-1']) !!}>
