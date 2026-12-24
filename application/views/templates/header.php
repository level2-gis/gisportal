<?php
$color = $this->config->item('main_color') == null ? '#28377a' : $this->config->item('main_color');
?>
<!DOCTYPE html>
<html lang="sl">

<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="robots" content="noindex, nofollow">

	<title><?php echo $title; ?> | <?php echo $this->config->item('site_title'); ?></title>
	<!--link the bootstrap css file-->
	<link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap.min.css"); ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap-table.min.css"); ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap-table-reorder-rows.css"); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/font-awesome.min.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/css/1-col-portfolio.css?v=20250830"); ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/css/site.css?v=20260719"); ?>">

	<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
	<link rel="manifest" href="/site.webmanifest">
	<link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#da532c">
	<meta name="theme-color" content="#ffffff">

	<style>
		:root {
			--main-color: <?php echo $color ?>;
			--light-color: <?php echo $color ?>4d;
		}
		/*does not work on Firefox and MS browsers*/
		input[type="search"]::-webkit-search-cancel-button {
			-webkit-appearance: searchfield-cancel-button;
		}
	</style>

	<script type="text/javascript" src="<?php echo base_url("assets/js/jquery.js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/jquery.tablednd.min.js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/bootstrap.min.js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/bootstrap-filestyle.min.js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/bootstrap3-typeahead.min.js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/bootbox.all.min.js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/bootstrap-table.min.js"); ?>"></script>
	<script type="text/javascript"
			src="<?php echo base_url("assets/js/bootstrap-table-reorder-rows.min.js"); ?>"></script>
	<script type="text/javascript"
			src="<?php echo base_url("assets/js/locale/bootstrap-table-" . $lang . ".js"); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url("assets/js/gisportal_common.js?v=20261224a"); ?>"></script>
	<script type="text/javascript">

		$(function () {
			var hash = window.location.hash;
			hash && $('ul.nav a[href="' + hash + '"]').tab('show');

			$('.nav-tabs a').click(function (e) {
				$(this).tab('show');
				var scrollmem = $('body').scrollTop() || $('html').scrollTop();
				window.location.hash = this.hash;
				$('html,body').scrollTop(scrollmem);
			});
		});

		var GP = {
			name: '<?php echo lang('gp_name'); ?>',
			displayName: '<?php echo lang('gp_display_name'); ?>',
			action: '<?php echo lang('gp_action'); ?>',
			group: '<?php echo lang('gp_group'); ?>',
			menuGroup: '<?php echo lang('gp_sub_group'); ?>',
			clientRequired: '<?php echo lang('gp_client_required'); ?>',
			userRequired: '<?php echo lang('gp_user_required'); ?>',
			layerRequired: '<?php echo lang('gp_layer_required'); ?>',
			noFile: '<?php echo lang('gp_no_file'); ?>',
			onlyQgs: '<?php echo lang('gp_only_qgs'); ?>',
			differentProjects: '<?php echo lang('gp_diff_proj'); ?>',
			project: '<?php echo lang('gp_project'); ?>',
			delete: '<?php echo lang('gp_delete'); ?>',
			deleteProject: '<?php echo lang('gp_del_proj'); ?>',
			deleteProjectFiles: '<?php echo lang('gp_del_proj_files'); ?>',
			deleteRole: '<?php echo lang('gp_del_role'); ?>',
			deleteAllRoles: '<?php echo lang('gp_del_all_roles'); ?>',
			deleteGeneral: '<?php echo lang('gp_del_general'); ?>',
			deleteLayerGroup: '<?php echo lang('gp_del_layer_group'); ?>',
			selectNewRole: '<?php echo lang('gp_select_new_role'); ?>',
			stopService: '<?php echo lang('gp_stop_service'); ?>',
			publishPublicService: '<?php echo lang('gp_publish_public_service'); ?>',
			publishPrivateService: '<?php echo lang('gp_publish_private_service'); ?>',
			selectGroup: '<?php echo lang('gp_select_group'); ?>',
			selectTemplate: '<?php echo lang('gp_select_template'); ?>',
			copyTitle: '<?php echo lang('gp_copy_title'); ?>',
			copyMsg: '<?php echo lang('gp_copy_msg'); ?>',
			addGroupTitle: '<?php echo lang('gp_add_group_title'); ?>',
			addGroupMsg: '<?php echo lang('gp_add_group_msg'); ?>',
			adminFullName: '<?php echo lang('gp_admin_full_name'); ?>',
			adminAdd: '<?php echo lang('gp_admin_add'); ?>',
			adminAddMsg: '<?php echo lang('gp_admin_add_msg'); ?>',
			adminRemove: '<?php echo lang('gp_admin_remove'); ?>',
			fileToBig: '<?php echo lang('gp_file_to_big'); ?>',
			areaRestrict: '<?php echo lang('gp_area_restrict'); ?>',
			areaNoRestrict: '<?php echo lang('gp_area_no_restrict'); ?>',
			areaRestrictMissing: '<?php echo lang('gp_area_restrict_missing'); ?>',
			editAccess: '<?php echo lang('gp_edit_access'); ?>',
			clearValidTo: '<?php echo lang('gp_clear_validto'); ?>',
			extendValidTo: '<?php echo lang('gp_extend_validto'); ?>',
			customValidTo: '<?php echo lang('gp_custom_validto'); ?>',
			noExtension: '<?php echo lang('gp_no_extension'); ?>',
			extend30Days: '<?php echo lang('gp_extend_30_days'); ?>',
			extend90Days: '<?php echo lang('gp_extend_90_days'); ?>',
			extend365Days: '<?php echo lang('gp_extend_365_days'); ?>',
			isPaid: '<?php echo lang('gp_is_paid'); ?>',
			customerRef: '<?php echo lang('gp_customer_ref'); ?>',
			saveText: '<?php echo lang('gp_save'); ?>',
			returnText: '<?php echo lang('gp_return'); ?>',
			invalidExtendDays: '<?php echo lang('gp_invalid_extend_days'); ?>',
			invalidValidToDate: '<?php echo lang('gp_invalid_validto_date'); ?>'
		};

		//other stuff, not language strings
		GP.settings = {};
		GP.settings.siteUrl = '<?php echo site_url(); ?>';
		GP.settings.maxSearchResults = '20';  //max items, also possible value 'all'
		GP.settings.csrfEnabled = <?php echo $this->config->item('csrf_protection') ? 'true' : 'false'; ?>;
		GP.settings.csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';
		GP.settings.csrfTokenHash = '<?php echo $this->security->get_csrf_hash(); ?>';

	</script>
</head>
<body>
