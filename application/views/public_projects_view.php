<?php $modules_public = isset($modules_public) ? $modules_public : array(); ?>
<h4><i class="fa fa-group"></i> <?php echo $this->lang->line('gp_public_projects'); ?></h4>
<table class="table table-hover table-condensed">
    <thead>
    <tr>
        <th><?php echo $this->lang->line('gp_client'); ?></th>
        <th><?php echo $this->lang->line('gp_project'); ?></th>
        <th><?php echo $this->lang->line('gp_crs'); ?></th>
        <th><?php echo $this->lang->line('gp_description'); ?></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ((array)$projects_public as $projects_item): ?>
        <tr>
            <td><?php echo html_escape($projects_item['client']); ?></td>
            <td><a target="_self" href="<?php echo site_url($this->config->item('web_client_url').$projects_item['name']) . '?public=on'; ?>"><?php echo html_escape($projects_item['display_name']); ?></a></td>
            <td><?php echo $projects_item['crs']; ?></td>
            <td><?php echo html_escape($projects_item['description']); ?></td>
        </tr>
    <?php endforeach; ?>
    <?php foreach ($modules_public as $module_item): ?>
        <tr>
            <td><?php echo html_escape($module_item['client_display_name']); ?></td>
            <td>
                <a target="_self" href="<?php echo site_url(array('modules', $module_item['name'], $module_item['start'], $module_item['client_name'])); ?>">
                    <?php echo html_escape(empty($module_item['display_name']) ? $module_item['name'] : $module_item['display_name']); ?>
                </a>
            </td>
            <td></td>
            <td><?php echo html_escape($module_item['description']); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
