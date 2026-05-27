<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! class_exists( '\\Elementor\\Widget_Base' ) ) {
    return;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;

class WSTSW_Team_Showcase_Widget extends Widget_Base {
    public function get_name() { return 'ws_team_showcase'; }
    public function get_title() { return __( 'Team Showcase (Kalyan Bera)', 'ws-team-showcase-widget' ); }
    public function get_icon() { return 'eicon-person'; }
    public function get_categories() { return array( 'general' ); }
    public function get_style_depends() { return array( 'wstsw-team-showcase' ); }
    public function get_script_depends() { return array( 'wstsw-team-showcase' ); }

    protected function register_controls() {
        $fields = WSTSW_Field_Builder::get_fields();

        $this->start_controls_section( 'section_query', array( 'label' => 'Content / Query' ) );
        $this->add_control( 'posts_per_page', array( 'label' => 'Items Per Page', 'type' => Controls_Manager::NUMBER, 'default' => 8, 'min' => 1 ) );
        $this->add_control( 'orderby', array( 'label' => 'Order By', 'type' => Controls_Manager::SELECT, 'default' => 'date', 'options' => array( 'date'=>'Date', 'title'=>'Title', 'menu_order'=>'Menu Order', 'rand'=>'Random' ) ) );
        $this->add_control( 'order', array( 'label' => 'Order', 'type' => Controls_Manager::SELECT, 'default' => 'DESC', 'options' => array( 'DESC'=>'DESC', 'ASC'=>'ASC' ) ) );
        $this->add_control( 'include_terms', array( 'label' => 'Only Show Department Terms', 'type' => Controls_Manager::TEXT, 'placeholder' => 'india, design, development', 'description'=>'Comma separated department slugs. Useful for pages like India team only.' ) );
        $this->add_control( 'show_filters', array( 'label' => 'Show Department Filter', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
        $this->add_control( 'show_all_filter', array( 'label' => 'Show All Button', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition'=>array('show_filters'=>'yes') ) );
        $this->add_control( 'filter_limit', array( 'label' => 'Filter Term Limit', 'type' => Controls_Manager::NUMBER, 'default' => 10, 'condition'=>array('show_filters'=>'yes') ) );
        $this->add_control( 'show_search', array( 'label' => 'Show Search', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
        $this->add_control( 'enable_dark_toggle', array( 'label' => 'Show Dark Mode Toggle', 'type' => Controls_Manager::SWITCHER, 'default' => '' ) );
        $this->add_responsive_control( 'toolbar_gap', array( 'label'=>'Toolbar Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>80)), 'default'=>array('size'=>16), 'selectors'=>array('{{WRAPPER}} .wstsw-toolbar'=>'gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'search_toggle_gap', array( 'label'=>'Search & Toggle Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>80)), 'default'=>array('size'=>30), 'selectors'=>array('{{WRAPPER}} .wstsw-toolbar-right'=>'gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_control( 'mobile_filter_scroll', array( 'label' => 'Scrollable Filter Buttons on Mobile', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition'=>array('show_filters'=>'yes') ) );
        $this->add_control( 'pagination_type', array( 'label' => 'Pagination Type', 'type' => Controls_Manager::SELECT, 'default' => 'load_more', 'options' => array( 'load_more'=>'Load More', 'numbers'=>'Numbers Only', 'arrows_numbers'=>'Arrow with Numbers', 'prev_next_numbers'=>'Prev / Next with Numbers', 'first_last_arrows_numbers'=>'First / Last + Arrows + Numbers', 'infinite'=>'Infinite Scroll', 'none'=>'None' ) ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_layout', array( 'label' => 'Layout' ) );
        $this->add_control( 'card_layout', array( 'label' => 'Card Layout', 'type' => Controls_Manager::SELECT, 'default' => 'top_image', 'options' => array( 'top_image'=>'Image Top', 'left_image'=>'Image Left', 'right_image'=>'Image Right', 'bg_image'=>'Featured Image Background', 'minimal'=>'Minimal' ) ) );
        $this->add_control( 'fallback_image', array( 'label'=>'Fallback Image', 'type'=>Controls_Manager::MEDIA, 'description'=>'This image will show when a team member has no featured image.' ) );
        $this->add_responsive_control( 'columns', array( 'label'=>'Columns', 'type'=>Controls_Manager::SELECT, 'default'=>'4', 'tablet_default'=>'2', 'mobile_default'=>'1', 'options'=>array('1'=>'1','2'=>'2','3'=>'3','4'=>'4','5'=>'5','6'=>'6'), 'selectors'=>array('{{WRAPPER}} .wstsw-grid'=>'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));') ) );
        $this->add_responsive_control( 'column_gap', array( 'label'=>'Column Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>80)), 'default'=>array('size'=>24), 'selectors'=>array('{{WRAPPER}} .wstsw-grid'=>'column-gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'row_gap', array( 'label'=>'Row Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>80)), 'default'=>array('size'=>24), 'selectors'=>array('{{WRAPPER}} .wstsw-grid'=>'row-gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'card_align', array( 'label'=>'Text Alignment', 'type'=>Controls_Manager::CHOOSE, 'options'=>array('left'=>array('title'=>'Left','icon'=>'eicon-text-align-left'),'center'=>array('title'=>'Center','icon'=>'eicon-text-align-center'),'right'=>array('title'=>'Right','icon'=>'eicon-text-align-right')), 'default'=>'left', 'selectors'=>array('{{WRAPPER}} .wstsw-card-content'=>'text-align: {{VALUE}};') ) );
        $this->add_responsive_control( 'content_vertical_align', array( 'label'=>'Content Vertical Alignment', 'type'=>Controls_Manager::CHOOSE, 'options'=>array('flex-start'=>array('title'=>'Top','icon'=>'eicon-v-align-top'),'center'=>array('title'=>'Middle','icon'=>'eicon-v-align-middle'),'flex-end'=>array('title'=>'Bottom','icon'=>'eicon-v-align-bottom'),'space-between'=>array('title'=>'Space Between','icon'=>'eicon-justify-space-between-v')), 'default'=>'flex-start', 'condition'=>array('card_layout'=>array('left_image','right_image')), 'selectors'=>array('{{WRAPPER}} .wstsw-layout-left_image .wstsw-card-content, {{WRAPPER}} .wstsw-layout-right_image .wstsw-card-content'=>'justify-content: {{VALUE}};') ) );
        $this->add_responsive_control( 'content_horizontal_align', array( 'label'=>'Content Horizontal Alignment', 'type'=>Controls_Manager::CHOOSE, 'options'=>array('flex-start'=>array('title'=>'Left','icon'=>'eicon-h-align-left'),'center'=>array('title'=>'Center','icon'=>'eicon-h-align-center'),'flex-end'=>array('title'=>'Right','icon'=>'eicon-h-align-right'),'stretch'=>array('title'=>'Stretch','icon'=>'eicon-h-align-stretch')), 'default'=>'stretch', 'selectors'=>array('{{WRAPPER}} .wstsw-card-content'=>'align-items: {{VALUE}};', '{{WRAPPER}} .wstsw-card-content > *'=>'max-width: 100%;', '{{WRAPPER}} .wstsw-card-content .wstsw-actions'=>'justify-content: {{VALUE}};') ) );
        $this->add_responsive_control( 'field_row_gap', array( 'label'=>'Fields Row Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>60)), 'default'=>array('size'=>6), 'selectors'=>array('{{WRAPPER}} .wstsw-fields'=>'row-gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'field_column_gap', array( 'label'=>'Fields Column Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>60)), 'default'=>array('size'=>10), 'selectors'=>array('{{WRAPPER}} .wstsw-fields'=>'column-gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_control( 'field_display_mode', array( 'label'=>'Fields Layout', 'type'=>Controls_Manager::SELECT, 'default'=>'stack', 'options'=>array('stack'=>'Stack / One by One','inline'=>'Inline / Wrap') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_fields', array( 'label' => 'Field Order & Visibility' ) );
        $this->add_control( 'title_tag', array( 'label'=>'Title HTML Tag', 'type'=>Controls_Manager::SELECT, 'default'=>'h3', 'options'=>array('h1'=>'H1','h2'=>'H2','h3'=>'H3','h4'=>'H4','h5'=>'H5','h6'=>'H6','span'=>'SPAN','p'=>'P') ) );
        $this->add_control( 'show_department_terms', array( 'label'=>'Show Department', 'type'=>Controls_Manager::SWITCHER, 'default'=>'yes' ) );
        $this->add_control( 'order_department_terms', array( 'label'=>'Department Order', 'type'=>Controls_Manager::NUMBER, 'default'=>2 ) );
        $this->add_control( 'show_location_terms', array( 'label'=>'Show Location', 'type'=>Controls_Manager::SWITCHER, 'default'=>'yes' ) );
        $this->add_control( 'order_location_terms', array( 'label'=>'Location Order', 'type'=>Controls_Manager::NUMBER, 'default'=>12 ) );
        $this->add_control( 'show_skill_terms', array( 'label'=>'Show Skills', 'type'=>Controls_Manager::SWITCHER, 'default'=>'yes' ) );
        $this->add_control( 'order_skill_terms', array( 'label'=>'Skills Order', 'type'=>Controls_Manager::NUMBER, 'default'=>20 ) );
        $this->add_control( 'show_type_terms', array( 'label'=>'Show Team Type', 'type'=>Controls_Manager::SWITCHER, 'default'=>'' ) );
        $this->add_control( 'order_type_terms', array( 'label'=>'Team Type Order', 'type'=>Controls_Manager::NUMBER, 'default'=>22 ) );
        $this->add_control( 'show_social_links', array( 'label'=>'Show Social Links', 'type'=>Controls_Manager::SWITCHER, 'default'=>'yes' ) );
        $this->add_control( 'order_social_links', array( 'label'=>'Social Links Order', 'type'=>Controls_Manager::NUMBER, 'default'=>50 ) );
        foreach ( $fields as $field ) {
            $this->add_control( 'show_' . $field['key'], array( 'label'=>'Show ' . $field['label'], 'type'=>Controls_Manager::SWITCHER, 'default'=>'yes' ) );
            $this->add_control( 'order_' . $field['key'], array( 'label'=>$field['label'] . ' Order', 'type'=>Controls_Manager::NUMBER, 'default'=>10 ) );
            $this->add_control( 'tag_' . $field['key'], array( 'label'=>$field['label'] . ' HTML Tag', 'type'=>Controls_Manager::SELECT, 'default'=>'div', 'options'=>array('div'=>'DIV','span'=>'SPAN','p'=>'P','h4'=>'H4','h5'=>'H5') ) );
        }
        $this->end_controls_section();

        $this->start_controls_section( 'section_popup', array( 'label' => 'Popup & Trigger' ) );
        $this->add_control( 'enable_popup', array( 'label'=>'Enable Details Popup', 'type'=>Controls_Manager::SWITCHER, 'default'=>'yes' ) );
        $this->add_control( 'popup_trigger', array( 'label'=>'Popup Trigger', 'type'=>Controls_Manager::SELECT, 'default'=>'button', 'options'=>array('card'=>'Whole Card','image'=>'Image','title'=>'Title','button'=>'Button') ) );
        $this->add_control( 'popup_button_text', array( 'label'=>'Popup Button Text', 'type'=>Controls_Manager::TEXT, 'default'=>'View Profile', 'condition'=>array('popup_trigger'=>'button') ) );
        $this->add_control( 'popup_layout', array( 'label'=>'Popup Layout', 'type'=>Controls_Manager::SELECT, 'default'=>'left_image', 'options'=>array('left_image'=>'Left Image / Right Content','right_image'=>'Right Image / Left Content','left_image_full'=>'Left Image + Right Content + Full Content Below','top_image_full'=>'Top Image + Full Content Below','top_image'=>'Top Image / Bottom Content','full'=>'Full Content') ) );
        $this->add_control( 'popup_animation', array( 'label'=>'Popup Animation', 'type'=>Controls_Manager::SELECT, 'default'=>'fade_slide', 'options'=>array('fade_slide'=>'Fade + Slide Up','fade'=>'Fade In','zoom'=>'Zoom In','slide_up'=>'Slide Up','slide_down'=>'Slide Down','slide_left'=>'Slide From Left','slide_right'=>'Slide From Right','blur'=>'Blur Reveal','elastic'=>'Elastic Open') ) );
        $this->add_control( 'close_icon', array( 'label'=>'Close Icon', 'type'=>Controls_Manager::ICONS, 'default'=>array('value'=>'fas fa-times','library'=>'fa-solid') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_button', array( 'label' => 'Button & Icons' ) );
        $this->add_control( 'button_icon', array( 'label'=>'Button Icon', 'type'=>Controls_Manager::ICONS ) );
        $this->add_control( 'icon_position', array( 'label'=>'Icon Position', 'type'=>Controls_Manager::SELECT, 'default'=>'before', 'options'=>array('before'=>'Before','after'=>'After') ) );
        $this->add_control( 'card_hover_effect', array( 'label'=>'Card Hover Effect', 'type'=>Controls_Manager::SELECT, 'default'=>'lift', 'options'=>array('none'=>'None','lift'=>'Lift Up','scale'=>'Soft Scale','tilt'=>'3D Tilt','shadow'=>'Deep Shadow','border_glow'=>'Border Glow','gradient'=>'Gradient Shift','overlay'=>'Overlay Fade','float'=>'Floating Card') ) );
        $this->add_control( 'button_hover_effect', array( 'label'=>'Button Hover Effect', 'type'=>Controls_Manager::SELECT, 'default'=>'swipe', 'options'=>array('none'=>'None','swipe'=>'Swipe Fill','fill_up'=>'Fill Up','glow'=>'Glow','icon_move'=>'Icon Move','underline'=>'Underline Reveal','aware'=>'Aware Position') ) );
        $this->add_control( 'image_hover_zoom', array( 'label'=>'Image Zoom on Card Hover', 'type'=>Controls_Manager::SWITCHER, 'default'=>'', 'description'=>'Turn this on only if you want the image to zoom on hover. Default is off.' ) );
        $this->add_control( 'load_more_heading', array( 'label'=>'Load More Button', 'type'=>Controls_Manager::HEADING, 'separator'=>'before' ) );
        $this->add_control( 'load_more_text', array( 'label'=>'Load More Text', 'type'=>Controls_Manager::TEXT, 'default'=>'Load More' ) );
        $this->add_control( 'load_more_icon', array( 'label'=>'Load More Icon', 'type'=>Controls_Manager::ICONS ) );
        $this->add_control( 'load_more_icon_position', array( 'label'=>'Load More Icon Position', 'type'=>Controls_Manager::SELECT, 'default'=>'after', 'options'=>array('before'=>'Before','after'=>'After') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_social', array( 'label' => 'Social Link Display' ) );
        $this->add_control( 'social_display', array( 'label'=>'Social Link Display', 'type'=>Controls_Manager::SELECT, 'default'=>'icon', 'options'=>array('icon'=>'Auto Icon','text'=>'Text Label') ) );
        $this->add_control( 'social_text_type', array( 'label'=>'Text Label', 'type'=>Controls_Manager::SELECT, 'default'=>'field_label', 'options'=>array('field_label'=>'Field Label','custom'=>'Custom Text'), 'condition'=>array('social_display'=>'text') ) );
        $this->add_control( 'social_custom_text', array( 'label'=>'Custom Text', 'type'=>Controls_Manager::TEXT, 'default'=>'View Link', 'condition'=>array('social_display'=>'text','social_text_type'=>'custom') ) );
        $this->add_control( 'social_icon_view', array( 'label'=>'Icon View', 'type'=>Controls_Manager::SELECT, 'default'=>'default', 'options'=>array('default'=>'Default','stacked'=>'Stacked','framed'=>'Framed'), 'condition'=>array('social_display'=>'icon') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_connect', array( 'label' => 'Connect Form Popup' ) );
        $this->add_control( 'enable_connect', array( 'label'=>'Enable Connect Button', 'type'=>Controls_Manager::SWITCHER, 'default'=>'' ) );
        $this->add_control( 'connect_text_mode', array( 'label'=>'Button Text Mode', 'type'=>Controls_Manager::SELECT, 'default'=>'static', 'options'=>array('static'=>'Static','first'=>'Connect with First Name','last'=>'Connect with Last Name','full'=>'Connect with Full Name','custom'=>'Custom Pattern') ) );
        $this->add_control( 'connect_static_text', array( 'label'=>'Static Text', 'type'=>Controls_Manager::TEXT, 'default'=>'Connect Now' ) );
        $this->add_control( 'connect_custom_pattern', array( 'label'=>'Custom Pattern', 'type'=>Controls_Manager::TEXT, 'default'=>'Connect with {first_name}', 'description'=>'Use {first_name}, {last_name}, {full_name}' ) );
        $this->add_control( 'connect_shortcode', array( 'label'=>'Form Shortcode', 'type'=>Controls_Manager::TEXTAREA, 'placeholder'=>'[contact-form-7 id="123"]' ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_card', array( 'label'=>'Card Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'card_bg', array( 'label'=>'Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-card'=>'background: {{VALUE}};') ) );
        $this->add_control( 'card_hover_bg', array( 'label'=>'Hover Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-card:hover'=>'background: {{VALUE}};') ) );
        $this->add_control( 'card_hover_border_color', array( 'label'=>'Hover Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-card:hover'=>'border-color: {{VALUE}};') ) );
        $this->add_responsive_control( 'card_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-card-content'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_responsive_control( 'card_radius', array( 'label'=>'Border Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-card'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow:hidden;') ) );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name'=>'card_border', 'selector'=>'{{WRAPPER}} .wstsw-card' ) );
        $this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name'=>'card_shadow', 'selector'=>'{{WRAPPER}} .wstsw-card' ) );
        $this->add_control( 'content_box_heading', array( 'label'=>'Content Container', 'type'=>Controls_Manager::HEADING, 'separator'=>'before' ) );
        $this->add_control( 'content_box_bg', array( 'label'=>'Content Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-card-content'=>'background: {{VALUE}};') ) );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name'=>'content_box_border', 'selector'=>'{{WRAPPER}} .wstsw-card-content' ) );
        $this->add_responsive_control( 'content_box_radius', array( 'label'=>'Content Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-card-content'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_image', array( 'label'=>'Image Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'image_width', array( 'label'=>'Width', 'type'=>Controls_Manager::SLIDER, 'size_units'=>array('px','%'), 'range'=>array('px'=>array('min'=>40,'max'=>900),'%'=>array('min'=>10,'max'=>100)), 'selectors'=>array('{{WRAPPER}} .wstsw-image img'=>'width: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .wstsw-popup-image img'=>'width: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'image_height', array( 'label'=>'Height', 'type'=>Controls_Manager::SLIDER, 'size_units'=>array('px','vh'), 'range'=>array('px'=>array('min'=>40,'max'=>900),'vh'=>array('min'=>10,'max'=>100)), 'selectors'=>array('{{WRAPPER}} .wstsw-image img'=>'height: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .wstsw-popup-image img'=>'height: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'image_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-image'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};', '{{WRAPPER}} .wstsw-popup-image'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_responsive_control( 'image_radius', array( 'label'=>'Border Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-image img'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};', '{{WRAPPER}} .wstsw-popup-image img'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_control( 'image_object_fit', array( 'label'=>'Object Fit', 'type'=>Controls_Manager::SELECT, 'default'=>'cover', 'options'=>array('cover'=>'Cover','contain'=>'Contain','fill'=>'Fill','none'=>'None','scale-down'=>'Scale Down'), 'selectors'=>array('{{WRAPPER}} .wstsw-image img'=>'object-fit: {{VALUE}};', '{{WRAPPER}} .wstsw-popup-image img'=>'object-fit: {{VALUE}};') ) );
        $this->add_control( 'image_object_position', array( 'label'=>'Object Position', 'type'=>Controls_Manager::SELECT, 'default'=>'center center', 'options'=>array('center center'=>'Center Center','center top'=>'Center Top','center bottom'=>'Center Bottom','left center'=>'Left Center','right center'=>'Right Center','left top'=>'Left Top','right top'=>'Right Top'), 'selectors'=>array('{{WRAPPER}} .wstsw-image img'=>'object-position: {{VALUE}};', '{{WRAPPER}} .wstsw-popup-image img'=>'object-position: {{VALUE}};') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_text', array( 'label'=>'Text Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'title_color', array( 'label'=>'Title Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-title'=>'color: {{VALUE}};') ) );
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name'=>'title_typography', 'selector'=>'{{WRAPPER}} .wstsw-title' ) );
        $this->add_control( 'field_link_color', array( 'label'=>'Link / A Tag Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-field a'=>'color: {{VALUE}};') ) );
        $this->add_control( 'field_link_hover_color', array( 'label'=>'Link / A Tag Hover Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-field a:hover'=>'color: {{VALUE}};') ) );
        foreach ( $fields as $field ) {
            $this->add_control( $field['key'].'_color', array( 'label'=>$field['label'].' Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-field-'.$field['key']=>'color: {{VALUE}};') ) );
            $this->add_group_control( Group_Control_Typography::get_type(), array( 'name'=>$field['key'].'_typography', 'selector'=>'{{WRAPPER}} .wstsw-field-'.$field['key'] ) );
        }
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_button', array( 'label'=>'Button Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'button_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-btn'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_control( 'button_color', array( 'label'=>'Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-btn'=>'color: {{VALUE}};') ) );
        $this->add_control( 'button_bg', array( 'label'=>'Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-btn'=>'background: {{VALUE}};') ) );
        $this->add_control( 'button_hover_color', array( 'label'=>'Hover Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-btn:hover'=>'color: {{VALUE}};') ) );
        $this->add_control( 'button_hover_bg', array( 'label'=>'Hover Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-btn:hover'=>'background: {{VALUE}};') ) );
        $this->add_responsive_control( 'button_radius', array( 'label'=>'Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-btn'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name'=>'button_typography', 'selector'=>'{{WRAPPER}} .wstsw-btn' ) );
        $this->end_controls_section();



        $this->start_controls_section( 'section_style_filter', array( 'label'=>'Filter Button Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'filter_gap', array( 'label'=>'Filter Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>60)), 'selectors'=>array('{{WRAPPER}} .wstsw-filters'=>'gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'filter_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-filter'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_control( 'filter_color', array( 'label'=>'Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter'=>'color: {{VALUE}};') ) );
        $this->add_control( 'filter_bg', array( 'label'=>'Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'filter_border_color', array( 'label'=>'Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter'=>'border-color: {{VALUE}};') ) );
        $this->add_control( 'filter_hover_color', array( 'label'=>'Hover Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter:hover'=>'color: {{VALUE}};') ) );
        $this->add_control( 'filter_hover_bg', array( 'label'=>'Hover Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter:hover'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'filter_active_color', array( 'label'=>'Active Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter.active'=>'color: {{VALUE}};') ) );
        $this->add_control( 'filter_active_bg', array( 'label'=>'Active Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-filter.active'=>'background-color: {{VALUE}};') ) );
        $this->add_responsive_control( 'filter_radius', array( 'label'=>'Border Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-filter'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name'=>'filter_typography', 'selector'=>'{{WRAPPER}} .wstsw-filter' ) );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name'=>'filter_border', 'selector'=>'{{WRAPPER}} .wstsw-filter' ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_search', array( 'label'=>'Search Bar Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'search_width', array( 'label'=>'Width', 'type'=>Controls_Manager::SLIDER, 'size_units'=>array('px','%'), 'range'=>array('px'=>array('min'=>120,'max'=>800),'%'=>array('min'=>10,'max'=>100)), 'selectors'=>array('{{WRAPPER}} .wstsw-search-wrap'=>'width: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'search_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-search'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_control( 'search_color', array( 'label'=>'Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-search'=>'color: {{VALUE}};') ) );
        $this->add_control( 'search_placeholder_color', array( 'label'=>'Placeholder Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-search::placeholder'=>'color: {{VALUE}};') ) );
        $this->add_control( 'search_icon_color', array( 'label'=>'Search Icon Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-search-icon'=>'color: {{VALUE}};') ) );
        $this->add_control( 'search_bg', array( 'label'=>'Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-search'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'search_border_color', array( 'label'=>'Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-search'=>'border-color: {{VALUE}};') ) );
        $this->add_control( 'search_focus_border_color', array( 'label'=>'Focus Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-search:focus'=>'border-color: {{VALUE}};') ) );
        $this->add_responsive_control( 'search_radius', array( 'label'=>'Border Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-search'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name'=>'search_typography', 'selector'=>'{{WRAPPER}} .wstsw-search' ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_dark_mode', array( 'label'=>'Dark Mode Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'dark_wrap_bg', array( 'label'=>'Dark Area Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark'=>'background: {{VALUE}};') ) );
        $this->add_control( 'dark_card_bg', array( 'label'=>'Dark Card Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-card'=>'background: {{VALUE}};') ) );
        $this->add_control( 'dark_text_color', array( 'label'=>'Dark Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-title, {{WRAPPER}} .wstsw-wrap.is-dark .wstsw-field'=>'color: {{VALUE}};') ) );
        $this->add_control( 'dark_border_color', array( 'label'=>'Dark Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-card'=>'border-color: {{VALUE}};') ) );
        $this->add_control( 'dark_control_bg', array( 'label'=>'Dark Filter/Search Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-filter, {{WRAPPER}} .wstsw-wrap.is-dark .wstsw-search, {{WRAPPER}} .wstsw-wrap.is-dark .wstsw-dark-toggle'=>'background: {{VALUE}};') ) );
        $this->add_control( 'dark_control_color', array( 'label'=>'Dark Filter/Search Text', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-filter, {{WRAPPER}} .wstsw-wrap.is-dark .wstsw-search, {{WRAPPER}} .wstsw-wrap.is-dark .wstsw-dark-toggle'=>'color: {{VALUE}};') ) );
        $this->add_responsive_control( 'dark_toggle_padding', array( 'label'=>'Toggle Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;') ) );
        $this->add_responsive_control( 'dark_toggle_width', array( 'label'=>'Toggle Width', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>34,'max'=>120)), 'default'=>array('size'=>54), 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle'=>'width: {{SIZE}}{{UNIT}} !important; min-width: {{SIZE}}{{UNIT}} !important;') ) );
        $this->add_responsive_control( 'dark_toggle_height', array( 'label'=>'Toggle Height', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>18,'max'=>70)), 'default'=>array('size'=>30), 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle'=>'height: {{SIZE}}{{UNIT}} !important;') ) );
        $this->add_responsive_control( 'dark_toggle_knob_size', array( 'label'=>'Circle Size', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>10,'max'=>60)), 'default'=>array('size'=>20), 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle-knob'=>'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;') ) );
        $this->add_control( 'dark_toggle_light_bg', array( 'label'=>'Light Toggle Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle'=>'background: {{VALUE}} !important;') ) );
        $this->add_control( 'dark_toggle_light_circle', array( 'label'=>'Light Circle Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle-knob'=>'background: {{VALUE}} !important;') ) );
        $this->add_control( 'dark_toggle_dark_bg', array( 'label'=>'Dark Toggle Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-dark-toggle'=>'background: {{VALUE}} !important;') ) );
        $this->add_control( 'dark_toggle_dark_circle', array( 'label'=>'Dark Circle Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-dark-toggle-knob'=>'background: {{VALUE}} !important;') ) );
        $this->add_control( 'dark_toggle_border_color', array( 'label'=>'Toggle Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-dark-toggle'=>'border-color: {{VALUE}} !important;') ) );
        $this->add_control( 'dark_toggle_dark_border_color', array( 'label'=>'Dark Toggle Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-wrap.is-dark .wstsw-dark-toggle'=>'border-color: {{VALUE}} !important;') ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_pagination', array( 'label'=>'Load More / Pagination Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'pagination_alignment', array( 'label'=>'Alignment', 'type'=>Controls_Manager::CHOOSE, 'options'=>array('flex-start'=>array('title'=>'Left','icon'=>'eicon-h-align-left'),'center'=>array('title'=>'Center','icon'=>'eicon-h-align-center'),'flex-end'=>array('title'=>'Right','icon'=>'eicon-h-align-right')), 'default'=>'center', 'selectors'=>array('{{WRAPPER}} .wstsw-pagination'=>'justify-content: {{VALUE}};') ) );
        $this->add_responsive_control( 'pagination_gap', array( 'label'=>'Gap', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>0,'max'=>60)), 'selectors'=>array('{{WRAPPER}} .wstsw-pagination'=>'gap: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'pagination_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_control( 'pagination_text_color', array( 'label'=>'Text / Icon Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more'=>'color: {{VALUE}};', '{{WRAPPER}} .wstsw-load-more svg'=>'fill: {{VALUE}};') ) );
        $this->add_control( 'pagination_bg', array( 'label'=>'Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'pagination_border_color', array( 'label'=>'Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more'=>'border-color: {{VALUE}};') ) );
        $this->add_control( 'pagination_hover_text_color', array( 'label'=>'Hover Text / Icon Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page:hover, {{WRAPPER}} .wstsw-load-more:hover'=>'color: {{VALUE}};', '{{WRAPPER}} .wstsw-load-more:hover svg'=>'fill: {{VALUE}};') ) );
        $this->add_control( 'pagination_hover_bg', array( 'label'=>'Hover Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page:hover, {{WRAPPER}} .wstsw-load-more:hover'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'pagination_hover_border_color', array( 'label'=>'Hover Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page:hover, {{WRAPPER}} .wstsw-load-more:hover'=>'border-color: {{VALUE}};') ) );
        $this->add_control( 'pagination_active_color', array( 'label'=>'Active Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page.active'=>'color: {{VALUE}};') ) );
        $this->add_control( 'pagination_active_bg', array( 'label'=>'Active Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page.active'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'pagination_active_border_color', array( 'label'=>'Active Border Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-page.active'=>'border-color: {{VALUE}};') ) );
        $this->add_responsive_control( 'pagination_radius', array( 'label'=>'Border Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name'=>'pagination_border', 'selector'=>'{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more' ) );
        $this->add_group_control( Group_Control_Typography::get_type(), array( 'name'=>'pagination_typography', 'selector'=>'{{WRAPPER}} .wstsw-page, {{WRAPPER}} .wstsw-load-more' ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_social', array( 'label'=>'Social Icon Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'social_icon_color', array( 'label'=>'Icon/Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-social-link'=>'color: {{VALUE}};', '{{WRAPPER}} .wstsw-social-link svg'=>'fill: {{VALUE}};') ) );
        $this->add_control( 'social_icon_hover_color', array( 'label'=>'Hover Icon/Text Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-social-link:hover'=>'color: {{VALUE}};', '{{WRAPPER}} .wstsw-social-link:hover svg'=>'fill: {{VALUE}};') ) );
        $this->add_control( 'social_icon_bg', array( 'label'=>'Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-social-stacked'=>'background-color: {{VALUE}};', '{{WRAPPER}} .wstsw-social-framed'=>'background-color: {{VALUE}};') ) );
        $this->add_control( 'social_icon_hover_bg', array( 'label'=>'Hover Background Color', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-social-link:hover'=>'background-color: {{VALUE}};') ) );
        $this->add_responsive_control( 'social_icon_size', array( 'label'=>'Icon Size', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>8,'max'=>80)), 'selectors'=>array('{{WRAPPER}} .wstsw-social-link'=>'font-size: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'social_icon_box_size', array( 'label'=>'Box Size', 'type'=>Controls_Manager::SLIDER, 'range'=>array('px'=>array('min'=>18,'max'=>120)), 'selectors'=>array('{{WRAPPER}} .wstsw-social-stacked, {{WRAPPER}} .wstsw-social-framed'=>'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'social_icon_padding', array( 'label'=>'Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-social-link'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_responsive_control( 'social_icon_radius', array( 'label'=>'Border Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-social-link'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_group_control( Group_Control_Border::get_type(), array( 'name'=>'social_icon_border', 'selector'=>'{{WRAPPER}} .wstsw-social-framed, {{WRAPPER}} .wstsw-social-stacked' ) );
        $this->end_controls_section();

        $this->start_controls_section( 'section_style_popup', array( 'label'=>'Popup Style', 'tab'=>Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'popup_width', array( 'label'=>'Popup Width', 'type'=>Controls_Manager::SLIDER, 'size_units'=>array('px','%','vw'), 'range'=>array('px'=>array('min'=>300,'max'=>1400),'%'=>array('min'=>20,'max'=>100)), 'selectors'=>array('{{WRAPPER}} .wstsw-modal-box'=>'width: {{SIZE}}{{UNIT}};') ) );
        $this->add_responsive_control( 'popup_padding', array( 'label'=>'Popup Padding', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-modal-body'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_control( 'popup_bg', array( 'label'=>'Popup Background', 'type'=>Controls_Manager::COLOR, 'selectors'=>array('{{WRAPPER}} .wstsw-modal-box'=>'background: {{VALUE}};') ) );
        $this->add_responsive_control( 'popup_radius', array( 'label'=>'Popup Radius', 'type'=>Controls_Manager::DIMENSIONS, 'selectors'=>array('{{WRAPPER}} .wstsw-modal-box'=>'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};') ) );
        $this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name'=>'popup_shadow', 'selector'=>'{{WRAPPER}} .wstsw-modal-box' ) );
        $this->end_controls_section();
    }

    public static function build_query_args( $settings, $page = 1, $term = '', $search = '' ) {
        $tax_query = array();
        $include_terms = ! empty( $settings['include_terms'] ) ? array_filter( array_map( 'sanitize_title', explode( ',', $settings['include_terms'] ) ) ) : array();
        if ( $include_terms ) {
            $tax_query[] = array( 'taxonomy'=>'ws_team_department', 'field'=>'slug', 'terms'=>$include_terms );
        }
        if ( $term ) {
            $tax_query[] = array( 'taxonomy'=>'ws_team_department', 'field'=>'slug', 'terms'=>array( $term ) );
        }
        return array(
            'post_type'      => 'ws_team',
            'post_status'    => 'publish',
            'posts_per_page' => absint( $settings['posts_per_page'] ?? 8 ),
            'paged'          => max( 1, absint( $page ) ),
            'orderby'        => sanitize_key( $settings['orderby'] ?? 'date' ),
            'order'          => ( ( $settings['order'] ?? 'DESC' ) === 'ASC' ? 'ASC' : 'DESC' ),
            's'              => $search,
            'tax_query'      => $tax_query ? $tax_query : array(),
        );
    }

    public static function frontend_settings( $settings ) {
        $keep = array(
            'posts_per_page','orderby','order','include_terms','pagination_type','card_layout','fallback_image','field_display_mode','title_tag',
            'enable_popup','popup_trigger','popup_button_text','popup_layout','popup_animation','close_icon','button_icon','icon_position','button_hover_effect','card_hover_effect','image_hover_zoom','load_more_text','load_more_icon','load_more_icon_position',
            'social_display','social_icon_view','social_text_type','social_custom_text','show_social_links','order_social_links',
            'enable_connect','connect_shortcode','connect_text_mode','connect_static_text','connect_custom_pattern',
            'enable_dark_toggle','mobile_filter_scroll','show_department_terms','order_department_terms','show_location_terms','order_location_terms','show_skill_terms','order_skill_terms','show_type_terms','order_type_terms'
        );
        foreach ( WSTSW_Field_Builder::get_fields() as $field ) {
            $key = $field['key'];
            $keep[] = 'show_' . $key;
            $keep[] = 'order_' . $key;
            $keep[] = 'tag_' . $key;
        }
        $out = array();
        foreach ( $keep as $key ) {
            if ( isset( $settings[ $key ] ) ) {
                $out[ $key ] = $settings[ $key ];
            }
        }
        return $out;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $query = new WP_Query( self::build_query_args( $settings ) );
        $uid = 'wstsw-' . $this->get_id();
        $json_settings = esc_attr( wp_json_encode( self::frontend_settings( $settings ) ) );
        ?>
        <div id="<?php echo esc_attr( $uid ); ?>" class="wstsw-wrap <?php echo ( 'yes' === ( $settings['mobile_filter_scroll'] ?? 'yes' ) ) ? 'wstsw-mobile-filter-scroll' : ''; ?>" data-settings="<?php echo $json_settings; ?>" data-load-more-html="<?php echo esc_attr( self::get_load_more_button_inner_html( $settings ) ); ?>" data-page="1" data-max="<?php echo esc_attr( $query->max_num_pages ); ?>" data-pagination="<?php echo esc_attr( $settings['pagination_type'] ); ?>">
            <?php
            $has_toolbar = ( 'yes' === ( $settings['show_filters'] ?? '' ) || 'yes' === ( $settings['show_search'] ?? '' ) || 'yes' === ( $settings['enable_dark_toggle'] ?? '' ) );
            $skeleton_count = max( 1, absint( $settings['posts_per_page'] ?? 8 ) );
            $show_skeleton_pagination = ( (int) $query->max_num_pages > 1 && 'none' !== ( $settings['pagination_type'] ?? 'load_more' ) );
            ?>
            <div class="wstsw-full-skeleton" aria-hidden="true">
                <?php if ( $has_toolbar ) : ?>
                    <div class="wstsw-skeleton-toolbar">
                        <div class="wstsw-skeleton-toolbar-left">
                            <?php if ( 'yes' === ( $settings['show_filters'] ?? '' ) ) : ?>
                                <span class="wstsw-skel-filter"></span><span class="wstsw-skel-filter"></span><span class="wstsw-skel-filter"></span>
                            <?php endif; ?>
                        </div>
                        <div class="wstsw-skeleton-toolbar-right">
                            <?php if ( 'yes' === ( $settings['show_search'] ?? '' ) ) : ?><span class="wstsw-skel-search"></span><?php endif; ?>
                            <?php if ( 'yes' === ( $settings['enable_dark_toggle'] ?? '' ) ) : ?><span class="wstsw-skel-toggle"></span><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="wstsw-skeleton wstsw-grid"><?php for ( $i = 0; $i < $skeleton_count; $i++ ) : ?><span></span><?php endfor; ?></div>
                <?php if ( $show_skeleton_pagination ) : ?><div class="wstsw-skeleton-pagination"><span></span></div><?php endif; ?>
            </div>
            <?php if ( $has_toolbar ) : ?>
                <div class="wstsw-toolbar">
                    <div class="wstsw-toolbar-left">
                        <?php if ( 'yes' === ( $settings['show_filters'] ?? '' ) ) : self::render_filters( $settings ); endif; ?>
                    </div>
                    <div class="wstsw-toolbar-right">
                        <?php if ( 'yes' === ( $settings['show_search'] ?? '' ) ) : ?><span class="wstsw-search-wrap"><span class="wstsw-search-icon" aria-hidden="true"></span><input class="wstsw-search" type="search" placeholder="Search team member..."></span><?php endif; ?>
                        <?php if ( 'yes' === ( $settings['enable_dark_toggle'] ?? '' ) ) : ?><button class="wstsw-dark-toggle" type="button" aria-label="Switch to dark mode" aria-pressed="false"><span class="wstsw-toggle-dark"><span class="wstsw-dark-toggle-icon" aria-hidden="true">☾</span><span class="wstsw-dark-toggle-text">Dark</span></span><span class="wstsw-toggle-light"><span class="wstsw-dark-toggle-icon" aria-hidden="true">☀</span><span class="wstsw-dark-toggle-text">Light</span></span></button><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="wstsw-grid">
                <?php self::render_cards_loop( $query, $settings ); ?>
            </div>
            <div class="wstsw-pagination">
                <?php self::render_pagination( $query, $settings ); ?>
            </div>
        </div>
        <?php
    }

    public static function render_filters( $settings ) {
        $terms = get_terms( array( 'taxonomy'=>'ws_team_department', 'hide_empty'=>true, 'number'=>absint( $settings['filter_limit'] ?? 10 ) ) );
        echo '<div class="wstsw-filters">';
        if ( 'yes' === ( $settings['show_all_filter'] ?? '' ) ) { echo '<button class="wstsw-filter active" data-term="">All</button>'; }
        if ( ! is_wp_error( $terms ) ) foreach ( $terms as $term ) { echo '<button class="wstsw-filter" data-term="' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</button>'; }
        echo '</div>';
    }

    public static function render_cards_loop( $query, $settings ) {
        if ( ! $query->have_posts() ) { echo '<p class="wstsw-empty">No team members found.</p>'; return; }
        while ( $query->have_posts() ) { $query->the_post(); self::render_card( get_the_ID(), $settings ); }
        wp_reset_postdata();
    }

    public static function render_card( $post_id, $settings ) {
        $layout = sanitize_key( $settings['card_layout'] ?? 'top_image' );
        $title_tag = tag_escape( $settings['title_tag'] ?? 'h3' );
        $img = self::get_member_image_url( $post_id, $settings );
        $fields = WSTSW_Field_Builder::get_fields();
        $field_items = array();
        foreach ( $fields as $field ) {
            if ( 'yes' !== ( $settings['show_' . $field['key']] ?? 'yes' ) ) { continue; }
            $value = get_post_meta( $post_id, '_wstsw_' . $field['key'], true );
            if ( '' === trim( wp_strip_all_tags( $value ) ) ) { continue; }
            $field_items[] = array( 'field'=>$field, 'value'=>$value, 'order'=>absint( $settings['order_' . $field['key']] ?? 10 ) );
        }
        self::add_taxonomy_item( $field_items, $post_id, 'ws_team_department', 'department_terms', 'Department', $settings, 'show_department_terms', 'order_department_terms' );
        self::add_taxonomy_item( $field_items, $post_id, 'ws_team_location', 'location_terms', 'Location', $settings, 'show_location_terms', 'order_location_terms' );
        self::add_taxonomy_item( $field_items, $post_id, 'ws_team_skill', 'skill_terms', 'Skills', $settings, 'show_skill_terms', 'order_skill_terms' );
        self::add_taxonomy_item( $field_items, $post_id, 'ws_team_type', 'type_terms', 'Team Type', $settings, 'show_type_terms', 'order_type_terms' );
        usort( $field_items, array( __CLASS__, 'sort_field_items' ) );
        $normal_items = array();
        $social_items = array();
        foreach ( self::get_member_social_links( $post_id ) as $social ) {
            $social_items[] = $social;
        }
        foreach ( $field_items as $item ) {
            if ( self::is_social_or_url_field( $item['field'], $item['value'] ) ) { $social_items[] = $item; }
            else { $normal_items[] = $item; }
        }
        $popup_id = 'wstsw-popup-' . $post_id . '-' . wp_rand( 100, 999 );
        $connect_id = 'wstsw-connect-' . $post_id . '-' . wp_rand( 100, 999 );
        $trigger = $settings['popup_trigger'] ?? 'button';
        if ( 'bg_image' === $layout && 'image' === $trigger ) { $trigger = 'card'; }
        $card_attrs = ( 'card' === $trigger && 'yes' === ( $settings['enable_popup'] ?? '' ) ) ? ' data-wstsw-open="' . esc_attr( $popup_id ) . '" role="button" tabindex="0"' : '';
        ?>
        <article class="wstsw-card wstsw-layout-<?php echo esc_attr( $layout ); ?> wstsw-card-hover-<?php echo esc_attr( $settings['card_hover_effect'] ?? ( $settings['button_hover_effect'] ?? 'lift' ) ); ?> wstsw-btn-hover-<?php echo esc_attr( $settings['button_hover_effect'] ?? 'swipe' ); ?> wstsw-img-zoom-<?php echo ( 'yes' === ( $settings['image_hover_zoom'] ?? '' ) ) ? 'yes' : 'no'; ?>" <?php echo $card_attrs; ?> <?php if ( 'bg_image' === $layout && $img ) echo 'style="background-image:url(' . esc_url( $img ) . ')"'; ?>>
            <?php if ( 'minimal' !== $layout && 'bg_image' !== $layout ) : ?>
                <div class="wstsw-image" <?php echo ( 'image' === $trigger ? 'data-wstsw-open="' . esc_attr( $popup_id ) . '" role="button" tabindex="0"' : '' ); ?>><?php echo self::get_member_image_html( $post_id, $settings ); ?></div>
            <?php endif; ?>
            <div class="wstsw-card-content">
                <<?php echo $title_tag; ?> class="wstsw-title" <?php echo ( 'title' === $trigger ? 'data-wstsw-open="' . esc_attr( $popup_id ) . '" role="button" tabindex="0"' : '' ); ?>><?php echo esc_html( get_the_title( $post_id ) ); ?></<?php echo $title_tag; ?>>
                <div class="wstsw-fields wstsw-fields-<?php echo esc_attr( $settings['field_display_mode'] ?? 'stack' ); ?>">
                    <?php foreach ( $normal_items as $item ) :
                        $tag = tag_escape( $settings['tag_' . $item['field']['key']] ?? 'div' );
                        echo '<' . $tag . ' class="wstsw-field wstsw-field-' . esc_attr( $item['field']['key'] ) . '">' . self::render_field_value( $item['field'], $item['value'], $settings ) . '</' . $tag . '>';
                    endforeach; ?>
                    <?php if ( 'yes' === ( $settings['show_social_links'] ?? 'yes' ) && $social_items ) : ?>
                        <div class="wstsw-socials" style="order:<?php echo esc_attr( absint( $settings['order_social_links'] ?? 50 ) ); ?>">
                            <?php foreach ( $social_items as $item ) { echo self::render_field_value( $item['field'], $item['value'], $settings ); } ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="wstsw-actions">
                    <?php if ( 'yes' === ( $settings['enable_popup'] ?? '' ) && 'button' === $trigger ) : ?><button type="button" class="wstsw-btn" data-wstsw-open="<?php echo esc_attr( $popup_id ); ?>"><?php self::render_button_icon( $settings, 'before' ); ?><span><?php echo esc_html( $settings['popup_button_text'] ?? 'View Profile' ); ?></span><?php self::render_button_icon( $settings, 'after' ); ?></button><?php endif; ?>
                    <?php if ( 'yes' === ( $settings['enable_connect'] ?? '' ) ) : ?><button type="button" class="wstsw-btn wstsw-connect-btn" data-wstsw-open="<?php echo esc_attr( $connect_id ); ?>"><?php echo esc_html( self::connect_text( $post_id, $settings ) ); ?></button><?php endif; ?>
                </div>
            </div>
            <?php self::render_detail_popup( $post_id, $settings, $popup_id, $field_items ); ?>
            <?php self::render_connect_popup( $post_id, $settings, $connect_id ); ?>
        </article>
        <?php
    }


    public static function sort_field_items( $a, $b ) {
        if ( $a['order'] == $b['order'] ) {
            return 0;
        }
        return ( $a['order'] < $b['order'] ) ? -1 : 1;
    }


    public static function add_taxonomy_item( &$field_items, $post_id, $taxonomy, $key, $label, $settings, $show_key, $order_key ) {
        if ( 'yes' !== ( $settings[ $show_key ] ?? '' ) ) { return; }
        $terms = get_the_terms( $post_id, $taxonomy );
        if ( empty( $terms ) || is_wp_error( $terms ) ) { return; }
        $names = wp_list_pluck( $terms, 'name' );
        $field_items[] = array(
            'field' => array( 'key'=>$key, 'label'=>$label, 'type'=>'taxonomy' ),
            'value' => implode( ', ', array_map( 'sanitize_text_field', $names ) ),
            'order' => absint( $settings[ $order_key ] ?? 10 ),
        );
    }

    public static function render_button_icon( $settings, $pos ) {
        if ( ( $settings['icon_position'] ?? 'before' ) !== $pos ) { return; }
        if ( ! empty( $settings['button_icon']['value'] ) ) { echo '<span class="wstsw-btn-icon">'; Icons_Manager::render_icon( $settings['button_icon'], array( 'aria-hidden'=>'true' ) ); echo '</span>'; return; }
    }

    public static function svg_allowed() {
        return array( 'svg'=>array('xmlns'=>true,'width'=>true,'height'=>true,'viewBox'=>true,'fill'=>true,'stroke'=>true,'class'=>true), 'path'=>array('d'=>true,'fill'=>true,'stroke'=>true,'stroke-width'=>true), 'circle'=>array('cx'=>true,'cy'=>true,'r'=>true,'fill'=>true,'stroke'=>true), 'g'=>array('fill'=>true,'stroke'=>true) );
    }

    public static function get_member_image_url( $post_id, $settings ) {
        $img = get_the_post_thumbnail_url( $post_id, 'large' );
        if ( ! $img && ! empty( $settings['fallback_image']['url'] ) ) {
            $img = esc_url( $settings['fallback_image']['url'] );
        }
        return $img;
    }

    public static function get_member_image_html( $post_id, $settings ) {
        $img = self::get_member_image_url( $post_id, $settings );
        if ( ! $img ) { return ''; }
        return '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( get_the_title( $post_id ) ) . '" loading="lazy">';
    }

    public static function get_member_social_links( $post_id ) {
        $rows = get_post_meta( $post_id, '_wstsw_social_links', true );
        $rows = is_array( $rows ) ? $rows : array();
        $items = array();
        foreach ( $rows as $row ) {
            $platform = sanitize_key( $row['platform'] ?? 'website' );
            $url = esc_url( $row['url'] ?? '' );
            if ( ! $url ) { continue; }
            $items[] = array(
                'field' => array( 'key' => $platform, 'label' => self::social_label( $platform ), 'type' => 'social' ),
                'value' => $url,
                'order' => 50,
            );
        }
        return $items;
    }

    public static function social_label( $key ) {
        $labels = array(
            'facebook'=>'Facebook', 'instagram'=>'Instagram', 'linkedin'=>'LinkedIn', 'x'=>'X', 'twitter'=>'Twitter',
            'youtube'=>'YouTube', 'whatsapp'=>'WhatsApp', 'github'=>'GitHub', 'dribbble'=>'Dribbble', 'behance'=>'Behance',
            'website'=>'Website', 'custom'=>'External Link'
        );
        return $labels[ strtolower( $key ) ] ?? 'Social Link';
    }

    public static function is_social_or_url_field( $field, $value ) {
        $key = strtolower( $field['key'] ?? '' );
        $type = strtolower( $field['type'] ?? '' );
        $social_keys = array( 'facebook', 'linkedin', 'instagram', 'twitter', 'x', 'youtube', 'dribbble', 'behance', 'github', 'website', 'whatsapp' );
        if ( 'social' === $type || 'url' === $type || in_array( $key, $social_keys, true ) ) { return true; }
        return ( is_string( $value ) && preg_match( '#^https?://#i', trim( $value ) ) );
    }

    public static function default_social_icon( $key ) {
        $key = strtolower( $key );
        $map = array(
            'facebook'  => array( 'value'=>'fab fa-facebook-f', 'library'=>'fa-brands' ),
            'linkedin'  => array( 'value'=>'fab fa-linkedin-in', 'library'=>'fa-brands' ),
            'instagram' => array( 'value'=>'fab fa-instagram', 'library'=>'fa-brands' ),
            'twitter'   => array( 'value'=>'fab fa-twitter', 'library'=>'fa-brands' ),
            'x'         => array( 'value'=>'fab fa-x-twitter', 'library'=>'fa-brands' ),
            'youtube'   => array( 'value'=>'fab fa-youtube', 'library'=>'fa-brands' ),
            'dribbble'  => array( 'value'=>'fab fa-dribbble', 'library'=>'fa-brands' ),
            'behance'   => array( 'value'=>'fab fa-behance', 'library'=>'fa-brands' ),
            'github'    => array( 'value'=>'fab fa-github', 'library'=>'fa-brands' ),
            'whatsapp'  => array( 'value'=>'fab fa-whatsapp', 'library'=>'fa-brands' ),
            'website'   => array( 'value'=>'fas fa-globe', 'library'=>'fa-solid' ),
        );
        return $map[ $key ] ?? array( 'value'=>'fas fa-link', 'library'=>'fa-solid' );
    }

    public static function render_field_value( $field, $value, $settings ) {
        if ( self::is_social_or_url_field( $field, $value ) ) {
            $url = esc_url( trim( $value ) );
            if ( ! $url ) { return ''; }
            $view = sanitize_key( $settings['social_icon_view'] ?? 'default' );
            $class = 'wstsw-social-link wstsw-social-' . $view;
            if ( 'text' === ( $settings['social_display'] ?? 'icon' ) ) {
                $label = ( 'custom' === ( $settings['social_text_type'] ?? 'field_label' ) ) ? ( $settings['social_custom_text'] ?? 'View Link' ) : ( $field['label'] ?? 'View Link' );
                return '<a class="' . esc_attr( $class ) . '" href="' . $url . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a>';
            }
            $icon = self::default_social_icon( $field['key'] ?? '' );
            ob_start();
            if ( class_exists( '\\Elementor\\Icons_Manager' ) ) { Icons_Manager::render_icon( $icon, array( 'aria-hidden'=>'true' ) ); }
            $icon_html = ob_get_clean();
            if ( ! $icon_html ) { $icon_html = '<i class="' . esc_attr( $icon['value'] ?? 'fas fa-link' ) . '" aria-hidden="true"></i>'; }
            return '<a class="' . esc_attr( $class ) . '" href="' . $url . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $field['label'] ?? 'Social Link' ) . '">' . $icon_html . '</a>';
        }
        return wp_kses_post( make_clickable( $value ) );
    }

    public static function render_detail_popup( $post_id, $settings, $popup_id, $field_items ) {
        if ( 'yes' !== ( $settings['enable_popup'] ?? '' ) ) { return; }
        $img = self::get_member_image_html( $post_id, $settings );
        ?>
        <?php $layout = sanitize_key( $settings['popup_layout'] ?? 'left_image' ); ?>
        <div id="<?php echo esc_attr( $popup_id ); ?>" class="wstsw-modal" aria-hidden="true">
            <div class="wstsw-modal-overlay" data-wstsw-close></div>
            <div class="wstsw-modal-box wstsw-popup-<?php echo esc_attr( $layout ); ?> wstsw-modal-anim-<?php echo esc_attr( $settings['popup_animation'] ?? 'fade_slide' ); ?>" role="dialog" aria-modal="true">
                <button class="wstsw-close" data-wstsw-close><?php Icons_Manager::render_icon( $settings['close_icon'] ?? array('value'=>'fas fa-times','library'=>'fa-solid'), array( 'aria-hidden'=>'true' ) ); ?></button>
                <div class="wstsw-modal-body">
                    <?php if ( 'top_image_full' === $layout ) : ?>
                        <div class="wstsw-popup-image wstsw-popup-image-top"><?php echo $img; ?></div>
                        <div class="wstsw-popup-content wstsw-popup-content-full"><h2><?php echo esc_html( get_the_title( $post_id ) ); ?></h2><?php foreach ( $field_items as $item ) echo '<div class="wstsw-popup-field"><strong>' . esc_html( $item['field']['label'] ) . ':</strong> ' . self::render_field_value( $item['field'], $item['value'], $settings ) . '</div>'; ?><div class="wstsw-main-content"><?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) ); ?></div></div>
                    <?php elseif ( 'left_image_full' === $layout ) : ?>
                        <div class="wstsw-popup-intro"><div class="wstsw-popup-image"><?php echo $img; ?></div><div class="wstsw-popup-content"><h2><?php echo esc_html( get_the_title( $post_id ) ); ?></h2><?php foreach ( $field_items as $item ) echo '<div class="wstsw-popup-field"><strong>' . esc_html( $item['field']['label'] ) . ':</strong> ' . self::render_field_value( $item['field'], $item['value'], $settings ) . '</div>'; ?></div></div>
                        <div class="wstsw-main-content wstsw-main-content-below"><?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) ); ?></div>
                    <?php else : ?>
                        <div class="wstsw-popup-image"><?php echo $img; ?></div>
                        <div class="wstsw-popup-content"><h2><?php echo esc_html( get_the_title( $post_id ) ); ?></h2><?php foreach ( $field_items as $item ) echo '<div class="wstsw-popup-field"><strong>' . esc_html( $item['field']['label'] ) . ':</strong> ' . self::render_field_value( $item['field'], $item['value'], $settings ) . '</div>'; ?><div class="wstsw-main-content"><?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) ); ?></div></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }

    public static function connect_text( $post_id, $settings ) {
        $full = get_the_title( $post_id ); $parts = preg_split( '/\s+/', trim( $full ) ); $first = $parts[0] ?? $full; $last = count( $parts ) > 1 ? end( $parts ) : $first;
        switch ( $settings['connect_text_mode'] ?? 'static' ) {
            case 'first': return 'Connect with ' . $first;
            case 'last': return 'Connect with ' . $last;
            case 'full': return 'Connect with ' . $full;
            case 'custom': return str_replace( array('{first_name}','{last_name}','{full_name}'), array($first,$last,$full), $settings['connect_custom_pattern'] ?? 'Connect with {first_name}' );
            default: return $settings['connect_static_text'] ?? 'Connect Now';
        }
    }

    public static function render_connect_popup( $post_id, $settings, $connect_id ) {
        if ( 'yes' !== ( $settings['enable_connect'] ?? '' ) ) { return; }
        ?>
        <div id="<?php echo esc_attr( $connect_id ); ?>" class="wstsw-modal wstsw-connect-modal" aria-hidden="true">
            <div class="wstsw-modal-overlay" data-wstsw-close></div>
            <div class="wstsw-modal-box" role="dialog" aria-modal="true">
                <button class="wstsw-close" data-wstsw-close><?php Icons_Manager::render_icon( $settings['close_icon'] ?? array('value'=>'fas fa-times','library'=>'fa-solid'), array( 'aria-hidden'=>'true' ) ); ?></button>
                <div class="wstsw-modal-body"><h3><?php echo esc_html( self::connect_text( $post_id, $settings ) ); ?></h3><?php echo do_shortcode( wp_kses_post( $settings['connect_shortcode'] ?? '' ) ); ?></div>
            </div>
        </div>
        <?php
    }

    public static function render_pagination( $query, $settings ) {
        $max = (int) $query->max_num_pages;
        $type = $settings['pagination_type'] ?? 'load_more';
        if ( $max <= 1 || 'none' === $type ) { return; }
        if ( in_array( $type, array( 'numbers', 'arrows_numbers', 'prev_next_numbers', 'first_last_arrows_numbers' ), true ) ) {
            echo self::pagination_markup( 1, $max, $type );
            return;
        }
        echo self::render_load_more_button( $settings );
    }

    public static function get_load_more_button_inner_html( $settings ) {
        $text = esc_html( $settings['load_more_text'] ?? 'Load More' );
        $icon_html = '';
        if ( ! empty( $settings['load_more_icon']['value'] ) && class_exists( '\Elementor\Icons_Manager' ) ) {
            ob_start();
            Icons_Manager::render_icon( $settings['load_more_icon'], array( 'aria-hidden'=>'true' ) );
            $icon_html = '<span class="wstsw-load-more-icon">' . ob_get_clean() . '</span>';
        }
        $text_html = '<span class="wstsw-load-more-text">' . $text . '</span>';
        return ( ( $settings['load_more_icon_position'] ?? 'after' ) === 'before' ) ? $icon_html . $text_html : $text_html . $icon_html;
    }

    public static function render_load_more_button( $settings ) {
        return '<button class="wstsw-load-more" type="button">' . self::get_load_more_button_inner_html( $settings ) . '</button>';
    }

    public static function pagination_markup( $page, $max, $type ) {
        $page = max( 1, min( (int) $page, (int) $max ) );
        $html = '';
        if ( 'first_last_arrows_numbers' === $type ) {
            $html .= '<button class="wstsw-page wstsw-first" data-page="1" ' . disabled( 1, $page, false ) . '>First</button>';
        }
        if ( in_array( $type, array( 'arrows_numbers', 'first_last_arrows_numbers' ), true ) ) {
            $html .= '<button class="wstsw-page wstsw-prev" data-page="' . esc_attr( max( 1, $page - 1 ) ) . '" ' . disabled( 1, $page, false ) . '>&larr;</button>';
        }
        if ( in_array( $type, array( 'prev_next_numbers' ), true ) ) {
            $html .= '<button class="wstsw-page wstsw-prev" data-page="' . esc_attr( max( 1, $page - 1 ) ) . '" ' . disabled( 1, $page, false ) . '>Prev</button>';
        }
        for ( $i = 1; $i <= $max; $i++ ) {
            $html .= '<button class="wstsw-page ' . ( $page === $i ? 'active' : '' ) . '" data-page="' . esc_attr( $i ) . '">' . esc_html( $i ) . '</button>';
        }
        if ( in_array( $type, array( 'arrows_numbers', 'first_last_arrows_numbers' ), true ) ) {
            $html .= '<button class="wstsw-page wstsw-next" data-page="' . esc_attr( min( $max, $page + 1 ) ) . '" ' . disabled( $max, $page, false ) . '>&rarr;</button>';
        }
        if ( in_array( $type, array( 'prev_next_numbers' ), true ) ) {
            $html .= '<button class="wstsw-page wstsw-next" data-page="' . esc_attr( min( $max, $page + 1 ) ) . '" ' . disabled( $max, $page, false ) . '>Next</button>';
        }
        if ( 'first_last_arrows_numbers' === $type ) {
            $html .= '<button class="wstsw-page wstsw-last" data-page="' . esc_attr( $max ) . '" ' . disabled( $max, $page, false ) . '>Last</button>';
        }
        return $html;
    }
}
