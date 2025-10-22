<?php
$column_title = get_the_title();
$post_id = get_the_ID();
$post_terms = get_the_terms($post_id, 'case_category');
?>
<?php get_header(); ?>

<main class="case-single">

  <?php
  $leadValue = CFS()->get('lead'); //リード文がある場合（Custom Field Suiteのループで作成されている）
  if ($leadValue) :
  ?>
    <section class="mv">
      <div class="containers">
        <div class="mv__box">
          <figure><img src="<?php echo CFS()->get('main_image'); ?>" alt=""></figure>
          <div class="mv__wrap">
            <h1 class="mv__wrap--ttl"><?php the_title(); ?></h1>
            <div class="flex mv__box">
              <figure class="mv__box--img"><img src="<?php echo CFS()->get('logo'); ?>" alt=""></figure>
              <div class="flex mv__box--detail">
                <div class="flex">
                  <?php if ($post_terms) : ?>
                    <?php foreach ($post_terms as $post_term) : ?>
                      <div class="cat"><?php echo esc_html($post_term->name); ?></div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
                <dl class="flex">
                  <dt>業種</dt>
                  <dd><?php echo CFS()->get('industries'); ?></dd>
                  <dt>サービス提供内容</dt>
                  <dd><?php echo CFS()->get('service'); ?></dd>
                  <dt>導入規模</dt>
                  <dd><?php echo CFS()->get('introduction_scale'); ?></dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section>
    <div class="containers flex">
      <article class="Contents article single">
        <?php
        if ($leadValue) :
        ?>
          <!-- リード文 -->
          <div class="single__lead"><?php echo CFS()->get('lead'); ?></div>
          <!-- 目次 -->
          <div class="single__toc">
            <div class="single__toc--ttl">目次</div>
            <dl>
              <dd>
                <ul>
                  <?php
                  $paragraph_arr = CFS()->get('paragraph');
                  $i = 0;
                  ?>
                  <?php if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
                      $i++;
                      $i2 = 0;
                  ?>
                      <li><a href="#toc<?php echo $i ?>"><?php echo esc_html(strip_tags($paragraph['title'])) ?></a></li>
                  <?php endforeach;
                  endif; ?>
                </ul>
              </dd>
            </dl>
          </div>
          <?php // Custom Field Suite ループ
          $i = 0;
          if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
              $i++;
              $i2 = 0;
          ?>
              <h2 id="toc<?php echo $i; ?>" class="single__h2"><?php echo $paragraph['title'] ?></h2>
              <div class="single__txt">
                <?php echo $paragraph['comment'] ?>
              </div>
              <?php foreach ($paragraph['caption'] as $caption) :
                $i2++;
              ?>
                <h3 id="toc<?php echo $i; ?>-<?php echo $i2 ?>" class="single__h3"><?php echo $caption['caption_title'] ?></h3>
                <div class="single__txt">
                  <?php echo wp_kses_post($caption['caption_comment']) ?>
                </div>
              <?php endforeach ?>
          <?php endforeach;
          endif; ?>

        <?php else : ?>
          <div class="zn__subsingle">
            <h1 class="mv__wrap--ttl"><?php the_title(); ?></h1>
            <div class="pict--area"><?php the_post_thumbnail(); ?></div>
            <dl>
              <dt>企業情報</dt>
              <dd><?php echo CFS()->get('company'); ?></dd>
              <dt>業種</dt>
              <dd><?php echo CFS()->get('industries'); ?></dd>
              <dt>従業員数</dt>
              <dd><?php echo CFS()->get('employee'); ?></dd>
              <dt>端末台数</dt>
              <dd><?php echo CFS()->get('terminal_count'); ?></dd>
            </dl>
            <h2 class="single__h2">導入の背景</h2>
            <div class="single__txt">
              <p><?php echo CFS()->get('introduction_background'); ?></p>
            </div>
            <h2 class="single__h2">導入の決め手</h2>
            <div class="single__txt">
              <p><?php echo CFS()->get('introduction_factor'); ?></p>
            </div>
            <h2 class="single__h2">導入効果</h2>
            <div class="single__txt">
              <p><?php echo CFS()->get('introduction_effect'); ?></p>
            </div>
          </div>
        <?php endif; ?>
        <?php
        $catalog_cta = CFS()->get('catalog_cta');
        if (!empty($catalog_cta)) :
        ?>
          <div class="single__ttl">サービス資料</div>
          <div class="flex item">
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/catalog/img-hero.webp" alt="Wave PC Mate"></figure>
            <summary class="item__box">
              <div class="item__box--ttl">Wave PC Mate</div>
              <div class="item__box--txt">Wave PC Mateのサービス概要から特徴やメリットをご紹介！<br>解決できる課題から効果などがわかるサービス資料はこちらから</div>
              <a href="/catalog/" class="more bg-o dl"><span>資料ダウンロード</span></a>
            </summary>
          </div>
        <?php endif; ?>
        <?php
        $wp_cta_arr = CFS()->get('wp_cta');
        if (!empty($wp_cta_arr)) :
          foreach ($wp_cta_arr as $wp_cta) :
        ?>
            <div class="single__ttl">お役立ち資料</div>
            <div class="flex item">
              <figure class="item__img"><?php echo get_the_post_thumbnail($wp_cta, 'medium') ?></figure>
              <summary class="item__box">
                <div class="item__box--ttl"><?php echo get_post($wp_cta)->post_title; ?></div>
                <a href="<?php echo get_permalink($wp_cta); ?>" class="more bg-o dl"><span>資料ダウンロード</span></a>
              </summary>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </article>

      <?php get_sidebar('case'); ?>

    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="/">トップ</a></li>
        <li><a href="/case/">導入事例</a></li>
        <li><?php echo strip_tags($column_title); ?></li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>