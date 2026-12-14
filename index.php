<?php /* Online Application / Registration Form */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Online Application Form</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrapper">
  <header class="hero">
    <h1>Online Application Form</h1>
    <p>Fill in your details below. Fields marked <span class="req">*</span> are required.</p>
  </header>

  <form id="appForm" action="submit.php" method="POST" novalidate>
    <fieldset>
      <legend>Personal Details</legend>
      <div class="grid">
        <div class="field">
          <label for="fullname">Full Name <span class="req">*</span></label>
          <input type="text" id="fullname" name="fullname" placeholder="e.g. Ravi Kumar">
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="email">Email <span class="req">*</span></label>
          <input type="email" id="email" name="email" placeholder="you@example.com">
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="phone">Phone <span class="req">*</span></label>
          <input type="tel" id="phone" name="phone" maxlength="10" placeholder="10-digit mobile number">
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="dob">Date of Birth <span class="req">*</span></label>
          <input type="date" id="dob" name="dob">
          <small class="hint" id="ageHint"></small>
          <small class="error"></small>
        </div>
        <div class="field">
          <label>Gender <span class="req">*</span></label>
          <div class="inline">
            <label><input type="radio" name="gender" value="Male"> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
            <label><input type="radio" name="gender" value="Other"> Other</label>
          </div>
          <small class="error"></small>
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Address</legend>
      <div class="grid">
        <div class="field full">
          <label for="address">Street Address <span class="req">*</span></label>
          <textarea id="address" name="address" rows="2"></textarea>
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="city">City <span class="req">*</span></label>
          <input type="text" id="city" name="city">
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="state">State <span class="req">*</span></label>
          <select id="state" name="state">
            <option value="">-- Select --</option>
            <option>Andhra Pradesh</option><option>Karnataka</option><option>Kerala</option>
            <option>Maharashtra</option><option>Tamil Nadu</option><option>Telangana</option>
            <option>Delhi</option><option>Gujarat</option><option>Rajasthan</option>
            <option>Uttar Pradesh</option><option>West Bengal</option><option>Other</option>
          </select>
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="pincode">PIN Code <span class="req">*</span></label>
          <input type="text" id="pincode" name="pincode" maxlength="6">
          <small class="error"></small>
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Application Details</legend>
      <div class="grid">
        <div class="field">
          <label for="course">Applying For <span class="req">*</span></label>
          <select id="course" name="course">
            <option value="">-- Select --</option>
            <option>B.E. Computer Science</option>
            <option>B.E. Information Science</option>
            <option>B.E. Electronics &amp; Communication</option>
            <option>B.E. Mechanical</option>
            <option>MBA</option>
            <option>M.Tech</option>
          </select>
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="qualification">Last Qualification <span class="req">*</span></label>
          <select id="qualification" name="qualification">
            <option value="">-- Select --</option>
            <option>10th / SSLC</option><option>12th / PUC</option>
            <option>Diploma</option><option>Bachelor's Degree</option>
          </select>
          <small class="error"></small>
        </div>
        <div class="field">
          <label for="percentage">Percentage / CGPA-equivalent % <span class="req">*</span></label>
          <input type="number" id="percentage" name="percentage" min="0" max="100" step="0.01">
          <small class="error"></small>
        </div>
        <div class="field full">
          <label>Skills / Interests</label>
          <div class="inline">
            <label><input type="checkbox" name="skills[]" value="Programming"> Programming</label>
            <label><input type="checkbox" name="skills[]" value="Web Development"> Web Development</label>
            <label><input type="checkbox" name="skills[]" value="Networking"> Networking</label>
            <label><input type="checkbox" name="skills[]" value="Data Structures"> Data Structures</label>
            <label><input type="checkbox" name="skills[]" value="AI / ML"> AI / ML</label>
          </div>
        </div>
        <div class="field full">
          <label for="statement">Statement of Purpose <span class="req">*</span></label>
          <textarea id="statement" name="statement" rows="4" maxlength="500"></textarea>
          <small class="hint"><span id="charCount">0</span>/500 characters</small>
          <small class="error"></small>
        </div>
      </div>
    </fieldset>

    <div class="field declare">
      <label><input type="checkbox" id="declare" name="declare" value="yes">
      I declare that the information provided above is true to the best of my knowledge. <span class="req">*</span></label>
      <small class="error"></small>
    </div>

    <div class="actions">
      <button type="submit" class="btn primary">Submit Application</button>
      <button type="reset" class="btn">Reset</button>
    </div>
  </form>
  <footer>Programming Assignment 2 &mdash; HTML, CSS, JavaScript, jQuery &amp; PHP</footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
