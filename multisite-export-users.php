<?php
/*
Plugin Name: Multisite Export Users
Plugin URI: http://www.flynsarmy.com
Description: Export users to a CSV file
Version: 1.0
Author: Flynsarmy
Author URI: http://www.flynsarmy.com
License: GPL2
*/
/*  Copyright 2013  Flyn San  (email : flynsarmy@gmail.com)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

/*
Changelog

2013-02-14: 1.0
	* First public version
*/
if ( function_exists('is_multisite') && is_multisite() )
	add_action( 'network_admin_menu', function() {
        add_submenu_page( 'settings.php', 'Export Users', 'Export Users', 'activate_plugins', 'MultisiteExportUsers', 'multisite_export_users_page' );
    });

add_action('admin_menu', function() {
    add_users_page('Export Users', 'Export Users', 'activate_plugins', 'MultisiteExportUsers', 'multisite_export_users_page');
});

add_action('wp_ajax_meu_export2', function () {
    require __DIR__ . '/csv.php';
});

function multisite_export_users_page()
{
	?>
	<p><a href="<?= admin_url('admin-ajax.php?action=meu_export2') ?>">Download users CSV</a></p>
	<?php
}


