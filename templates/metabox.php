<?php
?>
<tr class="<?php echo esc_attr( $status ); ?>">
	<td class="time"><?php echo esc_html( $time ); ?></td>
	<td class="title-area">
		<div class="cjforwoo-line">
			<?php if ( 'ordered' === $status ) : ?>
				<span class="cjforwoo-icon cjforwoo-icon-check" aria-hidden="true">✓</span>
			<?php else : ?>
				<span class="cjforwoo-icon" aria-hidden="true">•</span>
			<?php endif; ?>
			<span class="title"><?php echo esc_html( $title ); ?></span>
			<?php if ( ! empty( $path ) ) : ?>
				<span class="cjforwoo-sep" aria-hidden="true">•</span>
				<span class="path">
					<?php echo esc_html( $path ); ?>
					<?php if ( '/' === $path ) : ?>
						<?php if ( ! empty( $params['s'] ) ) : ?>
							<em><?php echo esc_html( 'نتایج جستجو' ); ?></em>
						<?php else : ?>
							<em><?php echo esc_html( 'صفحه اصلی' ); ?></em>
						<?php endif; ?>
					<?php endif; ?>
				</span>
			<?php endif; ?>
			<?php if ( ! empty( $url ) && strpos( $url, home_url() ) !== false ) : ?>
				<a href="<?php echo esc_url( $url ); ?>" class="go" target="_blank" rel="noopener noreferrer" title="مشاهده صفحه">مشاهده</a>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $params ) ) : ?>
			<ul class="parameters">
				<?php foreach ( $params as $key => $param ) : ?>
					<li>
						<strong><?php echo esc_html( $key ); ?></strong>
						<span class="cjforwoo-arrow">→</span>
						<?php echo esc_html( is_array( $param ) ? wp_json_encode( $param ) : $param ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</td>
	<td class="duration"><?php echo ! empty( $duration ) ? esc_html( $duration ) : ''; ?></td>
</tr>
