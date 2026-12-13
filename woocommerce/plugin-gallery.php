<?php
defined('ABSPATH') || exit;
$image_ids = $args['image_ids'];
?>
<?php if ($image_ids) : ?>
<div class="pluginGallery" data-plugin-gallery>
	<div class="pluginGallery__stage">
			<?php foreach ($image_ids as $index => $image_id) : ?>
				<?php echo wp_get_attachment_image($image_id, 'full', false, [
					'class'   => 'pluginGallery__image' . (0 === $index ? ' is-active' : ''),
					'loading' => 0 === $index ? 'eager' : 'lazy',
					'data-plugin-slide' => $index,
				]); ?>
			<?php endforeach; ?>

	</div>
	<?php if (count($image_ids) > 1) : ?>
		<div class="pluginGallery__thumbs" aria-label="Галерея плагина">
			<?php foreach ($image_ids as $index => $image_id) : ?>
				<button class="pluginGallery__thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" data-plugin-thumb="<?php echo esc_attr($index); ?>" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-label="Показать изображение <?php echo esc_attr($index + 1); ?>">
					<?php echo wp_get_attachment_image($image_id, 'thumbnail'); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>

<?php endif; ?>
