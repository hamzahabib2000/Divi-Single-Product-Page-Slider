<?php

class MC_BlogGrid extends ET_Builder_Module {

    public $slug       = 'mdvcm_blog_grid';
    public $vb_support = 'on';

    protected $module_credits = array(
        'module_uri' => '',
        'author'     => 'Hamza Habib',
        'author_uri' => 'https://www.linkedin.com/in/hamzahabibdev/',
    );

    public function init() {
        $this->name = "Product Gallery Slider";
        // à retirer en prod
        $debug_module = true;

        if (is_admin()) {
            // Clear module from cache if necessary
            if ($debug_module) { 
                add_action('admin_head', array( $this, 'remove_from_local_storage' ) );
            }
        }
        // à retirer en prod
    }

    public $debug_module = true;
                        
    public function remove_from_local_storage() {
        global $debug_module; 
        echo "<script>localStorage.removeItem('et_pb_templates_".esc_attr($this->slug)."');</script>";
    }


    public function get_fields() {
        return array(
            'product' => array(
                'label'            => esc_html__( 'Product', 'et_builder' ),
                'type'             => 'select_product',
                'option_category'  => 'basic_option',
                'description'      => esc_html__( 'Here you can select the Product.', 'et_builder' ),
                'toggle_slug'      => 'main_content',
                'searchable'       => true,
                'displayRecent'    => false,
                'default'          => 'current',
                'post_type'        => 'product',
                'computed_affects' => array(
                    '__posts',
                ),
            ),
            'posts_number' => array(
                'label'             => "No. of Slides",
                'type'              => 'text',
                'option_category'   => 'configuration',
                'description'       => "Choose how much posts you would like to display per page.",
                'computed_affects'   => array(
                    '__posts',
                ),
                'toggle_slug'       => 'main_content',
                'default'           => 5,
            ),
            '__posts' => array(
                'type' => 'computed',
                'computed_callback' => array( 'MC_BlogGrid', 'get_blog_posts' ),
                'computed_depends_on' => array(
                    'posts_number',
                    'product'
                ),
                'computed_minimum' => array(
                    'posts_number',
                    'product'
                ),
            ),
        );
    }

    /**
     * Get blog posts for blog module
     *
     * @param array   arguments that is being used by et_pb_custom_blog
     * @return string blog post markup
     */
    public static function get_blog_posts( $args = array(), $conditional_tags = array(), $current_page = array() ) {
        global $post, $wpdb, $woocommerce, $product;
        $defaults = array(
            'posts_number'                  => ''
        );

        if ($args['product'] == 'current') {
            if ($product) {
                $pargs = array(
                  'p'         => $product->get_id(), // ID of a page, post, or custom type
                  'post_status' => 'publish',
                  'post_type' => 'product'
                );
            }else{
                $pargs = array(
                    'post_type' => 'product',
                    'post_status' => 'publish',
                    'posts_per_page'=>1,
                    'order'=>'ASC',
                    'orderby'=>'ID',
                );
            }
        }elseif ($args['product'] == 'latest') {
            $pargs = array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page'=>1,
                'order'=>'DESC',
                'orderby'=>'ID',
                );
        }else{
            $pargs = array(
              'p'         => $args['product'], // ID of a page, post, or custom type
              'post_status' => 'publish',
              'post_type' => 'product'
            );
        }
        $the_query = new WP_Query( $pargs );


        ob_start();
        // echo print_r($product, true);
        // echo print_r($the_query, true);
        if ( $the_query->have_posts() ) {
            
            while ( $the_query->have_posts() ) {
                $the_query->the_post();
                $product = new WC_Product(get_the_ID());
                if (method_exists($product, 'get_gallery_image_ids')) {
                    $pname = $product->get_name();
                    $attachment_ids = $product->get_gallery_image_ids();
                    $f_image_id  = $product->get_image_id();
                    $f_image_url = wp_get_attachment_image_url( $f_image_id, 'full' );
                    ?>
                    <?php if (!empty($attachment_ids)): ?>
                        <div class='carousel flickity main-carousel' data-flickity='{ "wrapAround": "true", "lazyLoad": "2", "pageDots": "false", "autoPlay": true }'>
                            <?php if ($f_image_id): ?>
                              <div class='carousel-cell slide-col-<?php echo strip_tags( $args['posts_number']) ?>'><img src='<?php echo $f_image_url ?>' alt='<?php echo $pname ?>'></div>
                                
                            <?php endif ?>
                        <?php foreach ($attachment_ids as $attachment_id): ?>
                          <div class='carousel-cell slide-col-<?php echo strip_tags( $args['posts_number']) ?>'><img src='<?php echo wp_get_attachment_url( $attachment_id ) ?>' alt='<?php echo $pname ?>'></div>
                        <?php endforeach ?>
                        </div>
                    <?php else: ?>
                        <p>No Gallery Images Exist</p>
                    <?php endif ?>
                        
                    <?php
                }
            }
        } else {
            echo "<h6>No Product Found</h6>";
        }
        wp_reset_postdata();
        ?>
        <script type="text/javascript">
            jQuery(document).ready(function($){
                setTimeout(function(){
                    $('.flickity.main-carousel').flickity();
                },9000);
            });
        </script>
        <?php
        $posts = ob_get_contents();
        ob_end_clean();

        return $posts;
    }

    public function render( $attrs, $content = null, $render_slug ) {
        global $post, $wpdb, $woocommerce, $product;
        
        if ($args['product'] == 'current') {
            if ($product) {
                $pargs = array(
                  'p'         => $product->get_id(), // ID of a page, post, or custom type
                  'post_status' => 'publish',
                  'post_type' => 'product'
                );
            }else{
                $pargs = array(
                    'post_type' => 'product',
                    'post_status' => 'publish',
                    'posts_per_page'=>1,
                    'order'=>'ASC',
                    'orderby'=>'ID',
                );
            }
        }elseif ($args['product'] == 'latest') {
            $pargs = array(
                'post_type' => 'product',
                'post_status' => 'publish',
                'posts_per_page'=>1,
                'order'=>'DESC',
                'orderby'=>'ID',
                );
        }else{
            $pargs = array(
              'p'         => $this->props['product'], // ID of a page, post, or custom type
              'post_status' => 'publish',
              'post_type' => 'product'
            );
        }
        $the_query = new WP_Query( $pargs );

        ob_start();
        // echo print_r($product, true);
        if ( $the_query->have_posts() ) {
            
            while ( $the_query->have_posts() ) {
                $the_query->the_post();
                $product = new WC_Product(get_the_ID());
                if (method_exists($product, 'get_gallery_image_ids')) {
                    $pname = $product->get_name();
                    $attachment_ids = $product->get_gallery_image_ids();
                    $f_image_id  = $product->get_image_id();
                    $f_image_url = wp_get_attachment_image_url( $f_image_id, 'full' );
                    ?>
                    <?php if (!empty($attachment_ids)): ?>
                        <div class='carousel' data-flickity='{ "wrapAround": "true", "lazyLoad": "2", "pageDots": "false", "autoPlay": true }'>
                            <?php if ($f_image_id): ?>
                              <div class='carousel-cell slide-col-<?php echo strip_tags( $this->props['posts_number']) ?>'><img src='<?php echo $f_image_url ?>' alt='<?php echo $pname ?>'></div>
                                
                            <?php endif ?>
                        <?php foreach ($attachment_ids as $attachment_id): ?>
                          <div class='carousel-cell slide-col-<?php echo strip_tags( $this->props['posts_number']) ?>'><img src='<?php echo wp_get_attachment_url( $attachment_id ) ?>' alt='<?php echo $pname ?>'></div>
                        <?php endforeach ?>
                        </div>
                    <?php else: ?>
                        <p>No Gallery Images Exist</p>
                    <?php endif ?>
                        
                    <?php
                }
            }

        } else {
            echo "<h6>No Product Found</h6>";
        }
        /* Restore original Post Data */
        wp_reset_postdata();
        $posts = ob_get_contents();

        ob_end_clean();

        return $posts;
    }
}

new MC_BlogGrid;