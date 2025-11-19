@props(['title' => ''])

<x-layout.app>
    @section('content')
        {{ $slot }}
    @endsection
</x-layout.app>
