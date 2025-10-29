<?php
/**
 * @version		$Id: modules.php 10822 2008-08-27 17:16:00Z tcp $
 * @package		Joomla
 * @copyright	Copyright (C) 2005 - 2007 Open Source Matters. All rights reserved.
 * @license		GNU/GPL, see LICENSE.php
 * Joomla! is free software. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 * See COPYRIGHT.php for copyright notices and details.
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

/**
 * This is a file to add template specific chrome to module rendering.  To use it you would
 * set the style attribute for the given module(s) include in your template to use the style
 * for each given modChrome function.
 *
 * eg.  To render a module mod_test in the sliders style, you would use the following include:
 * <jdoc:include type="module" name="test" style="slider" />
 *
 * This gives template designers ultimate control over how modules are rendered.
 *
 * NOTICE: All chrome wrapping methods should be named: modChrome_{STYLE} and take the same
 * two arguments.
 */

/*
 * Module chrome that allows for rounded corners by wrapping in nested div tags
 */


function modChrome_jmmodule($module, &$params, &$attribs) {
 
?>
<div class="jm-module <?php echo $params->get('moduleclass_sfx'); ?>" id="Mod<?php echo $module->id; ?>">  
	<?php if ($module->showtitle != 0): ?>
		<h3 class="jm-title"><?php echo $module->title; ?></h3>
	<?php endif; ?>
    <div class="jm-module-content clearfix">
        <?php echo $module->content; ?>
    </div>        	
</div>
<?php 
}

function modChrome_jmxhtmlmod($module, &$params, &$attribs)
{ 
?>
<div class="jm-moduletable <?php echo $params->get('moduleclass_sfx'); ?> clearfix" id="Mod<?php echo $module->id; ?>">
	<?php if ($module->showtitle != 0) : ?>
    	<h3 class="jm-mod-title"><?php echo $module->title; ?></h3>
    <?php endif; ?>            
    <div class="jm-mod-content clearfix">
        <?php echo $module->content; ?>
    </div>    
</div>
<?php
}
?>
