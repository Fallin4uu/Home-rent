<?php include 'includes/header.php'; ?>

<section class="bg-light py-5">
    <div class="container text-center">
        <h1 class="display-4">Frequently Asked Questions</h1>
        <p class="lead">Have questions? We have answers. Find what you're looking for below.</p>
    </div>
</section>

<div class="container my-5">
    <div class="row">
        <div class="col-md-10 mx-auto">

            <h2 class="mb-4">For Renters</h2>
            <div class="accordion" id="faqAccordionRenters">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingRenterOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseRenterOne" aria-expanded="true">
                            How do I search for a property?
                        </button>
                    </h2>
                    <div id="collapseRenterOne" class="accordion-collapse collapse show"
                        data-bs-parent="#faqAccordionRenters">
                        <div class="accordion-body">
                            Use the search bar on our homepage or visit the "Listings" page. You can filter by location,
                            price, number of bedrooms, and bathrooms to find the perfect home that matches your needs.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingRenterTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseRenterTwo">
                            Are the listings on HomeRent verified?
                        </button>
                    </h2>
                    <div id="collapseRenterTwo" class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordionRenters">
                        <div class="accordion-body">
                            Yes. We have a dedicated team that verifies each property listing to ensure it is authentic
                            and that the information provided is accurate. We prioritize your safety and security.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingRenterThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseRenterThree">
                            How do I contact a property owner?
                        </button>
                    </h2>
                    <div id="collapseRenterThree" class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordionRenters">
                        <div class="accordion-body">
                            On each property details page, there is a contact form that allows you to send a secure
                            message directly to the owner. You must be logged into your account to use this feature.
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="my-4 pt-4">For Property Owners</h2>
            <div class="accordion" id="faqAccordionOwners">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOwnerOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOwnerOne" aria-expanded="true">
                            How do I list my property on HomeRent?
                        </button>
                    </h2>
                    <div id="collapseOwnerOne" class="accordion-collapse collapse show"
                        data-bs-parent="#faqAccordionOwners">
                        <div class="accordion-body">
                            First, sign up for an "Owner" account. Once you are logged in to your Owner Dashboard, you
                            will see an "Add New Property" button. Click it and fill out the form with your property's
                            details and photos.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOwnerTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOwnerTwo">
                            What are the fees for listing a property?
                        </button>
                    </h2>
                    <div id="collapseOwnerTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordionOwners">
                        <div class="accordion-body">
                            Listing your property on HomeRent is completely free. We aim to provide a simple and
                            accessible platform for owners to connect with potential tenants without any upfront costs.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOwnerThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOwnerThree">
                            How do I manage my listings?
                        </button>
                    </h2>
                    <div id="collapseOwnerThree" class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordionOwners">
                        <div class="accordion-body">
                            Your Owner Dashboard contains a "My Properties" section. From there, you can view, edit, or
                            delete any of your listings at any time.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>