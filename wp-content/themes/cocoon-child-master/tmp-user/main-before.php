<?php if(is_front_page() ): ?>
<!-- <?php echo do_shortcode('[metaslider id="88"]'); ?> -->
<?php
echo '<div class="metaslider-wrapper">';
echo do_shortcode('[metaslider id="88"]');
echo '<div class="metaslider-fixed-caption">
ArtWorks
  </div>
</div>';
?>
<?php endif; ?>