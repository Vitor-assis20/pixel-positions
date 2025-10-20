@props(['employer', 'width' => 90])
<img src="https://picsum.photos/seed/{{ $employer->name ?? rand(1,90000) }}/{{$width}}" class="rounded-xl" alt="Company logo">

