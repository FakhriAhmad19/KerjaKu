@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition duration-150']) }}>
