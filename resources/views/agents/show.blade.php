@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">

        {{-- ✅ LEFT SIDE: AGENT INFO --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">

                    @php
                        $profile = $agent->agentProfile;
                    @endphp

                    <h3 class="card-title">
                        {{ $profile && $profile->business_name ? $profile->business_name : $agent->name }}
                    </h3>

                    @if($profile)
                        <p>
                            <strong>License:</strong>
                            {{ $profile->license_number ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Opening Hours:</strong>
                            {{ $profile->opening_time ?? 'N/A' }}
                            -
                            {{ $profile->closing_time ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Rating:</strong>
                            {{ number_format($profile->average_rating ?? 0, 1) }} / 5
                        </p>
                    @else
                        <p class="text-muted">
                            No profile information has been added for this agent yet.
                        </p>
                    @endif
                    
                    {{-- ✅ MAP PLACEHOLDER --}}
                    <div id="map" style="height: 200px; background: #eee;">
                        Map Loading...
                    </div>

                </div>
            </div>
        </div>

        {{-- ✅ RIGHT SIDE: REVIEWS --}}
        <div class="col-md-8">

            <div class="card mb-4">
                <div class="card-header">Reviews</div>
                <div class="card-body">

                    @foreach($agent->reviewsReceived as $review)
                        <div class="mb-3 border-bottom pb-2">
                            <h5>
                                {{ $review->user->name }}
                                <small class="text-muted">
                                    {{ $review->rating }}/5
                                </small>
                            </h5>
                            <p>{{ $review->comment }}</p>
                            <small class="text-muted">
                                {{ $review->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @endforeach

                    @if($agent->reviewsReceived->isEmpty())
                        <p>No reviews yet.</p>
                    @endif

                </div>
            </div>

            {{-- ✅ ADD REVIEW FORM --}}
            @auth
            <div class="card">
                <div class="card-header">Leave a Review</div>
                <div class="card-body">

                    <form method="POST" action="{{ route('agent.review.store', $agent->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating</label>
                            <select name="rating" id="rating" class="form-control" required>
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Very Good</option>
                                <option value="3">3 - Good</option>
                                <option value="2">2 - Fair</option>
                                <option value="1">1 - Poor</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label">Comment</label>
                            <textarea name="comment"
                                      id="comment"
                                      class="form-control"
                                      rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Submit Review
                        </button>

                    </form>

                </div>
            </div>
            @endauth

        </div>
    </div>
</div>
@endsection
