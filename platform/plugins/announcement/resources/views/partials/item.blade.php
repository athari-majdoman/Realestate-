<div
    data-announcement-id="{{ $announcement->getKey() }}"
    style="display: none;"
    @class([
        'ae-anno-announcement',
        'ae-anno-announcement__bottom' => \ArchiElite\Announcement\AnnouncementHelper::isBottomPlacement(),
    ])
>
    
</div>
