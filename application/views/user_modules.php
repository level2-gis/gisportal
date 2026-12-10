<?php
$CI =& get_instance();
$csrf_field = $CI->config->item('csrf_protection')
	? '<input type="hidden" name="' . html_escape($CI->security->get_csrf_token_name()) . '" value="' . html_escape($CI->security->get_csrf_hash()) . '" />'
	: '';
?>
<h4><?php echo $modules_heading; ?></h4>
<table class="table table-hover table-condensed">
	<thead>
	<tr>
		<th><?php echo lang('gp_module'); ?></th>
		<th><?php echo lang('gp_client'); ?></th>
		<th><?php echo lang('gp_role'); ?></th>
		<th><?php echo lang('gp_valid_to'); ?></th>
		<th></th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($modules as $item) : ?>
		<?php
		$is_request = !empty($item['request_access_url']);
		$is_disabled = !empty($item['disabled']);
		?>
		<tr<?php echo $is_disabled ? ' class="text-muted"' : ''; ?>>
			<td>
				<?php if (!$is_request && !$is_disabled) : ?>
				<a href="<?php echo module_url($item['name'], $item['start'], $item['client_name']); ?>">
					<?php echo html_escape(empty($item['display_name']) ? $item['name'] : $item['display_name']); ?>
				</a>
				<?php else : ?>
					<?php echo html_escape(empty($item['display_name']) ? $item['name'] : $item['display_name']); ?>
				<?php endif; ?>
			</td>
			<td><?php echo html_escape($item['client_display_name']); ?></td>
			<td>
				<?php if (!$is_request) : ?>
					<?php echo html_escape(empty($item['role_display_name']) ? $item['role_name'] : $item['role_display_name']); ?>
					<?php if ($is_disabled) : ?>
						<span class="label label-default"><?php echo lang('gp_module_disabled'); ?></span>
					<?php endif; ?>
				<?php else : ?>
					<a href="<?php echo html_escape($item['request_access_url']); ?>" class="btn btn-xs btn-info"><?php echo lang('gp_module_enable'); ?></a>
				<?php endif; ?>
			</td>
			<td><?php echo html_escape($item['validto'] ?? ''); ?></td>
			<td class="text-right">
				<?php if ($is_disabled) : ?>
					<form method="post" class="form-inline" style="display:inline" action="<?php echo html_escape(module_switch_url('enable', $item['name'], $item['client_name'])); ?>">
											<?php echo $csrf_field; ?>
						<button type="submit" class="btn btn-xs btn-success"><?php echo lang('gp_module_enable'); ?></button>
					</form>
				<?php elseif (!$is_request && !empty($item['user_role_id'])) : ?>
					<form method="post" class="form-inline" style="display:inline" action="<?php echo html_escape(module_switch_url('disable', $item['name'], $item['client_name'])); ?>"
						  onsubmit="return confirm(<?php echo html_escape(json_encode(lang('gp_module_disable_confirm'))); ?>);">
						  						<?php echo $csrf_field; ?>
						<button type="submit" class="btn btn-xs btn-default"><?php echo lang('gp_module_disable'); ?></button>
					</form>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table>
