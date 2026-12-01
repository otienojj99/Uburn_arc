@extends('layouts.app') {{-- Use a minimal layout, not your full storefront layout --}}

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
    <h1 class="text-6xl font-display text-[#14151A] mb-4">404</h1>
    <p class="text-lg text-[#8B8681] mb-8">
        The page you are looking for could not be found.
    </p>
    <a href="{{ url('/') }}" class="px-6 py-3 bg-[#CFFF04] text-[#14151A] font-semibold rounded-full hover:bg-[#b8e604] transition">
        Return to Store
    </a>
</div>
@endsection