
<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}


$iha_orthodox_resources_date = getdate();
$iha_orthodox_resources_str_date = $iha_orthodox_resources_date['mon'] . "/" . $iha_orthodox_resources_date['mday'] . "/" . $iha_orthodox_resources_date['year'];
$iha_orthodox_resources_dp_date = $iha_orthodox_resources_date['year'] . "-" . $iha_orthodox_resources_date['mon'] . "-" . $iha_orthodox_resources_date['mday'];


$iha_orthodox_resources_cal_atts = array(
    'id'		    => iha_orthodox_resources_validate_var_string($attributes['id'], 'iha-dc-' . rand(0, 100)),
    'height'		=> iha_orthodox_resources_validate_var_string($attributes['height'], 'auto'),
);


if ( iha_orthodox_resources_is_editor() ) {
}

?>
<div
    id="<?php echo $iha_orthodox_resources_cal_id; ?>"
    <?php echo get_block_wrapper_attributes(); ?>
    data-wp-interactive="orthores/daily-calendar"
    <?php echo wp_interactivity_data_wp_context( $iha_orthodox_resources_context ); ?>
>
    <div
        class="ordc-info"
        data-wp-watch="callbacks.fetchCalendarInfo"
    >
        <div class="ordc-info-container">
            <div
                class="ordc-info-loading loading"
                data-wp-bind--hidden="!context.content.isLoading"
                data-wp-text="state.loadingText"
            ></div>
            <div
                class="ordc-info-error error"
                data-wp-bind--hidden="!state.hasError"
                data-wp-text="state.errorHtml"
            ></div>
            <div
                class="ordc-info-content content"
                data-wp-html="context.content.contentHtml"
                data-wp-bind--hidden="<?php echo iha_orthodox_resources_is_editor() ? "false" : "!state.showContent"; ?>"
                data-wp-on--click="actions.handleLinkClick"
            >List</div>
        </div>
    </div>
</div>