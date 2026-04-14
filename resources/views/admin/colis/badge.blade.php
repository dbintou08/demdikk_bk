@php
    $config = match($status) {
        'enregistre' => ['bg-blue-100 text-blue-800',   'Enregistré'],
        'en_transit' => ['bg-orange-100 text-orange-800','En transit'],
        'arrive'     => ['bg-green-100 text-green-800',  'Arrivé'],
        default      => ['bg-gray-100 text-gray-600',    $status],
    };
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $config[0] }}">
    {{ $config[1] }}
</span>