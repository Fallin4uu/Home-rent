<?php include 'includes/header.php'; ?>

<style>
    .contact-info i {
        font-size: 2rem;
        color: var(--primary-color);
    }
</style>

<section class="bg-light py-5">
    <div class="container text-center">
        <h1 class="display-4">Get In Touch</h1>
        <p class="lead">We'd love to hear from you. Whether you have a question about our services or need any
            assistance, our team is ready to answer all your questions.</p>
    </div>
</section>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
            <h3 class="fw-semibold mb-4">Contact Information</h3>
            <div class="contact-info d-flex align-items-center mb-3">
                <i class="bi bi-geo-alt-fill me-3"></i>
                <div>
                    <strong>Address:</strong><br>
                    House 123, Road 45, Gulshan 2<br>
                    Dhaka 1212, Bangladesh
                </div>
            </div>
            <div class="contact-info d-flex align-items-center mb-3">
                <i class="bi bi-envelope-fill me-3"></i>
                <div>
                    <strong>Email:</strong><br>
                    contact@homerent.com
                </div>
            </div>
            <div class="contact-info d-flex align-items-center mb-3">
                <i class="bi bi-telephone-fill me-3"></i>
                <div>
                    <strong>Phone:</strong><br>
                    +880 123 456 7890
                </div>
            </div>

            <div class="mt-4">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14602.68054091172!2d90.4069811885566!3d23.794639908126003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c70c15ea1de1%3A0x97856381e88fb327!2sGulshan%202%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1662700000000!5m2!1sen!2sbd"
                    width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="col-lg-8">
            <h3 class="fw-semibold mb-4">Send Us a Message</h3>
            <?php
            // Display success or error messages
            if (isset($_SESSION['contact_message'])) {
                $message_type = $_SESSION['contact_status'] === 'success' ? 'success' : 'danger';
                echo '<div class="alert alert-' . $message_type . '">' . $_SESSION['contact_message'] . '</div>';
                unset($_SESSION['contact_message']);
                unset($_SESSION['contact_status']);
            }
            ?>
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="send_contact_email.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>