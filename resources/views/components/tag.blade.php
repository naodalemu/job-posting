@props(["tag", "size" => "small"])

<a
    {{ $attributes->merge(["class" => "bg-white/10 hover:bg-white/30 py-1 rounded-full transition-colors duration-300 text-nowrap font-bold" . ( $size == "large" ? " text-base px-4" : " text-2xs px-3" ), "href" => "/tags/" . strtolower($tag->name)]) }}>{{ $tag->name }}</a>
