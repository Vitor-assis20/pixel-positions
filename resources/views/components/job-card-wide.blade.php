@props(['job'])
<x-panel class="flex gap-x-6">
    <div>
        <x-employer-logo :employer="$job->employer"/>
   </div>

    <div class="flex-1 flex flex-col">
        <div class="self-start text-left">
            <a href="#"class="text-sm text-gray-400" >{{ $job->employer->name }}</a>
            
            <h3 class="font-bold text-xl text-justify group-hover:text-blue-600 transition-colors duration-300">{{ $job->title }}</h3>
            
        </div>
        <p class="text-sm text-gray-400 mt-auto text-left">{{ $job->schedule }} - {{ $job->salary }}</p>


    </div>


    <div>
        @foreach ($job->tags as $tag)
            <x-tag size='small' :tag="$tag"/>
        @endforeach
    </div>    
</x-panel>