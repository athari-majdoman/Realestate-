<div class="content-bottom">
    <div class="info-box">
        <ul class="meta">
            @if (RealEstateHelper::isEnabledReview())
                
            @endif

            @if (setting('real_estate_display_views_count_in_detail_page', true))
                <li class="meta-item">
                    <x-core::icon name="ti ti-eye" />
                    @if ($model->views === 1)
                        {{ __('1 Views') }}
                    @else
                        {{ __(':number Views', ['number' => number_format($model->views)]) }}
                    @endif
                </li>
            @endif

            @if (theme_option('real_estate_show_listing_date_on_single_detail_page', 'yes') == 'yes')
                <li class="meta-item">
                    <x-core::icon name="ti ti-calendar" />
                    {{ Theme::formatDate($model->created_at) }}
                </li>
            @endif

            @if ($model->short_address)
                <p class="meta-item">
                    <x-core::icon name="ti ti-map-pin" />
                    {{ $model->short_address }}
                </p>
            @endif
        </ul>
    </div>
   
</div>
