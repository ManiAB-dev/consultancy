<?php  
include_once('layout/header.php');
?>


<main id="main">
        <header class="hero short">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <span class="eyebrow enter">Contact</span>
                        <h1 class="enter d1">Book your consultation.</h1>
                        <p class="lead enter d1 mb-0">Choose a day and time. We confirm by email within one working day.
                        </p>
                    </div>
                </div>
            </div>
        </header>
        <section class="section" id="book">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-4" data-aos="fade-up">
                        <h2 class="h3">Talk to us</h2>
                        <ul class="contact-list mt-4">
                            <li><i class="bi bi-envelope"></i><span>hello@globalpath.example</span></li>
                            <li><i class="bi bi-clock"></i><span>Monday to Saturday, 9:00–18:00</span></li>
                            <li><i class="bi bi-camera-video"></i><span>Video or phone, from anywhere</span></li>
                        </ul>
                        <p class="text-muted small">Slots shown are sample times. Edit them in <code>contact.php</code>
                            to match your calendar.</p>
                    </div>
                    <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                        <form id="bookingForm" class="booking" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="name">Full name</label><input
                                        class="form-control" id="name" name="name" required minlength="2"
                                        autocomplete="name">
                                    <div class="invalid-feedback">Enter your full name.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="email">Email</label><input
                                        type="email" class="form-control" id="email" name="email" required
                                        autocomplete="email">
                                    <div class="invalid-feedback">Enter a valid email.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="phone">Phone or
                                        WhatsApp</label><input type="tel" class="form-control" id="phone" name="phone"
                                        required pattern="[0-9+\s\-]{8,15}" autocomplete="tel">
                                    <div class="invalid-feedback">Enter a valid number.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="country">Target
                                        country</label><select class="form-select" id="country" name="country" required>
                                        <option value="">Select one</option>
                                        <option>Germany</option>
                                        <option>Canada</option>
                                        <option>United Kingdom</option>
                                        <option>Australia</option>
                                        <option>UAE / Gulf</option>
                                        <option>Other / not sure</option>
                                    </select>
                                    <div class="invalid-feedback">Choose a country.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="service">Service</label><select
                                        class="form-select" id="service" name="service" required>
                                        <option value="">Select one</option>
                                        <option>Country matching</option>
                                        <option>CV and cover letter</option>
                                        <option>Visa guidance</option>
                                        <option>Language exam plan</option>
                                        <option>Interview practice</option>
                                        <option>Pre-departure orientation</option>
                                        <option>Not sure yet</option>
                                    </select>
                                    <div class="invalid-feedback">Choose a service.</div>
                                </div>
                                <div class="col-md-6"><label class="form-label" for="date">Preferred date</label><input
                                        type="date" class="form-control" id="date" name="date" required>
                                    <div class="invalid-feedback">Pick a date (not a Sunday).</div>
                                </div>
                                <div class="col-12"><span class="form-label d-block" id="slotLabel">Preferred
                                        time</span>
                                    <div class="slots" role="radiogroup" aria-labelledby="slotLabel"><input type="radio"
                                            name="slot" id="s0" value="10:00"><label for="s0">10:00</label><input
                                            type="radio" name="slot" id="s1" value="11:30"><label
                                            for="s1">11:30</label><input type="radio" name="slot" id="s2"
                                            value="14:00"><label for="s2">14:00</label><input type="radio" name="slot"
                                            id="s3" value="16:00"><label for="s3">16:00</label><input type="radio"
                                            name="slot" id="s4" value="17:30"><label for="s4">17:30</label></div>
                                    <div id="slotErr" class="text-danger small mt-2 d-none">Choose a time.</div>
                                </div>
                                <div class="col-12"><span class="form-label d-block" id="modeLabel">How should we
                                        call?</span>
                                    <div class="slots" role="radiogroup" aria-labelledby="modeLabel"><input type="radio"
                                            name="mode" id="m1" value="Video call" checked><label for="m1">Video
                                            call</label><input type="radio" name="mode" id="m2"
                                            value="Phone call"><label for="m2">Phone call</label></div>
                                </div>
                                <div class="col-12"><label class="form-label" for="message">Anything we should know?
                                        (optional)</label><textarea class="form-control" id="message" name="message"
                                        rows="3"></textarea></div>
                                <div class="col-12"><button class="btn btn-main btn-lg w-100" type="submit">Request my
                                        consultation</button></div>
                            </div>
                            <div id="ok" class="alert alert-success mt-3 d-none" role="status">Your email app has opened
                                with your request. Press send there and we will confirm your slot within one working
                                day.</div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
<?php
include_once('layout/footer.php');
?>