<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Offers</title>
    <link rel="stylesheet" href="{{ asset('styles/offers.css') }}?v={{ time() }}">
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
</head>
<body>

<div class="offers-container">
    <h2>My Offers</h2>

    <div class="search-bar">
        <span class="iconify" data-icon="mdi:magnify"></span>
        <input type="text" id="search" placeholder="Search offers..." autocomplete="off" />
    </div>

    <!-- AJAX search results container (hidden initially) -->
    <div id="results" style="margin-top: 20px; display:none;">
        <!-- AJAX search results will appear here -->
    </div>

    <!-- Original offers container -->
    <div id="all-offers" style="margin-top: 20px;">
        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        @forelse($offers as $offer)
            <div class="offer-card" data-id="{{ $offer->id }}">
                <div class="offer-content">

                    <div class="offer-left">
                        <div class="offer-header">
                            @if($offer->company_logo)
                                <img src="{{ asset('storage/' . $offer->company_logo) }}" class="company-logo">
                            @else
                                <span class="iconify company-logo-placeholder" data-icon="mdi:domain"></span>
                            @endif
                            <div>
                                <h3>{{ $offer->company_name }}</h3>
                                <strong>{{ $offer->title }}</strong>
                                <p>{{ $offer->location }}</p>
                            </div>
                        </div>

                        <div class="offer-actions">
                            <form action="{{ route('offers.destroy', $offer->id) }}" method="POST" onsubmit="return confirm('Delete this offer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete offer">
                                    <span class="iconify" data-icon="mdi:trash-can-outline"></span>
                                </button>
                            </form>
                            <a href="{{ route('offers.edit', $offer->id) }}" title="Edit offer">
                                <svg xmlns="http://www.w3.org/2000/svg" 
                                     class="iconify" 
                                     data-icon="custom-edit" 
                                     width="30" height="30" 
                                     viewBox="0 0 24 24" 
                                     style="vertical-align: middle; fill: currentColor;">
                                    <g fill="none">
                                        <path d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z"/>
                                        <path fill="currentColor" d="M13 3a1 1 0 0 1 .117 1.993L13 5H5v14h14v-8a1 1 0 0 1 1.993-.117L21 11v8a2 2 0 0 1-1.85 1.995L19 21H5a2 2 0 0 1-1.995-1.85L3 19V5a2 2 0 0 1 1.85-1.995L5 3zm6.243.343a1 1 0 0 1 1.497 1.32l-.083.095l-9.9 9.899a1 1 0 0 1-1.497-1.32l.083-.094z"/>
                                    </g>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="offer-right">
                        <div class="post-date">Posted on {{ $offer->created_at->format('d F Y') }}</div>

                        <p class="offer-description">{{ $offer->description }}</p>

                        <div class="contact-icons">
                            <a>Contact Details</a>
                            @if($offer->phone_number)
                                <a href="tel:{{ $offer->phone_number }}" title="Call phone">
                                    <span class="iconify" data-icon="mdi:phone"></span>
                                </a>
                            @endif

                            @if(Auth::user() && Auth::user()->email)
                                <a href="mailto:{{ Auth::user()->email }}" title="Send email">
                                    <span class="iconify" data-icon="mdi:email"></span>
                                </a>
                            @endif

                            @if($offer->website_url)
                                <a href="{{ $offer->website_url }}" target="_blank" title="Visit website">
                                    <span class="iconify" data-icon="mdi:web"></span>
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <p>No offers found.</p>
        @endforelse
    </div>

    <div class="back-icon" style="margin-top: 30px;">
        <a href="javascript:history.back()" title="Go Back">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    const csrfToken = '{{ csrf_token() }}';
    const userEmail = '{{ Auth::user()->email }}';

    $(document).ready(function () {
        let debounceTimeout;

        $('#search').on('keyup', function () {
            clearTimeout(debounceTimeout);
            let query = $(this).val().trim();

            if (query.length < 2) {
                $('#results').empty().hide();
                $('#all-offers').show();
                return;
            }

            debounceTimeout = setTimeout(() => {
                $('#all-offers').hide();
                $('#results').show().html('<p>Loading...</p>');

                $.ajax({
                    url: "{{ route('offers.search') }}",
                    method: "GET",
                    data: { search: query },
                    success: function (offers) {
                        let html = '';
                        if (offers.length > 0) {
                            offers.forEach(offer => {
                                html += `
                                    <div class="offer-card" data-id="${offer.id}">
                                        <div class="offer-content">

                                            <div class="offer-left">
                                                <div class="offer-header">
                                                    ${offer.company_logo 
                                                        ? `<img src="/storage/${offer.company_logo}" class="company-logo">`
                                                        : `<span class="iconify company-logo-placeholder" data-icon="mdi:domain"></span>`
                                                    }
                                                    <div>
                                                        <h3>${offer.company_name}</h3>
                                                        <strong>${offer.title}</strong>
                                                        <p>${offer.location}</p>
                                                    </div>
                                                </div>
                                                <div class="offer-actions">
                                                    <form action="/offers/${offer.id}" method="POST" onsubmit="return confirm('Delete this offer?')">
                                                        <input type="hidden" name="_token" value="${csrfToken}">
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <button type="submit" title="Delete offer">
                                                            <span class="iconify" data-icon="mdi:trash-can-outline"></span>
                                                        </button>
                                                    </form>
                                                    <a href="/offers/${offer.id}/edit" title="Edit offer">
                                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                                             class="iconify" 
                                                             data-icon="custom-edit" 
                                                             width="30" height="30" 
                                                             viewBox="0 0 24 24" 
                                                             style="vertical-align: middle; fill: currentColor;">
                                                            <g fill="none">
                                                                <path d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z"/>
                                                                <path fill="currentColor" d="M13 3a1 1 0 0 1 .117 1.993L13 5H5v14h14v-8a1 1 0 0 1 1.993-.117L21 11v8a2 2 0 0 1-1.85 1.995L19 21H5a2 2 0 0 1-1.995-1.85L3 19V5a2 2 0 0 1 1.85-1.995L5 3zm6.243.343a1 1 0 0 1 1.497 1.32l-.083.095l-9.9 9.899a1 1 0 0 1-1.497-1.32l.083-.094z"/>
                                                            </g>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="offer-right">
                                                <div class="post-date">Posted on ${offer.created_at_formatted}</div>

                                                <p class="offer-description">${offer.description}</p>

                                                <div class="contact-icons">
                                                    <a>Contact Details</a>
                                                    ${offer.phone_number 
                                                        ? `<a href="tel:${offer.phone_number}" title="Call phone"><span class="iconify" data-icon="mdi:phone"></span></a>` 
                                                        : ''}
                                                    ${userEmail 
                                                        ? `<a href="mailto:${userEmail}" title="Send email"><span class="iconify" data-icon="mdi:email"></span></a>` 
                                                        : ''}
                                                    ${offer.website_url 
                                                        ? `<a href="${offer.website_url}" target="_blank" title="Visit website"><span class="iconify" data-icon="mdi:web"></span></a>` 
                                                        : ''}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            html = '<p>No offers found.</p>';
                        }
                        $('#results').html(html);

                        // Re-init Iconify icons inside new content
                        if (window.Iconify) {
                            window.Iconify.scan();
                        }
                    },
                    error: function () {
                        $('#results').html('<p>Error fetching offers.</p>');
                    }
                });
            }, 300); // debounce delay
        });
    });
</script>


</body>
</html>


