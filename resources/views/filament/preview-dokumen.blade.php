@php
    $url = asset('storage/' . $record->file_path);
    $ext = pathinfo($record->file_path, PATHINFO_EXTENSION);
@endphp

@if(strtolower($ext) == 'pdf')
    <div class="w-full h-[500px] flex items-center justify-center">
        <iframe src="{{ $url }}" class="w-full h-full border rounded"></iframe>
    </div>
@else
    <a href="{{ $url }}" target="_blank" class="text-blue-600 underline">
        Download File
    </a>
@endif
    