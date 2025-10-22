<?php get_header(); ?>

<?php get_template_part('template-parts/popupBnr'); ?>

<script type="application/ld+json">
  {
    "@context": "http://schema.org",
    "@type": "WebSite",
    "name": "Wave PC Mate ｜株式会社NTTデータ ウェーブ",
    "alternateName": ["Wave PC Mate 【株式会社NTTデータ ウェーブ】", "Wave PC Mate"],
    "url": "<?php echo esc_url(home_url('/')); ?>"
  }
</script>
<main class="top">

  <section class="hero core">
    <div class="containers">
      <div class="hero__box">
        <h1 class="ttl-primary fadein"><img src="<?php echo assets_path() ?>img/top/img-ttl-primary.webp" alt="Wave PC Mate 手間なく、快適に、安全に！ PC運用管理はプロにお任せ。" loading="lazy" decoding="async" width="550" height="102"></h1>
        <div class="hero__box--txt" data-aos="fade" data-aos-delay="600">Wave PC Mateは、PCの選定/調達から導入、運用、<br class="pc-only">撤去までのPC運用管理をワンストップでご提供します。</div>
        <div class="calling"><span>3分で分かる資料をプレゼント</span></div>
        <a href="/catalog/" class="more bg-o dl">
          <p class="tiny">Wave PC Mate の特長が分かる！</p><br><span>サービス資料をもらう（無料）</span>
        </a>
        <div class="more__note">お申し込み後、リアルタイムでお送りいたします！</div>
      </div>
    </div>
  </section>

  <section class="bnrArea">
    <div class="containers">
      <a href="/migration/" class="bnrArea__box"><img src="<?php echo assets_path() ?>img/top/img-bnr01.webp" alt="Windows11・Microsoft365への移行をご検討中を企業様へ パッチ適応・OSアップデートまでトータルサポートします。" loading="lazy" decoding="async" width="1080" height="137"></a>
    </div>
  </section>

  <section class="sol bg-B">
    <div class="containers">
      <h2 class="ttl-secondary">Wave PC Mateが<br>PCの導入・管理に関わるお悩みを<br class="sp-only">すべて解決します。</h2>
      <ul class="flex">
        <li class="card fadein">
          <div class="before">
            <div class="before__ttl">お悩み</div>
            <div class="before__txt">PCの運用負荷や<br class="pc-only">ランニングコストを低減したい</div>
            <div class="before__img"><img src="<?php echo assets_path() ?>img/top/icon-sol01.svg" alt="PCの運用負荷やランニングコストを低減したい" loading="lazy" decoding="async" width="78" height="60"></div>
          </div>
          <a href="/cost/" class="after">
            <div class="after__ttl">解決！</div>
            <div class="after__txt"><span class="marker">年間約70％</span>の<br class="pc-only">削減事例も！</div>
            <div class="after__img"><img src="<?php echo assets_path() ?>img/top/icon-sol01-after.svg" alt="年間約70％の削減事例も！" loading="lazy" decoding="async" width="65" height="60"></div>
            <ul class="after__list">
              <li>PC運用管理、エンドユーザーリポートなどPCに関わる一連の業務を一括リポートすることで、運用負荷、ランニングコストを低減。</li>
            </ul>
            <div class="more">詳しく見る</div>
          </a>
        </li>
        <li class="card fadein">
          <div class="before">
            <div class="before__ttl">お悩み</div>
            <div class="before__txt">PCリプレイスを予定しているがセットアップが間に合わない…</div>
            <div class="before__img"><img src="<?php echo assets_path() ?>img/top/icon-sol02.svg" alt="PCリプレイスを予定しているがセットアップが間に合わない…" loading="lazy" decoding="async" width="85" height="60"></div>
          </div>
          <a href="/replace/" class="after">
            <div class="after__ttl">解決！</div>
            <div class="after__txt">独自ツールで初期導入<span class="marker">作業を自動化</span>！</div>
            <div class="after__img"><img src="<?php echo assets_path() ?>img/top/icon-sol02-after.svg" alt="独自ツールで初期導入作業を自動化！" loading="lazy" decoding="async" width="82" height="60"></div>
            <ul class="after__list">
              <li>マスタシステムと自動セットアップツール短期間での機器導入・利用環境のセットアップが可能に。併せて利用終了後のPC回収業者の手配もサービス内で実施。</li>
            </ul>
            <div class="more">詳しく見る</div>
          </a>
        </li>
        <li class="card fadein">
          <div class="before">
            <div class="before__ttl">お悩み</div>
            <div class="before__txt">セキュリティ対策が徹底されておらずウィルスや情報漏洩対策に不安がある…</div>
            <div class="before__img"><img src="<?php echo assets_path() ?>img/top/icon-sol03.svg" alt="セキュリティ対策が徹底されておらずウィルスや情報漏洩対策に不安がある…" loading="lazy" decoding="async" width="55" height="60"></div>
          </div>
          <a href="/security/" class="after">
            <div class="after__ttl">解決！</div>
            <div class="after__txt"><span class="marker">セキュリティ対策</span>の<br class="pc-only">運用もサポート</div>
            <div class="after__img"><img src="<?php echo assets_path() ?>img/top/icon-sol03-after.svg" alt="セキュリティ対策の運用もサポート" loading="lazy" decoding="async" width="58" height="60"></div>
            <ul class="after__list">
              <li>ウイルス対策の定義ファイルやパック等の更新・配布環境の提供に加え、継続的な運用支援で確実なセキュリティ維持を実現。</li>
            </ul>
            <div class="more">詳しく見る</div>
          </a>
        </li>
        <li class="card fadein">
          <div class="before">
            <div class="before__ttl">お悩み</div>
            <div class="before__txt">管理する台数や拠点が増えて、ヘルプデスク業務に忙殺されている…</div>
            <div class="before__img"><img src="<?php echo assets_path() ?>img/top/icon-sol04.svg" alt="管理する台数や拠点が増えて、ヘルプデスク業務に忙殺されている…" loading="lazy" decoding="async" width="69" height="60"></div>
          </div>
          <a href="/helpdesk/" class="after">
            <div class="after__ttl">解決！</div>
            <div class="after__txt">PCに関するトラブルやサポートは<span class="marker">すべてお任せ</span>！</div>
            <div class="after__img"><img src="<?php echo assets_path() ?>img/top/icon-sol04-after.svg" alt="PCに関するトラブルやサポートはすべてお任せ！" loading="lazy" decoding="async" width="75" height="60"></div>
            <ul class="after__list">
              <li>一次受けスタッフの回答率90%以上と、高品質なリボトに加え、お客様専任のサービスマネージャを配置することでトータルマネージマントを実現。</li>
            </ul>
            <div class="more">詳しく見る</div>
          </a>
        </li>
      </ul>
    </div>
  </section>

  <section class="infoCatch">
    <div class="containers">
      <div class="infoCatch__sub fadein"><span>Wave PC Mateに関するお問合せやご相談は、<br class="sp-only">お気軽にご連絡ください。</span></div>
      <h2 class="ttl-secondary cW">サービスにWave PC Mateのサービス内容に<br class="pc-only">ついて詳しく知りたい方は<br class="sp-only">こちら</h2>
      <div class="flex jcC gap30">
        <a href="/catalog/" class="more bg-o dl"><span>サービス資料ダウンロード</span></a>
        <a href="/contact/" class="more bg-o mail"><span>お問合せ</span></a>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/topserviceConts'); ?>

  <?php get_template_part('template-parts/maker'); ?>

  <section class="caseConts">
    <div class="containers">
      <h2 class="ttl-secondary">サービス運用実績20年以上！<br>多くの企業様にご評価いただいています。</h2>

      <?php get_template_part('template-parts/case'); ?>

      <a href="/case/" class="more">導入事例を見る</a>
    </div>
  </section>

  <section class="reasonConts bg-B">
    <div class="containers">
      <h2 class="ttl-secondary">Wave PC Mateが選ばれる理由</h2>
      <ul class="flex">
        <li class="card fadein">
          <figure class="card__img"><img src="<?php echo assets_path() ?>img/top/img-reason01.webp" alt="ご利用者様でもリカバリ実施可能" loading="lazy" decoding="async" width="346" height="258"></figure>
          <summary class="card__box">
            <div class="card__box--ttl"><span class="marker cB">ご利用者様でもリカバリ実施可能</span></div>
            <div class="card__box--txt">PC故障時のリカバリ作業は、独自のセットアップツールによりクリック操作レベルで簡単に実行可能です。</div>
          </summary>
        </li>
        <li class="card fadein">
          <figure class="card__img"><img src="<?php echo assets_path() ?>img/top/img-reason02.webp" alt="お客様と一丸となり課題解決" loading="lazy" decoding="async" width="346" height="258"></figure>
          <summary class="card__box">
            <div class="card__box--ttl"><span class="marker cB">お客様と一丸となり課題解決</span></div>
            <div class="card__box--txt">専任のサービスマネージャーが運用中に発生する課題問題をお客様と一緒に悩み・解決に導きます。</div>
          </summary>
        </li>
        <li class="card fadein">
          <figure class="card__img"><img src="<?php echo assets_path() ?>img/top/img-reason03.webp" alt="マルチベンダー対応" loading="lazy" decoding="async" width="346" height="258"></figure>
          <summary class="card__box">
            <div class="card__box--ttl"><span class="marker cB">マルチベンダー対応</span></div>
            <div class="card__box--txt">各メーカーからお客様のご要件に合わせた最適なPCを選定。ヘルプデスク対応もマルチベンダーで対応をします。</div>
          </summary>
        </li>
      </ul>

      <a href="/strength/" class="more">当社の強み</a>
    </div>
  </section>

  <?php get_template_part('template-parts/supportConts'); ?>

  <section class="management">
    <div class="containers">
      <h2 class="ttl-secondary cW">ITILベースの運用管理を実施し<br>継続するライフサイクルマネジメントを実現します。</h2>
      <div class="flex aiC item">
        <figure class="item__img" data-aos="fade" data-aos-delay="400"><img src="<?php echo assets_path() ?>img/top/img-management.webp" alt="ライフサイクルマネジメント" loading="lazy" decoding="async" width="440" height="258"></figure>
        <summary class="item__box">
          <div class="item__box--txt">Wave PC Mateは、クライアントPCの提供から運用管理まで、企業のデスクトップサービスに関してワンストップかつトータルでサポートするアウトソーシングサービスです。PCのライフサイクルに関わるすべての工程をサポートし、ITILベースの運用管理を実施することで、継続するライフサイクルマネジメントを実現します。</div>
          <a href="/itil/" class="more bg-w">詳細を見る</a>
        </summary>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/infoConts'); ?>

</main>

<?php get_footer(); ?>