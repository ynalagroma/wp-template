<?php
get_header();
?>

<h1>Laravel Mix Boilerplate for WordPress</h1>
<ul class="sample">
  <li class="sample-item">
    <svg class="sample-image">
      <use xlink:href="#sprite-sample"></use>
    </svg>
  </li>
  <li class="sample-item">
    <img
      src="<?= resolve_uri('/assets/svg/sample.svg'); ?>"
      alt="Sample"
      class="sample-image"
    >
  </li>
  <li class="sample-item">
    <img
      src="<?= resolve_uri('/assets/images/sample.png'); ?>"
      alt="Sample"
      class="sample-image"
    >
  </li>
</ul>
<div class="header">
    <h2 class="head active">My Header</h2>
    <h2 class="head">Another Header</h2>
</div>
<?php
get_footer();
?>