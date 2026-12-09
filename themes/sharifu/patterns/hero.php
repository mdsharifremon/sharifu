<?php
/**
 * Title: Hero
 * Slug: sharifu/hero
 * Categories: sharifu
 * Description: Homepage section from design/sharifu-home-v5.html.
 * Inserter: yes
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-hero","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull sh-hero"><!-- wp:columns {"verticalAlignment":"center","className":"sh-hero__grid"} -->
<div class="wp-block-columns are-vertically-aligned-center sh-hero__grid"><!-- wp:column {"verticalAlignment":"center","width":"54.5%","className":"sh-hero__text"} -->
<div class="wp-block-column is-vertically-aligned-center sh-hero__text" style="flex-basis:54.5%"><!-- wp:group {"className":"sh-hero__tag","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group sh-hero__tag"><!-- wp:image {"width":"44px","height":"44px","sizeSlug":"full","linkDestination":"none","className":"sh-hero__icon"} -->
<figure class="wp-block-image size-full is-resized sh-hero__icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/icons/diagnose.svg' ) ); ?>" alt="Website diagnosis icon" style="width:44px;height:44px"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Diagnose first, then fix</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"className":"sh-hero__title"} -->
<h1 class="wp-block-heading sh-hero__title">Your website may<br>be losing<br><strong>customers silently.</strong></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-lead"} -->
<p class="sh-lead">We fix and look after websites for <strong>online stores</strong> and <strong>service businesses</strong>. We check 5 things first, then tell you what actually needs work.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"sh-actions"} -->
<div class="wp-block-buttons sh-actions"><!-- wp:button {"className":"sh-btn-chat sh-dock-trigger"} -->
<div class="wp-block-button sh-btn-chat sh-dock-trigger"><a class="wp-block-button__link wp-element-button" href="#start">Get a free audit</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#work">See our work</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"sh-assure"} -->
<p class="sh-assure">Free for our first 10 clients. No passwords. If your site is healthy, we will tell you.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45.5%","className":"sh-hero__card"} -->
<div class="wp-block-column is-vertically-aligned-center sh-hero__card" style="flex-basis:45.5%"><!-- wp:sharifu/assessment-card {"caption":"Statuses are a sample. The score is a real client's desktop PageSpeed result."} -->
<!-- wp:sharifu/assessment-item {"name":"Reliability","textA":"Checkout, payments and order emails work every time.","textB":"Forms, bookings and lead emails arrive every time."} /-->

<!-- wp:sharifu/assessment-item {"name":"Conversion \u0026 trust","status":"warn","statusLabel":"Needs attention","textA":"Buyers can order on a phone without friction.","textB":"Visitors know what to do and trust you enough to ask."} /-->

<!-- wp:sharifu/assessment-item {"name":"Speed \u0026 SEO","status":"warn","statusLabel":"Needs attention","textA":"Product pages load fast and Google can read them.","textB":"Service pages load fast and Google can read them."} /-->

<!-- wp:sharifu/assessment-item {"name":"Compliance \u0026 risk","textA":"Card data, plugins, accessibility and privacy are checked.","textB":"Security, accessibility and privacy are checked."} /-->

<!-- wp:sharifu/assessment-item {"name":"AI \u0026 automation","status":"warn","statusLabel":"Needs attention","textA":"Orders, stock and accounts update without retyping.","textB":"Leads reach your CRM and follow-ups send themselves."} /-->
<!-- /wp:sharifu/assessment-card --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
