@php
    $reviews = [
        "Emily Hart" => [
            "We've been taking dance at Breaking Ground for the last two years and it has been a fantastic experience. Very organized, great communication and the building is beautiful.",
        ],
        "Francesca Fernandez" => [
            "My girls have been at Breaking Ground since they were 2 years old. It’s been such an incredible experience to watch them grow, have fun and build confidence. The instructors have been incredible!",
            "We’ve also had birthday parties here- so organized and fun. The glow theme is awesome.",
        ],
        "Erin Sica" => [
            "Amazing studio. From the knowledge and instructional ability of the teachers to the impressive organization and clear communication home, this studio is above and beyond. The professionalism and quality of performance is elite. I would recommend this studio to anyone who wants their child to have a memorable performing arts experience in the realm of dance!",
        ],
        "Kristyna Russo" => [
            "BGDC is a 2nd home for both of my girls! The teachers are amazing, the facility is clean, the recital and attention to details is unmatched! We would highly recommend this studio.",
        ],
        "Lauren Cipriano" => [
            "I can’t say enough great things about Breaking Ground Dance Center. We started here when my oldest was just 2.5 years old and now have both my daughters in various dance classes. The teachers are so talented and sweet- my girls look forward to coming every week. The studio is super organized and professional. As a dancer for 16 years growing up, Breaking Ground has exceeded my expectations! We look forward to many years ahead!",
        ],
        "Kim K." => [
            "Thank you for such a wonderful birthday party! My daughter was absolutely thrilled and had the BEST time. Everything was fantastic, and we couldn't have been happier with how it all turned out. The teacher and her crew were absolutely fantastic with all of the birthday guests. We just loved everything — the décor, the people, the cupcakes! It was all just amazing, and you made the day so special.",
        ],
    ];
@endphp

<section id="testimonial-bg" aria-labelledby="community-reviews-heading">
    <div id="carousel-testimonial-wrap">
        <h2 id="community-reviews-heading" class="text-center pt-3">Our Community Speaks</h2>
        <div id="carouselTestimonial" class="carousel carousel-dark slide pb-5" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach ($reviews as $name => $paragraphs)
                    <button type="button" data-bs-target="#carouselTestimonial" data-bs-slide-to="{{ $loop->index }}"
                            @if ($loop->first) class="active" aria-current="true" @endif
                            aria-label="Review by {{ $name }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach ($reviews as $name => $paragraphs)
                    <div class="carousel-item{{ $loop->first ? ' active' : '' }}">
                        <div class="row g-0 align-items-center p-2 p-md-3">
                            <div class="col-md-3 text-center">
                                <img src="/images/guarantee.png" alt="Parent satisfaction guarantee" class="img-fluid">
                            </div>
                            <div class="col-md-9 p-3">
                                <p class="txt-red mb-2" role="img" aria-label="5 out of 5 stars"><span aria-hidden="true">&#9733; &#9733; &#9733; &#9733; &#9733;</span></p>
                                <blockquote class="mb-1">
                                    @foreach ($paragraphs as $paragraph)
                                        <p class="mb-1">{{ $paragraph }}</p>
                                    @endforeach
                                </blockquote>
                                <span>– {{ $name }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
