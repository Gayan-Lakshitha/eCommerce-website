<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Left-Aligned Accordion</title>
  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Force accordion button text to left */
    .accordion-button {
      justify-content: flex-start;
      text-align: left;
    }
  </style>
</head>
<body>

<div class="accordion">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button">
        Description
      </button>
    </h2>
    <div class="accordion-body">
      Wearing a Navaratna ring is believed to bring balance to planetary influences, helping the wearer achieve success, stability, and inner peace. Whether you wear it for its astrological significance or as a timeless fashion statement, this ring is a must-have for collectors and gemstone enthusiasts alike.
    </div>
  </div>
</div>

<!-- Bootstrap JS CDN (required for accordion toggle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
