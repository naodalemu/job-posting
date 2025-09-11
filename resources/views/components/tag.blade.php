@props(["size" => "small"])

<a
    {{ $attributes->merge(["class" => "bg-white/20 hover:bg-white/30 py-1 rounded-full transition-colors duration-300 text-nowrap" . ( $size == 'large' ? ' text-base px-4' : ' text-xs px-3' ), "href" => "#"]) }}>{{ $slot }}</a>
