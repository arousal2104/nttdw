<?php get_header(); ?>

<main class="case">

  <section class="hero-m core">
    <div class="containers">
      <h1 class="ttl-primary-s wave"><span>導</span><span>入</span><span>事</span><span>例</span></h1>
      <div class="ttl-catch" data-aos="fade" data-aos-delay="600">2003年のサービス開始より多くのお客様に選ばれてきた「Wave PC Mate」の実績・事例をご紹介します。</div>
    </div>
  </section>

  <section class="grid">
    <div class="containers">
      <div class="note">※本ページは掲載許諾をいただきました企業様のみご紹介しております。<br>※2023年9月時点の内容です。</div>
      <div class="flex gather">

        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'posts_per_page' => 12,
          'post_type' => 'case',
          'paged' => $paged,
          'order' => 'DESC',
          'post_status' => 'publish',
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
        ?>

          <?php while ($the_query->have_posts()) : $the_query->the_post();
            $post_id = get_the_ID();
            $post_url = get_permalink($post_id);
            $post_terms = get_the_terms($post_id, 'case_category');
            $detail_page = CFS()->get('detail_page');
            $company = CFS()->get('company');
            $address = CFS()->get('address');
            $industries = CFS()->get('industries');
            $business = CFS()->get('business');
            $employee = CFS()->get('employee');
            $terminal_count = CFS()->get('terminal_count');
            $target_user = CFS()->get('target_user');
            $introduction_background = CFS()->get('introduction_background');
            $introduction_factor = CFS()->get('introduction_factor');
            $introduction_effect = CFS()->get('introduction_effect');
            $material_url = CFS()->get('material_url');
          ?>
<?php
/*
<a href="javascript:void(0);" class="flex card popup-modal<?php echo ($post_id == 160) ? ' non' : ''; ?>" data-mfp-src="#modal<?php echo $post_id; ?>">
*/
?>
            <a href="<?php echo $post_url; ?>" class="flex card<?php echo ($post_id == 160) ? ' non' : ''; ?>">
              <figure class="card__img">
                <?php the_post_thumbnail(); ?>
                <div class="card__company"><?php echo $company; ?></div>
              </figure>
              <div class="card__box">
                <div class="card__txt"><?php the_title(); ?></div>
                <dl class="flex fS card__toc">
                  <dt>業種</dt>
                  <dd><?php echo $industries; ?></dd>
                </dl>
                <dl class="flex fS card__toc">
                  <dt>端末台数</dt>
                  <dd><?php echo $terminal_count; ?></dd>
                </dl>
              </div>
            </a>
            <!-- popup-modal -->
            <div id="modal<?php echo $post_id; ?>" class="mfp-hide">
              <div class="popup">
                <h1 class="popup__had"><?php the_title(); ?></h1>
                <div class="popup__box">

                  <?php if (!empty($material_url)) : ?>
                    <a href="<?php echo $material_url; ?>" class="flex aiC cardLink">
                      <figure class="cardLink__img"><?php the_post_thumbnail(); ?></figure>
                      <summary class="cardLink__box">
                        <div class="cardLink__box--ttl">導入事例について詳しく知りたい方は<br>事例資料をご覧ください。</div>
                      </summary>
                    </a>
                  <?php endif; ?>
                  <?php if (!empty($introduction_background)) : ?>
                    <dl class="popup__box--wrap">
                      <dt class="popup__box--ttl">導入の背景</dt>
                      <dd class="popup__box--txt"><?php echo $introduction_background; ?></dd>
                    </dl>
                  <?php endif; ?>
                  <?php if (!empty($introduction_factor)) : ?>
                    <dl class="popup__box--wrap">
                      <dt class="popup__box--ttl">導入の決め手</dt>
                      <dd class="popup__box--txt"><?php echo $introduction_factor; ?></dd>
                    </dl>
                  <?php endif; ?>
                  <?php if (!empty($introduction_effect)) : ?>
                    <dl class="popup__box--wrap">
                      <dt class="popup__box--ttl">導入効果</dt>
                      <dd class="popup__box--txt"><?php echo $introduction_effect; ?></dd>
                    </dl>
                  <?php endif; ?>
                  <?php if (!empty($material_url)) : ?>
                    <a href="<?php echo $material_url; ?>" class="flex aiC cardLink">
                      <figure class="cardLink__img"><?php the_post_thumbnail(); ?></figure>
                      <summary class="cardLink__box">
                        <div class="cardLink__box--ttl">導入事例について詳しく知りたい方は<br>事例資料をご覧ください。</div>
                      </summary>
                    </a>
                  <?php endif; ?>
                  <dl class="flex aiC summary">
                    <dt class="summary__had"><small>企業情報</small><br><?php echo $company; ?></dt>
                    <dd class="flex summary__box">
                      <ul class="summary__box--toc">
                        <?php if (!empty($industries)) : ?>
                          <li><span>業種</span><?php echo $industries; ?></li>
                        <?php endif; ?>
                        <?php if (!empty($employee)) : ?>
                          <li><span>従業員数</span><?php echo $employee; ?></li>
                        <?php endif; ?>
                        <?php if (!empty($terminal_count)) : ?>
                          <li><span>端末台数</span><?php echo $terminal_count; ?></li>
                        <?php endif; ?>
                      </ul>
                    </dd>
                  </dl>

                </div>

                <p class="popup-modal-dismiss"><span onclick="$.magnificPopup.close(); return false;">閉じる</span></p>
              </div>
            </div>



            <!-- <?php if ($detail_page == "1") { ?>
              <div class="card">
              <?php } else { ?>
                <a href="<?php the_permalink(); ?>" class="card">
                <?php } ?>
                <figure class="card__img"><?php the_post_thumbnail(); ?></figure>
                <div class="card__txt"><?php the_title(); ?></div>
                <div class="card__company"><?php echo CFS()->get('company'); ?></div>
                <div class="flex fS card__cat">
                  <?php if ($post_terms) : ?>
                    <?php foreach ($post_terms as $post_term) : ?>
                      <div class="cat"><?php echo esc_html($post_term->name); ?></div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
                <?php if ($detail_page == "1") { ?>
              </div>
            <?php } else { ?>
              </a>
            <?php } ?> -->

          <?php endwhile; ?>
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

    </div>
  </section>

  <section class="material bg-B">
    <div class="containers">
      <div class="flex item">
        <figure class="item__img"><img src="<?php echo assets_path() ?>img/common/img01.webp" alt="情シス部門の工数逼迫で起こりうるリスクと解決策とは" loading="lazy" decoding="async" width="360" height="202"></figure>
        <summary class="item__box">
          <div class="item__box--txt">社内PCの管理でお悩みの企業様へ</div>
          <div class="item__box--ttl">情シス部門の工数逼迫で起こりうるリスクと解決策とは</div>
          <a href="/whitepaper/system_dept_risk_solution/" class="more bg-o dl"><span>資料ダウンロードはこちら</span></a>
        </summary>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/infoConts'); ?>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="/">トップ</a></li>
        <li>実績・事例</li>
      </ul>
    </div>
  </section>

</main>

<?php get_footer(); ?>