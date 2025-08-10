@php
    $announcements = apply_filters('announcement_display_html', null);
    $canRenderAnnouncements = is_plugin_active('announcement') && $announcements && \ArchiElite\Announcement\Models\Announcement::query()->exists();
@endphp

<div class="top-header">
   

    

        {!! Theme::partial('language-switcher') !!}

        @if (is_plugin_active('real-estate') && RealEstateHelper::isLoginEnabled())
            @auth('account')
                <a href="{{ route('public.account.dashboard') }}" class="d-flex gap-2 align-items-center me-3">
                    {{ RvMedia::image(auth('account')->user()->avatar_url, auth('account')->user()->name, attributes: ['class' => 'rounded-circle', 'style' => 'width: 22px']) }}
                    <span class="text-body-2 fw-semibold">{{ auth('account')->user()->name }}</span>
                </a>
            @else
                
            @endauth
        @endif
    </div>
</div>
