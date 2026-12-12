<?php
/**
 * Tutto ciò che non è una pagina del sito nuovo: 404 e contenuti WordPress rimasti.
 * Usa intestazione e piè di pagina del sito nuovo.
 */
if (!defined('ABSPATH')) exit;
$shell = vcp_shell();
$is404 = is_404();
if ($is404) status_header(404);
?><!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html($is404 ? 'Pagina non trovata | Vocal Coaching Project' : wp_strip_all_tags(get_the_title()) . ' | Vocal Coaching Project'); ?></title>
<meta name="robots" content="noindex, follow">
<?php echo $shell['head']; ?>
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
<?php echo $shell['before']; ?>
<main id="main" class="sec bg-paper">
  <div class="wrap stack" style="max-width:760px;gap:24px;padding:120px 0">
  <?php if ($is404 || !have_posts()) : ?>
    <p class="eyebrow">Errore 404</p>
    <h1 class="h1">Questa pagina non c'è più.</h1>
    <p class="lead">Forse è stata spostata. Puoi ripartire dalla home oppure scoprire la Giornata VIP.</p>
    <p><a class="btn" href="<?php echo esc_url(home_url('/')); ?>">Torna alla home</a> <a class="btn-ghost" href="<?php echo esc_url(home_url('/impara-a-parlare-in-6-ore/')); ?>">Giornata VIP</a></p>
  <?php else : while (have_posts()) : the_post(); ?>
    <h1 class="h1"><?php the_title(); ?></h1>
    <div class="prose"><?php the_content(); ?></div>
  <?php endwhile; endif; ?>
  </div>
</main>
<?php echo $shell['after']; ?>
<?php wp_footer(); ?>
</body>
</html>
