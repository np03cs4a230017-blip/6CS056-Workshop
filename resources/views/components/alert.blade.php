@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">
        {{ session($type) }}
    </div>
@endif
