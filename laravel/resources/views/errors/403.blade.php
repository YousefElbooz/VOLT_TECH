@extends('layouts.app')

@section('title', 'Unauthorized Access')

@section('content')
<div class="flex items-center justify-center min-h-[60vh]">
    <div class="bg-surface border-4 border-on-background shadow-[8px_8px_0px_0px_#000000] p-8 max-w-xl text-center">
        <div class="flex justify-center mb-6">
            <span class="material-symbols-outlined text-6xl text-error">gavel</span>
        </div>
        <h1 class="font-display-lg text-headline-lg uppercase mb-4 text-on-surface">Access Denied</h1>
        <p class="font-body-md text-on-surface-variant mb-6 text-lg">
            {{ isset($exception) ? $exception->getMessage() : 'You do not have permission to access this page.' }}
        </p>
        <p class="font-body-sm text-error font-bold mb-8 uppercase tracking-widest border-2 border-error py-2 px-4 inline-block">
            403 - Forbidden
        </p>
        <div>
            <a href="{{ auth()->check() && auth()->user()->isStaff() ? auth()->user()->getDashboardRoute() : url('/') }}" class="bg-primary-fixed text-on-primary-fixed font-button text-button uppercase border-2 border-black px-6 py-3 shadow-[4px_4px_0px_0px_#000000] hover:translate-x-1 hover:translate-y-1 hover:shadow-[2px_2px_0px_0px_#000000] transition-all inline-block">
                Return to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
