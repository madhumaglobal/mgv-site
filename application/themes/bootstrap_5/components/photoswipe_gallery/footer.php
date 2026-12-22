<script type="module">
import PhotoSwipeLightbox from '<?php echo base_url() ?>assets/vendors/photoswipe/js/photoswipe-lightbox.esm.js';
const options = {
  gallery: '#gallery--responsive-images',
  children: 'a',
  initialZoomLevel: 'fit',
  secondaryZoomLevel: 1,
  maxZoomLevel: 2,
  pswpModule: () => import('<?php echo base_url() ?>assets/vendors/photoswipe/js/photoswipe.esm.js'),
   spacing: 0.5,
   padding: { top: 50, bottom: 50, left: 50, right: 50 }
};
const lightbox = new PhotoSwipeLightbox(options);
lightbox.init();


</script>
