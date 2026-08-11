@if($systemAnnouncement)
    <div class="alert alert-{{ $systemAnnouncement->style }} alert-dismissible mb-3" role="status">
        <div class="d-flex align-items-start">
            <div class="flex-fill">
                @if($systemAnnouncement->title)<div class="fw-bold mb-1">{{ $systemAnnouncement->title }}</div>@endif
                <div>{{ $systemAnnouncement->message }}</div>
            </div>
            <form method="POST" action="{{ route('announcements.dismiss', $systemAnnouncement->uuid) }}">
                @csrf
                <button type="submit" class="btn-close" aria-label="Dismiss announcement"></button>
            </form>
        </div>
    </div>
@endif
