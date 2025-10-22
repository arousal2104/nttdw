<?php
$week = array("日", "月", "火", "水", "木", "金", "土");
?>
<?php get_header(); ?>

<main class="seminar">
  <section class="hero-m core">
    <div class="containers">
      <h1 class="ttl-primary-s wave">
        <span>W</span><span>a</span><span>v</span><span>e</span>&nbsp;<span>P</span><span>C</span>&nbsp;<span>M</span><span>a</span><span>t</span><span>e</span><br class="sp-only">&nbsp;<span>セ</span><span>ミ</span><span>ナ</span><span>ー</span><span>・</span><span>イ</span><span>ベ</span><span>ン</span><span>ト</span>
      </h1>
      <h2 class="ttl-catch" data-aos="fade" data-aos-delay="600">PC運用管理に関する課題解決方法や有益な情報を提供するセミナーやイベントのご案内です。</h2>
    </div>
  </section>

  <div class="containers">
    <h2 class="ttl-secondary">過去に開催したセミナー・イベント</h2>
    <?php
    $today_date = date("Y-m-d");
    $seminar_date_compare = '<=';
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
    $args = array(
      'posts_per_page'   => 10,
      'post_type'    => 'seminar',
      'post_status' => 'publish',
      'paged' => $paged,
      'meta_query' => array(
        'relation' => 'AND',
        array(
          'key' => 'seminar_date',
          'value' => $today_date,
          'type' => "DATE",
          'compare' => $seminar_date_compare,
        ),
      ),
    );
    $my_query = new WP_Query($args);
    if ($my_query->have_posts()) :
    ?>
      <ul class="group scheduled-seminar">
        <?php while ($my_query->have_posts()) : $my_query->the_post();
          $date = new DateTime(CFS()->get('seminar_date'));
        ?>
          <li class="flex aiC">
            <a href="<?php the_permalink(); ?>" class="group__img" data-aos="fade-right">
              <?php the_post_thumbnail(); ?>
            </a>
            <summary class="group__box">
              <a href="<?php the_permalink(); ?>">
                <div class="group__box--ttl"><?php the_title(); ?></div>
                <div class="group__box--txt">
                  <?php echo CFS()->get('lead'); ?>
                </div>
              </a>
              <div class="flex fS">
                <div class="group__box--date">開催日<span class="sp-only">&emsp;</span>&nbsp;<?php echo $date->format('Y年n月j日'); ?>(<?php echo $week[$date->format("w")]; ?>)</div>
                <div class="group__box--time">開催時間&nbsp;<?php echo CFS()->get('seminar_time'); ?></div>
              </div>
              <div class="flex fS nowrap">
                <a href="<?php the_permalink(); ?>" class="more seminar--detail box-one">セミナー詳細</a>
              </div>
            </summary>
          <?php endwhile; ?>

      </ul>
    <?php endif; ?>
  </div>

  <?php
  $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
  the_posts_pagination(array(
    'mid_size' => 1,
    'prev_text' => '<span></span>',
    'next_text' => '<span></span>'
  ));
  wp_reset_postdata();
  ?>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="/">トップ</a></li>
        <li>過去に開催したセミナー・イベント</li>
      </ul>
    </div>
  </section>
</main>

<?php get_footer(); ?>