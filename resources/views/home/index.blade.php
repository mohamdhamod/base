@extends('layout.home.main')
@include('layout.extra_meta')

@section('content')
{{-- Hero Section - Compact & Modern --}}
<section class="hero-section">
    <div class="container py-4 py-md-5">
        <div class="row g-3 g-md-4 align-items-center">
            {{-- Left Content --}}
            <div class="col-lg-6">
                <div class="hero-content">
                    @auth
                        <span class="badge bg-success mb-2">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            {{ __('translation.home.welcome_back') }}, {{ auth()->user()->name }}
                        </span>
                    @else
                        <span class="badge bg-primary mb-2">
                            <i class="bi bi-heart-pulse-fill me-1"></i>
                            {{ __('translation.home.your_health_partner') }}
                        </span>
                    @endauth

                    <h1 class="hero-title mb-2">
                        {{ __('translation.home.welcome_title') }}
                        <span class="text-primary">{{ __('translation.home.welcome_title_highlight') }}</span>
                    </h1>

                    <p class="hero-subtitle text-muted mb-3">
                        {{ __('translation.home.welcome_subtitle') }}
                    </p>

                    
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')

@endpush

@push('scripts')
<script>

</script>
@endpush
