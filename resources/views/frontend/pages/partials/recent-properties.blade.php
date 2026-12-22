@if($recentProperties->isNotEmpty())
    @foreach($recentProperties as $property)
        <div class="media recent-property-item">
            <div class="media-left recent-property-thumb">
                <a href="{{ route('fe.singleProperty', $property->slug) }}">
                    @if($property->featured_image && file_exists(public_path('common/images/small/'.$property->featured_image)))
                        <img class="media-object" src="{{ asset('common/images/small/'.$property->featured_image) }}" alt="{{ $property->title }}" loading="lazy">
                    @elseif($property->featured_image && file_exists(public_path('common/images/'.$property->featured_image)))
                        <img class="media-object" src="{{ asset('common/images/'.$property->featured_image) }}" alt="{{ $property->title }}" loading="lazy">
                    @else
                        <img class="media-object" src="{{ asset('common/images/no-photo.png') }}" alt="{{ $property->title }}" loading="lazy">
                    @endif
                </a>
            </div>
            <div class="media-body recent-property-body">
                <h6 class="media-heading">
                    <a href="{{ route('fe.singleProperty', $property->slug) }}">{{ $property->title }}</a>
                </h6>
                <span class="recent-property-date">{{ date('M j, Y', strtotime($property->created_at)) }}</span>
                <span class="recent-property-price">Rs. {{ number_format((float) $property->price) }}</span>
            </div>
        </div>
    @endforeach
@else
    <p class="recent-prop-empty">No recent properties available.</p>
@endif
