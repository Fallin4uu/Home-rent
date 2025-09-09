<?php include 'includes/header.php'; ?>

<style>
    .team-member img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
</style>

<section class="bg-light py-5">
    <div class="container text-center">
        <h1 class="display-4">About HomeRent</h1>
        <p class="lead">Making renting in Dhaka simple, transparent, and secure.</p>
    </div>
</section>

<section class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="section-title">Our Mission</h2>
            <p>Finding a home in a bustling city like Dhaka can be a challenge. At HomeRent, our mission is to create a
                seamless and trustworthy rental experience for everyone. We connect property owners with qualified
                tenants through a powerful, easy-to-use platform, ensuring that every listing is verified and every
                interaction is secure.</p>
            <p>We believe that finding your next home should be an exciting journey, not a stressful one. That's why
                we've built a platform that puts you in control, with advanced search tools, direct communication, and
                dedicated support.</p>
        </div>
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=2070&auto=format&fit=crop"
                class="img-fluid rounded shadow" alt="A team collaborating in an office">
        </div>
    </div>
</section>

<section class="py-5 bg-light" aria-labelledby="whyUsTitle">
    <div class="container">
        <h2 id="whyUsTitle" class="text-center section-title">Why Choose Us</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-item p-4">
                    <div class="icon"><i class="bi bi-shield-check"></i></div>
                    <h4>Verified Listings</h4>
                    <p>Every property is carefully verified by our team to ensure quality and safety for our tenants.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item p-4">
                    <div class="icon"><i class="bi bi-search-heart"></i></div>
                    <h4>Advanced Search</h4>
                    <p>Find your perfect home with our powerful and easy-to-use search filters and tools.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item p-4">
                    <div class="icon"><i class="bi bi-headset"></i></div>
                    <h4>24/7 Support</h4>
                    <p>Our dedicated support team is always available to help you with any questions or issues.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container my-5 text-center">
    <h2 class="section-title">Meet Our Team</h2>
    <p class="lead mb-5">The passionate individuals behind HomeRent</p>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?q=80&w=1887&auto=format&fit=crop"
                    alt="Team Member">
                <h4 class="mt-3">Rahim Ahmed</h4>
                <p class="text-muted">Founder & CEO</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=1888&auto=format&fit=crop"
                    alt="Team Member">
                <h4 class="mt-3">Fatima Chowdhury</h4>
                <p class="text-muted">Head of Operations</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1887&auto=format&fit=crop"
                    alt="Team Member">
                <h4 class="mt-3">Kamal Hasan</h4>
                <p class="text-muted">Lead Developer</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>