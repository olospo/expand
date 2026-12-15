<?php 
/** 
 * Template Name: Product
 * Template Post Type: product
 */
get_header();

if ( have_posts() ) : while ( have_posts() ) : the_post(); 

$parent_id = wp_get_post_parent_id( get_the_ID() );

// If this is a top-level product, use the landing hero
if ( ! $parent_id ) {
  get_template_part('template-parts/hero-landing');
} else {
  get_template_part('template-parts/hero-product');
}

// Count total pathways first
$pathway_count = 0;
if ( have_rows('pathways') ) {
  while ( have_rows('pathways') ) { the_row(); $pathway_count++; }
  reset_rows();
}

$single_pathway = ($pathway_count === 1);

// Work out correct class (used for the cards grid)
if ($pathway_count === 1) {
  $column_class  = 'twelve columns';
  $items_per_row = 1;
} elseif ($pathway_count === 2 || $pathway_count === 4) {
  $column_class  = 'six columns';
  $items_per_row = 2;
} elseif ($pathway_count === 3 || $pathway_count === 5 || $pathway_count === 6) {
  $column_class  = 'one-third column';
  $items_per_row = 3;
} else {
  $column_class  = 'three columns';
  $items_per_row = 4;
}

?>

<!-- Modules / Pathway Navigation -->
<section class="offering modules <?php echo $single_pathway ? 'single' : ''; ?>">
  <div class="container">

    <?php if ( $single_pathway && have_rows('pathways') ) : ?>
      <?php
        // Grab the first (and only) pathway and use it as a static intro
        the_row();
        $single_title   = get_sub_field('pathway_title');
        $single_summary = get_sub_field('pathway_summary');
        reset_rows();
      ?>

      <div class="intro">
        <h2><?php echo $single_title; ?></h2>
        <?php if ( $single_summary ) : ?>
          <?php echo $single_summary; ?>
        <?php endif; ?>
      </div>

    <?php else : ?>

      <div class="intro">
        <h2>Explore our solutions</h2>
      </div>

      <?php if ( have_rows('pathways') ) : ?>
        <?php 
          $i = 0;
          while ( have_rows('pathways') ) : the_row();
          
            if ($i % $items_per_row === 0) {
              if ($i > 0) echo '</div>';
              echo '<div class="row">';
            }

            $title    = get_sub_field('pathway_title');
            $slug     = get_sub_field('pathway_slug');
            $summary  = get_sub_field('pathway_summary');
            
        ?>
          <article class="service-card <?php echo esc_attr($column_class); ?>"
            data-service="<?php echo esc_attr($slug); ?>"
          >
            <a href="#">
              <div class="content">
                <span class="type">Solution</span>
                <h4><?php echo $title; ?></h4>
                <p><?php echo $summary; ?></p>
                <span class="button">Select This Solution</span>
              </div>
            </a>
          </article>
        <?php 
          $i++; 
          endwhile; 
          echo '</div>'; 
        ?>
      <?php endif; ?>

    <?php endif; ?>

  </div>
</section>

<!-- Video -->
<?php $video = get_field('video_embed'); $videoDesc = get_field('video_description'); if ( $video ) : ?>
  <section class="offering video">
    <div class="container">
      <div class="ten columns offset-by-one">
      <video controls preload="metadata" playsinline style="width:100%; height:auto;">
        <source src="<?php echo esc_url($video['url']); ?>" type="<?php echo esc_attr($video['mime_type']); ?>">
      </video>
      <?php echo $videoDesc; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- Pathways -->
<?php if ( have_rows('pathways') ) : ?>
  <?php while ( have_rows('pathways') ) : the_row(); ?>
    <?php 
      $title = get_sub_field('pathway_title');
      $slug = get_sub_field('pathway_slug');
      
      // Headings (optional overrides)
      $problem_title = get_sub_field('problem_title') ?: 'The Challenge';
      $approach_title = get_sub_field('approach_title') ?: 'How we can help';
      $impact_title = get_sub_field('impact_title') ?: 'Client success stories';
      $case_studies_title = get_sub_field('case_studies_title') ?: 'Case Studies';
      
      // Problem
      $problem_bg = get_sub_field('problem_background_image');
      $problem_content = get_sub_field('problem_content');
      // Impact
      $impact_metrics = get_sub_field('impact_metrics');
      $case_studies = get_sub_field('case_studies');
      // Approach
      $approach_cards  = get_sub_field('approach_cards');
      // Only hide if there are multiple pathways
      $hidden_class = $single_pathway ? '' : 'hidden-section';
    ?>

    <?php if ( $problem_content ) : ?>
    <!-- Problem -->
    <section class="offering problem <?php echo esc_attr($hidden_class); ?>" data-service="<?php echo esc_attr($slug); ?>">
      <div class="container">
        <div class="product twelve columns" style="background: url('<?php echo esc_url($problem_bg); ?>') center center no-repeat; background-size:cover;">
          <div class="content six columns">
            <h3><?php echo esc_html( $problem_title ); ?></h3>
            <?php echo $problem_content; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>
    
    <?php if ( $approach_cards ) : $card_count = count( $approach_cards ); ?>
    <!-- Approach -->
    <section class="offering approach <?php echo esc_attr($hidden_class); ?>" data-service="<?php echo esc_attr($slug); ?>">
      <div class="container">
        <h2><?php echo esc_html( $approach_title ); ?></h2>
      
        <div class="grid approach-grid cards-<?php echo esc_attr( $card_count ); ?>">
          <?php foreach ( $approach_cards as $card ) : ?>
            <div class="card">
              <?php if ( ! empty( $card['approach_title'] ) ) : ?>
                <h3><?php echo esc_html( $card['approach_title'] ); ?></h3>
              <?php endif; ?>
      
              <?php if ( ! empty( $card['approach_content'] ) ) : ?>
                <div class="approach-content">
                  <?php echo wp_kses_post( $card['approach_content'] ); ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
    
    <?php if ( $impact_metrics || $case_studies ) : ?>
    <!-- Impact -->
    <section class="offering impact <?php echo esc_attr($hidden_class); ?>" data-service="<?php echo esc_attr($slug); ?>">
      <div class="container">
        
        <?php if ( $impact_metrics ) : $metric_count = count( $impact_metrics );?>
        <h2><?php echo esc_html( $impact_title ); ?></h2>
        <!-- Metrics -->
        <div class="metrics metrics-<?php echo esc_attr( $metric_count ); ?>">
          <?php foreach ( $impact_metrics as $metric ) : ?>
            <div class="metric green">
              <span class="unit">
                <?php echo esc_html( $metric['metric_unit'] ); ?>
              </span>
              <span class="description">
                <?php echo esc_html( $metric['metric_description'] ); ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ( $case_studies ) : ?>
          <!-- Case Studies -->
          <?php 
            // Count case studies
            $cs_count = count( $case_studies );
          
            // Work out grid class
            if ( $cs_count === 1 ) {
              $grid_class = 'grid-1';
            } elseif ( $cs_count === 2 ) {
              $grid_class = 'grid-2';
            } elseif ( $cs_count === 3 ) {
              $grid_class = 'grid-3';
            } else { 
              // 4 or more
              $grid_class = 'grid-2';
            }
          ?>
          <h2 class="case-studies"><?php echo esc_html( $case_studies_title ); ?></h2>
          <div class="grid <?php echo esc_attr($grid_class); ?>">
            <?php foreach ( $case_studies as $study ) : ?>
            <div class="card">
              <?php if ( ! empty( $study['case_study_title'] ) ) : ?>
                <h4><?php echo esc_html( $study['case_study_title'] ); ?></h4>
              <?php endif; ?>
              <?php if ( ! empty( $study['case_study_content'] ) ) : ?>
                <div class="case-study-content">
                  <?php echo wp_kses_post( $study['case_study_content'] ); ?>
                </div>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>  
      </div>
    </section>
    <?php endif; ?>
   
  <?php endwhile; ?>
<?php endif; ?>
<!-- End of Pathway loop -->

<?php
$insights = get_field('insights') ?: [];
$legacy_videos = get_field('exhibits') ?: [];
// Convert YouTube links into embed URLs.
$get_video_url = static function ($link) {
  if (is_array($link)) {
    $link = $link['url'] ?? '';
  }
  if (!is_string($link) || !$link) {
    return '';
  }
  $parts = wp_parse_url($link);
  $host  = strtolower($parts['host'] ?? '');
  $path  = $parts['path'] ?? '';
  $video_id = '';
  if ($host === 'youtu.be') {
    $video_id = trim($path, '/');
  } elseif (in_array($host, [
    'youtube.com',
    'www.youtube.com',
    'm.youtube.com',
    'youtube-nocookie.com',
    'www.youtube-nocookie.com'
  ], true)) {
    if (!empty($parts['query'])) {
      parse_str($parts['query'], $params);
      $video_id = $params['v'] ?? '';
    }
    if (preg_match('~^/(embed|shorts|live)/([^/]+)~', $path, $matches)) {
      $video_id = $matches[2];
    }
  }
  if (is_string($video_id) && preg_match('/^[a-zA-Z0-9_-]{11}$/', $video_id)) {
    return 'https://www.youtube-nocookie.com/embed/' . $video_id;
  }
  return '';
};
$items = [];
$video_urls = [];
// Prepare existing Insights.
foreach ($insights as $insight) {
  // Backwards compatibility for existing rows.
  $type = $insight['insight_type'] ?? 'manual';
  if (!in_array($type, ['manual', 'post', 'video'], true)) {
    $type = 'manual';
  }
  $insight['insight_type'] = $type;
  if ($type === 'video') {
    $video_url = $get_video_url($insight['youtube_video'] ?? '');
    if (!$video_url) {
      continue;
    }
    $insight['video_url'] = $video_url;
    $video_urls[] = $video_url;
  } elseif ($type === 'post') {
    $post_id = $insight['insight_post'] ?? 0;
    if ($post_id instanceof WP_Post) {
      $post_id = $post_id->ID;
    }
    $post_id = absint($post_id);
    if (!$post_id || get_post_status($post_id) !== 'publish') {
      continue;
    }
    $insight['insight_post'] = $post_id;
  }
  $items[] = $insight;
}
// Temporarily support videos from the old Exhibits repeater.
foreach ($legacy_videos as $video) {
  $video_url = $get_video_url($video['youtube_video'] ?? '');
  // Skip invalid videos and videos already added to Insights.
  if (!$video_url || in_array($video_url, $video_urls, true)) {
    continue;
  }
  $items[] = [
    'insight_type'        => 'video',
    'insight_title'       => $video['exhibits_title'] ?? '',
    'insight_description' => $video['exhibits_description'] ?? '',
    'video_url'           => $video_url
  ];
  $video_urls[] = $video_url;
}
if (!empty($items)) :
?>
<!-- Insights -->
<section class="offering insights hidden-section always-show">
  <div class="container">
    <h2>Insights</h2>
    <?php foreach (array_chunk($items, 2) as $insight_row) : ?>
      <div class="row">
        <?php foreach ($insight_row as $insight) :
          $type        = $insight['insight_type'];
          $title       = $insight['insight_title'] ?? '';
          $description = $insight['insight_description'] ?? '';
        ?>
          <?php if ($type === 'manual') : ?>
            <!-- Manual Insight -->
            <?php
              $image    = $insight['insight_image'] ?? '';
              $btn_text = $insight['button_text'] ?? '';
              $btn_type = $insight['button_type'] ?? '';
              $btn_url  = '';
              if ($btn_type === 'link') {
                $btn_url = $insight['button_link'] ?? '';
              }
              if ($btn_type === 'file') {
                $file = $insight['button_file'] ?? '';
                if (is_array($file)) {
                  $btn_url = $file['url'] ?? '';
                } elseif (is_numeric($file)) {
                  $btn_url = wp_get_attachment_url($file);
                } else {
                  $btn_url = $file;
                }
              }
            ?>
            <article class="card insight-manual six columns">
              <?php if ($image) : ?>
                <div class="insight-image">
                  <?php echo wp_get_attachment_image($image, 'large'); ?>
                </div>
              <?php endif; ?>
              <?php if ($title) : ?>
                <h3><?php echo esc_html($title); ?></h3>
              <?php endif; ?>
              <?php if ($description) : ?>
                <?php echo wp_kses_post($description); ?>
              <?php endif; ?>
              <?php if ($btn_url && $btn_text) : ?>
                <a class="button"
                   href="<?php echo esc_url($btn_url); ?>"
                   target="_blank"
                   rel="noopener"
                   <?php echo ($btn_type === 'file') ? 'download' : ''; ?>>
                  <?php echo esc_html($btn_text); ?>
                </a>
              <?php endif; ?>
            </article>
          <?php elseif ($type === 'post') : ?>
            <!-- WordPress Post -->
            <?php
              $post_id    = $insight['insight_post'];
              $post_url   = get_permalink($post_id);
              $post_title = get_the_title($post_id);
            ?>
            <article class="card insight-post six columns">
              <?php if (has_post_thumbnail($post_id)) : ?>
                <div class="insight-image">
                  <a href="<?php echo esc_url($post_url); ?>">
                    <?php echo get_the_post_thumbnail($post_id, 'large'); ?>
                  </a>
                </div>
              <?php endif; ?>
              <h3><?php echo esc_html($post_title); ?></h3>
              <?php if ($description) : ?>
                <?php echo wp_kses_post($description); ?>
              <?php endif; ?>
              <a class="button"
                 href="<?php echo esc_url($post_url); ?>">
                Read more
              </a>
            </article>
          <?php elseif ($type === 'video') : ?>
            <!-- YouTube Video -->
            <article class="card video-card six columns">
              <div class="video-wrapper">
                <iframe
                  src="<?php echo esc_url($insight['video_url']); ?>"
                  title="<?php echo esc_attr($title ?: 'Video'); ?>"
                  width="560"
                  height="315"
                  loading="lazy"
                  referrerpolicy="strict-origin-when-cross-origin"
                  allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                  allowfullscreen>
                </iframe>
              </div>
              <?php if ($title || $description) : ?>
                <div class="video-content">
                  <?php if ($title) : ?>
                    <h3><?php echo esc_html($title); ?></h3>
                  <?php endif; ?>
                  <?php if ($description) : ?>
                    <?php echo wp_kses_post($description); ?>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </article>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( have_rows('testimonials') ) : ?>
<!-- Testimonials -->
<section class="offering testimonials hidden-section always-show">
  <div class="container">
    <div class="product twelve columns" style="background: url('<?php echo get_site_url(); ?>/wp-content/uploads/2023/10/Expand_WEB_Cover_Sparks-green_RGB.jpg') center center no-repeat; background-size:cover;">
      <?php while ( have_rows('testimonials') ) : the_row(); ?>
        <?php 
          $quote   = get_sub_field('quote');
          $person  = get_sub_field('person');
          $company = get_sub_field('company');
        ?>
        <div class="content six columns">
          <p><?php echo esc_html($quote); ?></p>
          <h4><span><?php echo esc_html($person); ?></span> <?php echo esc_html($company); ?></h4>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Contact -->
<section class="offering contact hidden-section always-show">
  <div class="container">
    <h2>Contact Us</h2>
    <div class="grid grid-2">
      <?php if (have_rows('contacts')): ?>
        <article class="card">
        <?php while (have_rows('contacts')): the_row(); ?>
          <?php
            $type = get_sub_field('contact_type');
            if ($type === 'profile') {
              $profile = get_sub_field('contact_profile');
              if ($profile) {
                $name     = get_the_title($profile->ID);
                $title    = get_field('job_title', $profile->ID);
                $email    = get_field('email', $profile->ID);
                $photo_id = get_post_thumbnail_id($profile->ID);
                $photo_url = $photo_id ? wp_get_attachment_image_url($photo_id, 'full') : '';
              }
            } else {
              $name  = get_sub_field('contact_custom_name');
              $title = get_sub_field('contact_custom_title');
              $email = get_sub_field('contact_custom_email');
              $photo = get_sub_field('contact_custom_photo');
              $photo_url = $photo ? $photo['url'] : '';
            }
          ?>
          <div class="person">
            <?php if ($photo_url): ?>
              <img src="<?php echo esc_url($photo_url); ?>" class="photo">
            <?php endif; ?>
            <p>
              <strong><?php echo esc_html($name); ?></strong><br/>
              <?php echo esc_html($title); ?><br/>
              <a href="mailto:<?php echo esc_attr($email); ?>">
                <?php echo esc_html($email); ?>
              </a>
            </p>
          </div>
        <?php endwhile; ?>
        </article>
      <?php endif; ?>

      <article class="card">
        <?php
        $recipient = get_field('contact_email');
        
        echo do_shortcode('[frm-set-get contact_email="'. esc_attr($recipient) .'"]');
        echo do_shortcode('[formidable id="32"]');
        ?>
      </article>
    </div>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const serviceCards = document.querySelectorAll(".service-card");
  const allHiddenSections = document.querySelectorAll(".hidden-section");
  const alwaysShow = document.querySelectorAll(".always-show");
  let lastService = null;
  let isInitialSelection = true; // prevents scroll on page load

  // If there's 0 or 1 pathway card, don't do the hide/show navigation behaviour.
  // Just ensure any .hidden-section (global ones) are shown.
  if (serviceCards.length <= 1) {
    allHiddenSections.forEach(section => {
      section.style.display = "block";
    });
    alwaysShow.forEach(section => {
      section.style.display = "block";
    });
    return;
  }

  // Update button labels based on selection state
  function updateButtonLabels() {
    serviceCards.forEach(card => {
      const btn = card.querySelector(".button");
      if (!btn) return;
      if (card.classList.contains("active")) {
        btn.textContent = "Selected Solution";
      } else {
        btn.textContent = "View Solution";
      }
    });
  }

  // Smooth scroll (only for user clicks)
  function smoothScrollTo(element, extraOffset = 0, duration = 700) {
    const header = document.querySelector('.site-header');
    const headerHeight = header ? header.offsetHeight + extraOffset : extraOffset;

    const targetY = element.getBoundingClientRect().top + window.pageYOffset - headerHeight;
    const startY = window.pageYOffset;
    const distance = targetY - startY;
    let startTime = null;

    function animation(currentTime) {
      if (!startTime) startTime = currentTime;
      const timeElapsed = currentTime - startTime;
      const progress = Math.min(timeElapsed / duration, 1);
      const ease = progress < 0.5
        ? 4 * progress * progress * progress
        : 1 - Math.pow(-2 * progress + 2, 3) / 2;
      window.scrollTo(0, startY + distance * ease);
      if (timeElapsed < duration) requestAnimationFrame(animation);
    }

    requestAnimationFrame(animation);
  }

  // Click handler
  serviceCards.forEach(card => {
    card.addEventListener("click", e => {
      e.preventDefault();
      const service = card.dataset.service;

      if (service === lastService) return;

      // Remove old active states
      serviceCards.forEach(c => c.classList.remove("active"));
      card.classList.add("active");

      updateButtonLabels();

      // Hide everything
      allHiddenSections.forEach(section => {
        section.style.display = "none";
      });

      // Show selected sections
      const targets = document.querySelectorAll(`.hidden-section[data-service="${service}"]`);
      let firstShown = null;

      targets.forEach(target => {
        target.style.display = "block";
        if (!firstShown) firstShown = target;
      });

      // Always show global sections
      alwaysShow.forEach(section => {
        section.style.display = "block";
      });

      // Scroll only on user click
      if (firstShown && !isInitialSelection) {
        smoothScrollTo(firstShown, 40, 700);
      }

      lastService = service;
    });
  });

  // Auto-select correct pathway
  if (serviceCards.length) {
    let selectedCard = null;
    const hash = window.location.hash.replace('#', '');
  
    if (hash) {
      selectedCard = document.querySelector(
        `.service-card[data-solution-slug="${hash}"]`
      );
    }
  
    if (selectedCard) {
      selectedCard.click();
    } else {
      serviceCards[0].click(); // fallback
    }
  
    updateButtonLabels();
    isInitialSelection = false;
  }
});
</script>

<?php get_template_part( 'inc/flexible/product_filter'); // Application/Animated Icons Section ?>

<?php endwhile; // end of the loop. ?>
<?php endif; ?>

<?php get_footer(); ?>
