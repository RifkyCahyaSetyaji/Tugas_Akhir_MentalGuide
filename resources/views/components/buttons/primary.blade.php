<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full bg-[#0c5959] hover:bg-[#094747] text-white font-bold py-3.5 px-4 rounded-[10px] transition duration-150 ease-in-out text-center shadow-md text-[16px]']) }}>
    {{ $slot }}
</button>
