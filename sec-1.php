<?php
function test_custom_element_initialize()
{

    if (! class_exists('ET_Builder_Module')) {
        return;
    }

    class Test_Custom_Element extends ET_Builder_Module
    {

        public $slug       = 'test_custom_element';
        public $vb_support = 'partial';

        function init()
        {
            $this->name = esc_html__('TEST CUSTOM ELEMENT', 'test-custom-element');

            $this->settings_modal_toggles = array(
                'general' => array(
                    'toggles' => array(
                        'main_content' => esc_html__('Content', 'test-custom-element'),
                    ),
                ),
            );
        }

        function get_fields()
        {
            return array(
                'custom_image' => array(
                    'label'           => esc_html__('Background Image', 'test-custom-element'),
                    'type'            => 'upload',
                    'option_category' => 'basic_option',
                    'upload_button_text' => esc_attr__('Upload an image', 'test-custom-element'),
                    'choose_text'    => esc_attr__('Choose an Image', 'test-custom-element'),
                    'update_text'    => esc_attr__('Set As Image', 'test-custom-element'),
                    'description'    => esc_html__('Select a background image.', 'test-custom-element'),
                    'toggle_slug'    => 'main_content',
                ),
                'custom_heading' => array(
                    'label'           => esc_html__('Heading Text', 'test-custom-element'),
                    'type'            => 'text',
                    'option_category' => 'basic_option',
                    'default'         => esc_html__('Hello: I am here', 'test-custom-element'),
                    'description'     => esc_html__('Enter your heading text.', 'test-custom-element'),
                    'toggle_slug'     => 'main_content',
                ),
                'custom_paragraph' => array(
                    'label'           => esc_html__('Paragraph Text', 'test-custom-element'),
                    'type'            => 'textarea',
                    'option_category' => 'basic_option',
                    'default'         => esc_html__('Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'test-custom-element'),
                    'description'     => esc_html__('Enter your paragraph text.', 'test-custom-element'),
                    'toggle_slug'     => 'main_content',
                ),
            );
        }

        function render($attrs, $content = null, $render_slug)
        {
            $custom_image     = isset($this->props['custom_image']) ? esc_url($this->props['custom_image']) : '';
            $custom_heading   = isset($this->props['custom_heading']) ? esc_html($this->props['custom_heading']) : '';
            $custom_paragraph = isset($this->props['custom_paragraph']) ? esc_html($this->props['custom_paragraph']) : '';

            ob_start();
?>

            <section class="custom-home-main"></section>
            <section class="summary-highlight-box">
                <div class="custom-container">
                    <div class="summary-inner-flex">
                        <div class="left-box">
                            <h2>ultima partita</h2>
                            <h5><strong>13/06/2025 - 20.45</strong> <br> PalaFitLineDesio</h5>
                            <div class="left-box-flex">
                                <div class="logo">
                                    <img src="https://pallacanestrocantu.com/wp-content/uploads/2025/09/pallcantu_300-150x150.png.png" alt="">
                                </div>
                                <div class="contents">
                                    <div class="teams-group">
                                        <h6>Acqua S.Bernardo Cantù</h6>
                                        <p>VS</p>
                                        <h6>RivieraBanca Basket Rimini</h6>
                                    </div>
                                    <div class="result">85 - 80</div>
                                </div>
                                <div class="logo">
                                    <img src="https://pallacanestrocantu.com/wp-content/uploads/2025/09/100143-150x150.jpg.png" alt="">
                                </div>
                            </div>
                            <div class="button-grids">
                                <a href="#">STATISTICHE</a>
                                <a href="#">HIGHLIGHTS</a>
                                <a href="#">FOTOGALLERY</a>
                            </div>
                        </div>
                        <div class="right-box">
                            <h2>PROSSIMA PARTITA</h2>
                            <div class="logo">
                                <img src="https://pallacanestrocantu.com/wp-content/uploads/2025/09/logo.png.png" alt="">
                            </div>
                            <p>Non ci sono eventi da visualizzare al momento</p>
                            <div class="soldout-btn">
                                <a href="#">BIGLIETTI SOLD OUT</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

<?php
            return ob_get_clean();
        }
    }

    new Test_Custom_Element;
}
add_action('et_builder_ready', 'test_custom_element_initialize');
