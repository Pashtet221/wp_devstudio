<?php defined('ABSPATH') || exit; ?>
<div class="acGrid">
	<?php foreach ($args['cards'] as $heading => $copy) : ?>
		<article class="acCard">
			<h3><?php echo esc_html($heading); ?></h3>
			<p><?php echo esc_html($copy); ?></p>
		</article>
	<?php endforeach; ?>
</div>
