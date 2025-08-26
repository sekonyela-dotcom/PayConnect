<div>
    <div class="search-bar">
        <span class="iconify" data-icon="mdi:magnify"></span>
        <input
            type="text"
            wire:model.debounce.500ms="search"
            placeholder="Search offers..."
            autocomplete="off"
            class="form-control"
            style="padding:8px; width:300px; border:1px solid #ccc; border-radius:4px;"
        >
    </div>

    <ul class="list-group mt-2">
        @if(trim($search) === '')
            <li class="list-group-item text-muted">Start typing to search offers...</li>
        @elseif($offers->count())
            @foreach($offers as $offer)
                <li class="list-group-item offer-card" style="margin-bottom:10px; border-radius:5px;">
                    <h5>{{ $offer->title }}</h5>
                    <p><strong>Company:</strong> {{ $offer->company_name }}</p>
                    <p><strong>Location:</strong> {{ $offer->location }}</p>
                    <p>{{ \Illuminate\Support\Str::limit($offer->description, 100) }}</p>
                </li>
            @endforeach
        @else
            <li class="list-group-item text-muted">No offers found.</li>
        @endif
    </ul>
</div>

<style>
    .search-bar {
        display: flex;
        align-items: center;
        background: #e9ecef;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .search-bar .iconify {
        margin-right: 10px;
    }
    .offer-card {
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 15px;
    }
</style>



