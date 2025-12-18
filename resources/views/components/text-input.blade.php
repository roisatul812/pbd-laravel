@props([
    'disabled' => false,
])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' =>
            'bg-white/90 border border-pink-300 text-pink-900 placeholder-pink-300 
             focus:ring-pink-400 focus:border-pink-500 rounded-xl shadow-sm
             px-3 py-2 transition'
    ]) !!}
    
>
