<?php 
global $body_class;
$body_class = '';
?>

<?php get_header(); ?>

<div class="page-404" style="margin-top:140px;padding:40px 0;">
<h1 style="font-size:52px;font-weight:bold;margin-bottom:20px;text-align:center;">404 NOT FOUND</h1>
<p style="margin-bottom:20px;text-align:center;">お探しのページは見つかりませんでした。</p>
<p style="margin-bottom:20px;text-align:center;"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="border:1px solid #333;border-radius:10px;box-shadow:2px 3px 3px #333;padding:10px 50px;">トップに戻る</a></p>
</div>

<?php get_footer(); ?>