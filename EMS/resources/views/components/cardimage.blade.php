<div class="card h-100">
    <img src="{{ $imageUrl }}"
        alt="{{ $imageAlt }}"
        class="card-img-top"
        style="height: 210px; object-fit: cover;">

    <div class="card-body d-flex flex-column">
        <h5 class="card-title" style="font-size: 16px; font-weight: 700;">
            {{ $title }}
        </h5>
        <p class="card-text flex-grow-1 text-secondary">{{ $content }}</p>
        <p class="card-text small text-secondary mb-3">
            <strong>Start:</strong> {{ $sdate }} &nbsp; <strong>End:</strong> {{ $edate }}
        </p>
        <a class="text-decoration-none" href="{{ route('space_event.runnigEvents', ['newEventId' => $eid]) }}">
            <button type="button" class="btn btn-primary w-100">
                View details
            </button>
        </a>
    </div>
</div>