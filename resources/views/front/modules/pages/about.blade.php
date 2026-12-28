@extends('front.layouts.app')
@section('content')
<section class="fw-page-hero fw-about-hero">
    <div class="container-fluid fw-shell fw-about-hero-inner">
        <p class="fw-eyebrow">THE FURNISHWORLDS STORY</p>
        <h1>Spaces that feel<br><em>like home.</em></h1>
        <p class="fw-hero-copy">Thoughtfully made furniture for the moments, rituals and people that make a house your own.</p>
        <a class="fw-button" href="/page/contact-us">Let’s talk <span aria-hidden="true">→</span></a>
    </div>
    <div class="fw-hero-note"><span>01</span> Made for living, made to last</div>
</section>

<section class="fw-story-section fw-section">
    <div class="container-fluid fw-shell fw-story-grid">
        <div class="fw-story-image">
            <img src="https://furnishworlds.com/uploads/categories/AUG2026/1787566214.jpg" alt="Dining furniture for a warm, thoughtfully furnished home" loading="lazy">
            <span class="fw-image-caption">A little more meaning in every room.</span>
        </div>
        <div class="fw-story-copy">
            <p class="fw-eyebrow">WHO WE ARE</p>
            <h2>Good furniture.<br><em>Better everyday living.</em></h2>
            <p>At Furnishworlds, we believe the right piece of furniture does more than fill a room. It brings people together, makes everyday routines feel special and gives your home its own character.</p>
            <p>We bring together timeless forms, considered details and practical comfort to help you create a home that feels unmistakably yours.</p>
            <div class="fw-signoff"><span class="fw-signoff-mark">F</span><span>Made with care, for your home.</span></div>
        </div>
    </div>
</section>
<section>
    <div class="container-fluid fw-shell">
        <p>{!! $page->description !!}</p>
    </div>
</section>
<section class="fw-room-section fw-section">
    <div class="container-fluid fw-shell">
        <div class="fw-room-heading">
            <div>
                <p class="fw-eyebrow">ROOM FOR EVERY MOMENT</p>
                <h2>Where will your story<br><em>begin?</em></h2>
            </div>
            <p>From slow mornings to lively dinners, find inspiration for the spaces that bring your days together.</p>
        </div>
        <div class="fw-room-grid">
            <a class="fw-room-card fw-room-living" href="https://furnishworlds.com/living-room">
                <img src="https://furnishworlds.com/uploads/categories/AUG2026/1787564368.jpg" alt="" loading="lazy">
                <span>01 / UNWIND</span>
                <h3>Living room</h3>
                <span class="fw-room-link">Explore living room <span aria-hidden="true">→</span></span>
            </a>
            <a class="fw-room-card fw-room-bedroom" href="https://furnishworlds.com/bedroom">
                <img src="https://furnishworlds.com/uploads/categories/AUG2026/1787565613.jpg" alt="" loading="lazy">
                <span>02 / REST</span>
                <h3>Bedroom</h3>
                <span class="fw-room-link">Explore bedroom <span aria-hidden="true">→</span></span>
            </a>
            <a class="fw-room-card fw-room-dining" href="https://furnishworlds.com/dining-and-kitchen">
                <img src="https://furnishworlds.com/uploads/categories/AUG2026/1787566214.jpg" alt="" loading="lazy">
                <span>03 / GATHER</span>
                <h3>Dining &amp; kitchen</h3>
                <span class="fw-room-link">Explore dining <span aria-hidden="true">→</span></span>
            </a>
        </div>
    </div>
</section>
@endsection