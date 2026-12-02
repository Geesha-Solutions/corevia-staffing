<section class="contact-hero">
  <div class="container reveal">
    <div class="section-tag" style="background:rgba(255,255,255,.2);color:#fff;">Get In Touch</div>
    <h1>Contact <span style="background:var(--gradient2);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Us</span></h1>
    <p>We'd love to hear from you. Reach out and we'll respond within 24 hours.</p>
  </div>
</section>

<section class="contact-section">
  <div class="container">
    <div class="contact-wrapper">
      <div class="contact-info reveal-left">
        <h3>Let's Talk</h3>
        <p>Whether you're looking to hire top talent or find your next opportunity, our team is ready to help.</p>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-map-marker-alt"></i></div>
          <div><h4>Our Office</h4><p>123 Business Ave, Suite 400<br>New York, NY 10001</p></div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-phone"></i></div>
          <div><h4>Phone</h4><p>+1 (800) 123-4567</p></div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-envelope"></i></div>
          <div><h4>Email</h4><p>info@corevia.com</p></div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-clock"></i></div>
          <div><h4>Business Hours</h4><p>Mon–Fri: 8AM – 6PM EST<br>Sat: 9AM – 2PM EST</p></div>
        </div>
      </div>
      <div class="contact-form reveal-right">
        <h3>Send Us a Message</h3>
        <?php
        $success = $error = '';
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact'])){
          include '../process/contact.php';
        }
        if($success) echo "<div class='alert alert-success'><i class='fa fa-check-circle'></i> $success</div>";
        if($error) echo "<div class='alert alert-error'><i class='fa fa-exclamation-circle'></i> $error</div>";
        ?>
        <form method="POST" action="index.php?page=contact">
          <div class="form-row">
            <div class="form-group">
              <label>First Name *</label>
              <input type="text" name="first_name" placeholder="John" required>
            </div>
            <div class="form-group">
              <label>Last Name *</label>
              <input type="text" name="last_name" placeholder="Doe" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email Address *</label>
              <input type="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <input type="tel" name="phone" placeholder="+1 (555) 000-0000">
            </div>
          </div>
          <div class="form-group">
            <label>Subject *</label>
            <select name="subject" required>
              <option value="">Select a subject</option>
              <option>I'm looking to hire</option>
              <option>I'm looking for a job</option>
              <option>Healthcare Staffing Inquiry</option>
              <option>Partnership Opportunity</option>
              <option>General Inquiry</option>
            </select>
          </div>
          <div class="form-group">
            <label>Message *</label>
            <textarea name="message" placeholder="How can we help you?" required></textarea>
          </div>
          <button type="submit" name="contact" class="btn-submit"><i class="fa fa-paper-plane"></i> Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>
