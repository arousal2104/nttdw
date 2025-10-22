<?php
$week = array("日", "月", "火", "水", "木", "金", "土");
$date = new DateTime(CFS()->get('seminar_date'));
$semi_date = $date->format('Ymd');
$today_date = date("Ymd");
$seminar_close_flg = CFS()->get('seminar_close_flg');
$form_view = "done";
if ($seminar_close_flg == "1" or $semi_date <= $today_date) {
  $form_view = "none";
}
?>
<?php get_header(); ?>
<main class="seminar-single">
  <div class="containers flex">
    <article class="article">
      <h1 class="single__h1"><?php the_title(); ?></h1>
      <figure class="article__img"><?php the_post_thumbnail(); ?></figure>
      <h2 class="single__h2"><?php echo CFS()->get('copy'); ?></h2>
      <div class="single__lead"><?php echo CFS()->get('lead'); ?></div>
      <?php if ($form_view == "done") : ?>
        <div class="item">
          <a href="#seminarForm" class="more anchor-link">セミナーに申し込む</a>
        </div>
      <?php endif; ?>

      <?php
      $paragraph_arr = CFS()->get('paragraph');
      if (!empty($paragraph_arr)) :
      ?>
        <h3 class="single__sub-ttl">こんな方におすすめ</h3>
        <div class="seminar-single__list">
          <ul>
            <?php foreach ($paragraph_arr as $paragraph) : ?>
              <li><?php echo $paragraph['title']; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <h3 class="single__sub-ttl">本セミナーで学べること</h3>
      <div class="seminar-single__detail">

        <div class="seminar-single__text">
          <?php echo CFS()->get('learnable'); ?>
        </div>
        <div class="seminar-single__box">
          <?php
          $agenda_arr = CFS()->get('agenda');
          if (!empty($agenda_arr)) :
          ?>
            <h4>セミナープログラム</h4>
            <?php foreach ($agenda_arr as $agenda) : ?>
              <dl>
                <dt><?php echo esc_html(strip_tags($agenda['agenda_title'])) ?></dt>
                <?php if (!empty($agenda['caption'])) : ?>
                  <?php foreach ((array)$agenda['caption'] as $caption) :
                    if (!empty($caption['caption_title'])) :
                  ?>
                      <dd><?php echo esc_html(strip_tags($caption['caption_title'])) ?></dd>
                  <?php
                    endif;
                  endforeach; ?>
                <?php endif; ?>
              </dl>
            <?php endforeach; ?>

          <?php endif; ?>
          <?php
          $speaker_arr = CFS()->get('speaker');
          if (!empty($speaker_arr)) :
          ?>
            <?php foreach ($speaker_arr as $speaker) : ?>
              <div class="speaker-profile flex aiC ">
                <?php if (!empty($speaker['speaker_image'])) : ?>
                  <figure class="speaker-profile__img">
                    <img src="<?php echo esc_url($speaker['speaker_image']) ?>" alt="<?php echo esc_html($speaker['speaker_company']) ?>">
                  </figure>

                <?php endif; ?>
                <div class="speaker-profile__detail">
                  <?php if (!empty($speaker['speaker_company'])) : ?>
                    <span><?php echo esc_html($speaker['speaker_company']) ?></span>
                  <?php endif; ?>
                  <?php if (!empty($speaker['speaker_division'])) : ?>
                    <span><?php echo esc_html($speaker['speaker_division']) ?></span>
                  <?php endif; ?>
                  <?php if (!empty($speaker['speaker_division'])) : ?>
                    <em><?php echo esc_html($speaker['speaker_name']) ?></em>
                  <?php endif; ?>
                  <?php if (!empty($speaker['speaker_comment'])) : ?>
                    <?php echo $speaker['speaker_comment'] ?>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <h3 class="single__sub-ttl seminar-single__outline-ttl">セミナー概要</h3>
      <div class="seminar-single__outline">
        <dl class="flex fS">
          <dt>セミナー<br class="sp-only">タイトル</dt>
          <dd><?php the_title(); ?></dd>
        </dl>
        <dl class="flex fS">
          <dt>開催日時</dt>
          <dd><?php echo $date->format('Y年n月j日'); ?>（<?php echo $week[$date->format("w")]; ?>）　<br class="sp-only"><?php echo CFS()->get('seminar_time'); ?></dd>
        </dl>
        <dl class="flex fS">
          <dt>定員</dt>
          <dd><?php echo esc_html(CFS()->get('capacity')) ?></dd>
        </dl>
        <dl class="flex fS">
          <dt>開催場所・方法</dt>
          <dd><?php echo esc_html(CFS()->get('venue')) ?></dd>
        </dl>
        <dl class="flex fS">
          <dt>参加費</dt>
          <dd><?php echo esc_html(CFS()->get('entry_fee')) ?></dd>
        </dl>
      </div>

      <?php if ($form_view == "done") : ?>
        <div id="seminarForm">
          <div class="form__ttl">セミナー申込みフォーム</div>
          <input type="hidden" id="lf_form_uid" value="11830" />
          <input type="hidden" id="lf_form_formid" value="<?php echo CFS()->get('form_id'); ?>" />
          <div id="lf_form_div" class="form__table"></div>
          <script type="text/javascript" src="//lmsg.jp/js/ja/form.js"></script>
        </div>
      <?php endif; ?>
    </article>
  </div>
</main>





<section class="breadcrumb">
  <div class="containers">
    <ul class="flex fS">
      <li><a href="/">トップ</a></li>
      <?php if ($semi_date <= $today_date) : ?>
        <li><a href="/past-seminar/">過去に開催したセミナー・イベント</a></li>
      <?php else : ?>
        <li><a href="/seminar/">Wave PC Mate セミナー・イベント</a></li>
      <?php endif; ?>
      <li><?php echo strip_tags(get_the_title()); ?></li>
    </ul>
  </div>
</section>
</main>

<?php get_footer(); ?>