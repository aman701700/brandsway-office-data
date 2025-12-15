<form id="contact-form" class="quote-form" method="post" action="<?=ROOT?>form-process.php">
    <div class="sec-title mb-53">
        <div class="sub-title white-color form-input-field-subtitle">Let's Talk</div>
        <h2 class="title white-color mb-0 form-input-field-title">Request a Free Quote</h2>
    </div>
    <div class="row form-input-field-wrapper">
        <div class="col-md-6">
            <input type="text" name="name" placeholder="Name" required="">
        </div>
        <div class="col-md-6">
            <input type="email" name="email" placeholder="E-mail" required="">
        </div>
        <div class="col-md-6">
            <input type="text" name="phone" placeholder="Phone Number" required="">
        </div>
        <div class="col-md-6">
            <input type="text" name="subject" placeholder="Subject" required="">
        </div>
        <div class="col-md-12">
            <textarea name="message" placeholder="Your Message Here" required=""></textarea>
        </div>
        <div class="col-md-12">
            <button type="submit" class="btn-default cta-submit">Submit Now</button>
        </div>
    </div>
</form>