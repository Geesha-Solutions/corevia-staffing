<section class="jobs-hero">
  <div class="container reveal">
    <div class="section-tag" style="background:rgba(255,255,255,.2);color:#fff;">Careers</div>
    <h1>Find Your <span style="background:var(--gradient2);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Next Role</span></h1>
    <p>Submit your application and our recruiters will match you with the perfect opportunity</p>
  </div>
</section>

<section class="apply-section">
  <div class="container">
    <div class="apply-wrapper">

      <!-- LEFT SIDEBAR -->
      <div class="apply-sidebar reveal-left">
        <div class="sidebar-card">
          <div class="sidebar-icon"><i class="fa fa-users"></i></div>
          <h3>Why Apply Through CoreVia?</h3>
          <p>Our recruiters work tirelessly to find you the best opportunities that match your skills and goals.</p>
        </div>
        <div class="sidebar-perks">
          <div class="perk-item">
            <div class="perk-icon"><i class="fa fa-bolt"></i></div>
            <div><h4>Fast Response</h4><p>Hear back within 24 hours of applying.</p></div>
          </div>
          <div class="perk-item">
            <div class="perk-icon"><i class="fa fa-user-shield"></i></div>
            <div><h4>Confidential</h4><p>Your info is never shared without consent.</p></div>
          </div>
          <div class="perk-item">
            <div class="perk-icon"><i class="fa fa-dollar-sign"></i></div>
            <div><h4>Free for Candidates</h4><p>Completely free for all job seekers.</p></div>
          </div>
          <div class="perk-item">
            <div class="perk-icon"><i class="fa fa-map-marker-alt"></i></div>
            <div><h4>Nationwide Openings</h4><p>Opportunities across all 50 states.</p></div>
          </div>
        </div>
      </div>

      <!-- APPLICATION FORM -->
      <div class="apply-form-wrap reveal-right">
        <div class="apply-form-header">
          <div class="apply-form-icon"><i class="fa fa-file-alt"></i></div>
          <div>
            <h2>Apply Now</h2>
            <p>Fill in the details below and we'll be in touch shortly.</p>
          </div>
        </div>

        <?php
        $success = $error = '';
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])){
          include '../process/contact.php';
        }
        if($success) echo "<div class='alert alert-success'><i class='fa fa-check-circle'></i> $success</div>";
        if($error)   echo "<div class='alert alert-error'><i class='fa fa-exclamation-circle'></i> $error</div>";
        ?>

        <form method="POST" action="index.php?page=jobs" enctype="multipart/form-data" class="apply-form" id="applyForm">

          <!-- Full Name -->
          <div class="field-group">
            <label for="full_name"><i class="fa fa-user"></i> Full Name <span class="req">*</span></label>
            <input type="text" id="full_name" name="full_name" placeholder="e.g. John Smith" required>
          </div>

          <!-- Email + Phone -->
          <div class="field-row">
            <div class="field-group">
              <label for="email"><i class="fa fa-envelope"></i> Email Address <span class="req">*</span></label>
              <input type="email" id="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="field-group">
              <label for="phone"><i class="fa fa-phone"></i> Phone Number <span class="req">*</span></label>
              <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-0000" required>
            </div>
          </div>

          <!-- Position Applied For -->
          <div class="field-group">
            <label for="position"><i class="fa fa-briefcase"></i> Position Applied For <span class="req">*</span></label>
            <select id="position" name="position" required>
              <option value="">— Select a Position —</option>
              <optgroup label="Information Technology">
                <option>Senior Software Developer</option>
                <option>Full Stack Engineer</option>
                <option>Data Scientist</option>
                <option>Cloud Architect</option>
                <option>DevOps Engineer</option>
                <option>Cybersecurity Analyst</option>
              </optgroup>
              <optgroup label="Healthcare">
                <option>Registered Nurse (RN)</option>
                <option>ICU Nurse</option>
                <option>Medical Assistant</option>
                <option>Physical Therapist</option>
                <option>Healthcare Administrator</option>
              </optgroup>
              <optgroup label="Finance">
                <option>Financial Analyst</option>
                <option>Accountant</option>
                <option>Investment Banker</option>
              </optgroup>
              <optgroup label="Other">
                <option>Executive / C-Suite</option>
                <option>Sales Manager</option>
                <option>Marketing Specialist</option>
                <option>Other / Not Listed</option>
              </optgroup>
            </select>
          </div>

          <!-- Resume Upload -->
          <div class="field-group">
            <label><i class="fa fa-paperclip"></i> Upload Resume <span class="req">*</span></label>
            <div class="file-drop" id="fileDrop">
              <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
              <div class="file-drop-ui">
                <div class="file-drop-icon"><i class="fa fa-cloud-upload-alt"></i></div>
                <p class="file-drop-text">Drag & drop your resume here or <span>browse files</span></p>
                <p class="file-drop-hint">Accepted formats: PDF, DOC, DOCX &nbsp;·&nbsp; Max 5MB</p>
              </div>
              <div class="file-chosen" id="fileChosen" style="display:none;">
                <i class="fa fa-file-pdf"></i>
                <span id="fileName"></span>
                <button type="button" class="file-remove" id="fileRemove"><i class="fa fa-times"></i></button>
              </div>
            </div>
          </div>

          <!-- Cover Letter -->
          <div class="field-group">
            <label for="cover_letter"><i class="fa fa-pen-nib"></i> Cover Letter <span class="req">*</span></label>
            <textarea id="cover_letter" name="cover_letter" rows="6" placeholder="Tell us about yourself, your key skills, and why you're the right fit for this role..." required></textarea>
            <div class="char-count"><span id="charCount">0</span> / 1000 characters</div>
          </div>

          <button type="submit" name="apply" class="btn-apply">
            <span><i class="fa fa-paper-plane"></i> Submit Application</span>
          </button>

        </form>
      </div>

    </div>
  </div>
</section>
