<?php
global $right_wp_bnr;
global $right_catalog_bnr;
global $lp_bnr;
global $right_wp_ttl;
?>
<aside class="Sidebar">

  <a href="/contact/" class="bnr-contact"><img src="<?php echo assets_path() ?>img/common/bnr-contact.webp" alt="導入前のご質問・ご相談はお気軽にご相談お見積り" loading="lazy" decoding="async" width="300" height="107"></a>

  <a href="/catalog/" class="bnr-catalog"><img src="<?php echo assets_path() ?>img/common/bnr-catalog.webp" alt="Wave PC Mateの詳細がわかる！ サービス資料ダウンロード" loading="lazy" decoding="async" width="300" height="277"></a>

  <div class="search">
    <form method="get" action="<?php echo home_url('/'); ?>" class="search__form">
      <input name="s" class="search__input" type="search" placeholder="キーワードから探す">
      <input type="hidden" name="post_type" value="column">
      <button accesskey="f" class="search__btn" type="submit"><img src="<?php echo assets_path() ?>img/common/icon-search.svg" loading="lazy" decoding="async" width="19" height="19"></button>
    </form>
  </div>

  <?php
  $args = array(
    'taxonomy' => 'column_category',
  );
  $categories = get_categories($args);
  if (!empty($categories)) :
  ?>
    <div class="catSearch">
      <h3 class="ttl-tertiary">カテゴリで探す</h3>
      <ul class="catSearch__list">
        <?php foreach ((array)$categories as $category) : ?>
          <li><a href="<?php echo get_category_link($category->term_id); ?>" class="cat"><?php echo $category->name; ?></a></li>
        <?php endforeach; ?>

      </ul>
    </div>
  <?php endif; ?>

  <?php if (!empty($right_wp_bnr)) : ?>
    <?php foreach ($right_wp_bnr as $right_wp_bnr_val) :
    ?>
      <div class="sidenav-wrap">
        <div class="speech"><span><?php echo $right_wp_ttl; ?></span></div>
        <a href="<?php echo get_permalink($right_wp_bnr_val); ?>" class="sidenav__bnr">
          <div class="sidenav__bnr--had">【お役立ち資料】</div>
          <div class="sidenav__bnr--ttl"><?php echo get_the_title($right_wp_bnr_val); ?></div>
          <div class="sidenav__bnr--img">
            <img src="<?php echo get_the_post_thumbnail_url($right_wp_bnr_val, 'medium'); ?>" alt="<?php echo get_the_title($right_wp_bnr_val); ?>" loading="lazy" decoding="async" width="240" height="135">
          </div>
        </a>
        <?php
        if (!empty($lp_bnr)) :
          $paged = get_query_var('paged') ? get_query_var('paged') : 1;
          $args = array(
            'posts_per_page'   => -1,
            'post_type'    => 'lp_bnr',
            'post__in' => $lp_bnr,
            'post_status' => 'publish',
            'paged' => $paged,
            'order' => 'DESC',
          );
          $the_query = new WP_Query($args);
          if ($the_query->have_posts()) :
        ?>
            <?php
            while ($the_query->have_posts()) : $the_query->the_post();
            ?>
              <a href="<?php echo CFS()->get('bnr_url'); ?>"><img src="<?php echo CFS()->get('side_bnr_img'); ?>" alt="" class="sidenav__lpbnr"></a>
            <?php endwhile; ?>
          <?php endif; ?>
        <?php endif; ?>
        <!-- <a href="/solution/service/"><img src="<?php echo assets_path() ?>img/common/side-bnr-img.png" alt="" class="sidenav__lpbnr"></a> -->
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if (!empty($right_catalog_bnr)) : ?>
    <div class="sidenav-wrap">
      <div class="speech"><span><?php echo $right_wp_ttl; ?></span></div>
      <a href="<?php echo home_url(); ?>/catalog/" class="sidenav__bnr">
        <!-- <div class="sidenav__bnr--had">【お役立ち資料】</div> -->
        <div class="sidenav__bnr--ttl">サービス資料</div>
        <div class="sidenav__bnr--img">
          <img src="<?php echo assets_path() ?>img/column/img-catalog.webp" alt="<?php echo get_the_title($right_catalog_bnr); ?>" loading="lazy" decoding="async" width="240" height="135">
        </div>
      </a>
      <?php
      if (!empty($lp_bnr)) :
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'posts_per_page'   => -1,
          'post_type'    => 'lp_bnr',
          'post__in' => $lp_bnr,
          'post_status' => 'publish',
          'paged' => $paged,
          'order' => 'DESC',
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
      ?>
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
          ?>
            <a href="<?php echo CFS()->get('bnr_url'); ?>"><img src="<?php echo CFS()->get('side_bnr_img'); ?>" alt="" class="sidenav__lpbnr"></a>
          <?php endwhile; ?>
        <?php endif; ?>
      <?php endif; ?>
      <!-- <a href="/solution/service/"><img src="<?php echo assets_path() ?>img/common/side-bnr-img.png" alt="" class="sidenav__lpbnr"></a> -->
    </div>
  <?php endif; ?>




  <!-- <div class="blogList">
    <h3 class="ttl-tertiary">よく読まれている記事</h3>
    <a href="#" class="flex aiC inherit item">
      <div class="item__img"><img src="<?php echo assets_path() ?>img/common/img-blog01.webp" alt=""></div>
      <div class="item__ttl">記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。</div>
    </a>
    <a href="#" class="flex aiC inherit item">
      <div class="item__img"><img src="<?php echo assets_path() ?>img/common/img-blog02.webp" alt=""></div>
      <div class="item__ttl">記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。</div>
    </a>
    <a href="#" class="flex aiC inherit item">
      <div class="item__img"><img src="<?php echo assets_path() ?>img/common/img-blog03.webp" alt=""></div>
      <div class="item__ttl">記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。</div>
    </a>
    <a href="#" class="flex aiC inherit item">
      <div class="item__img"><img src="<?php echo assets_path() ?>img/common/img-blog04.webp" alt=""></div>
      <div class="item__ttl">記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。</div>
    </a>
    <a href="#" class="flex aiC inherit item">
      <div class="item__img"><img src="<?php echo assets_path() ?>img/common/img-blog05.webp" alt=""></div>
      <div class="item__ttl">記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入ります。</div>
    </a>
  </div> -->

</aside>