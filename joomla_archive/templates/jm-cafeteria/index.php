<?php

/*--------------------------------------------------------------
# Copyright (C) joomla-monster.com
# License: http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 only
# Website: http://www.joomla-monster.com
# Support: info@joomla-monster.com
---------------------------------------------------------------*/

defined('_JEXEC') or die;
// including base setup file

include_once (JPATH_ROOT."/templates/".$this->template.'/lib/php/dj_setup.php');
?>
<?php if ($this->direction == 'rtl') { ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<?php } else { ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<?php } ?>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $this->language; ?>" lang="<?php echo $this->language; ?>" dir="<?php echo $direction; ?>" >
<head>
	<jdoc:include type="head" />
	<?php
 	// including template header files
	include_once (JPATH_ROOT."/templates/".$this->template.'/lib/php/dj_head.php');
	?>
	<style type="text/css">	
	<!--
	<?php require(JPATH_ROOT."/templates/".$this->template.'/css/style_custom.php'); ?>
	-->
	</style>
</head>
<body>
<div id="jm-allpage" style="<?php if(!$fontswitcher) { ?>font-size: <?php echo $fontsize; ?>px; <?php } echo "font-family: ".$fontname.";" ?>">
	<div id="jm-top" <?php echo 'style="height: '.$top_page_height.'"'; ?>>
		<div id="jm-top-mods" class="clearfix <?php echo $nodjmenu; ?>" style="width: <?php echo $page_width; ?>;">
			<?php if (($logo != null) || ($templateparams->get('sitetitle')) || ($sitedescription != null)): ?>
			<div id="jm-logo-sitedesc">
				<?php if (($logo != null) || ($templateparams->get('sitetitle'))) : ?>
				<h1 id="jm-logo">
			        <a href="<?php echo JURI::base(); ?>" onfocus="blur()" >
			        	<?php if ($logo != null ) : ?>
			        		<img src="<?php echo JURI::base(); ?>/<?php echo htmlspecialchars($logo); ?>" alt="<?php echo htmlspecialchars($templateparams->get('sitetitle'));?>" border="0" />
			        	<?php else : ?>
			        		<?php echo htmlspecialchars($templateparams->get('sitetitle'));?>
			        	<?php endif; ?>
			        </a>
			    </h1>
			    <?php endif; ?>	
			    <?php if ($sitedescription != null) : ?>
				<div id="jm-sitedesc">
					<?php echo htmlspecialchars($templateparams->get('sitedescription')); ?>
				</div>
				<?php endif; ?>
		    </div>
		    <?php endif; ?>
			<?php if($this->countModules('position-0')) : ?>
			<div id="jm-search">
				<jdoc:include type="modules" name="position-0" style="raw"/>
			</div>
			<?php endif; ?>
			<?php if($this->countModules('slogan')) : ?>
			<div id="jm-slogan">
				<jdoc:include type="modules" name="slogan" style="raw"/>
			</div>
			<?php endif; ?>
		</div>
		<?php if($this->countModules('dj-menu-top')) : ?>
		<div id="jm-topmenu-top">
			<div id="jm-topmenu-bot">
				<div id="jm-topmenu-in">
					<div id="jm-topmenu-wrap" class="clearfix" style="width: <?php echo $page_width; ?>;">
						<div id="jm-topmenu">
							<jdoc:include type="modules" name="dj-menu-top" style="raw"/>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php endif; ?>
	</div>
	<?php if($this->countModules('header')) : ?>
	<div id="jm-header" style="width: <?php echo $page_width; ?>;">
		<jdoc:include type="modules" name="header" style="jmmodule"/>
	</div>
	<div class="jm-header-separator"></div>
	<?php endif; ?>
	<?php if($this->countModules('middle')) : ?>
	<div id="jm-middle-shadow">
		<div id="jm-middle-bg">
			<div id="jm-middle-border">
				<div id="jm-middle" class="clearfix" style="width: <?php echo $page_width; ?>;">
					<?php echo DJModuleHelper::renderModules('middle','jmmodule',2); ?>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>
	<div id="jm-main" class="<?php echo $currentScheme; ?>" style="width: <?php echo $page_width; ?>;">
		<?php if ($this->countModules('breadcrumbsload') || ($fontswitcher)) : ?>
		<div id="jm-pathway-font-switcher" class="clearfix">
			<?php if ($this->countModules('breadcrumbsload')) : ?>
		    <div id="jm-pathway">
		    	<jdoc:include type="modules" name="breadcrumbsload" style="xhtml"/>
		    </div>
		    <?php endif; ?> 
		   	<?php if($fontswitcher) : ?>
			<div id="jm-font-switcher">
				<a href="index.php" class="texttoggler" rel="smallview" title="small size"><img src="<?php echo $jm_path; ?>/images/smaller.png" alt="Smaller" /></a>
				<a href="index.php" class="texttoggler" rel="normalview" title="normal size"><img src="<?php echo $jm_path; ?>/images/default.png" alt="Default" /></a>
				<a href="index.php" class="texttoggler" rel="largeview" title="large size"><img src="<?php echo $jm_path; ?>/images/larger.png" alt="Larger" /></a>
				<script type="text/javascript">
				//documenttextsizer.setup("shared_css_class_of_toggler_controls")
				documenttextsizer.setup("texttoggler")
				</script>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?> 
		<div id="jm-main-in" class="clearfix">
	    	<?php 
	        if (!is_array($schemeOutput)) {
	        	echo '<p align="center"><b>Wrong SCHEME OPTION. Please, set valid scheme name<b></p>';
	        } else {
	        	$i = 1;
	            foreach ($schemeOutput as $item) {
	            	if ($i == 1) {
	                	$className = 'first';
	                } else if ($i == 2) {
	                    $className = 'second';
	                } else if ($i == 3) {
	                    $className = 'third';
	                }
	                if (stristr($item, 'left')) {	                            
			?>
	        <div id="jm-left" class="<?php echo $className; ?>" style="width: <?php echo $left_width; ?>;">
	        	<jdoc:include type="modules" name="position-7" style="jmmodule"/>
	        </div>
	        <?php 
	        } else if (stristr($item, 'content')) {	                    
	        ?>
	        <div id="jm-content" class="<?php echo $className;?> <?php echo $nocontenttop;?>" style="width: <?php echo $content_width2; ?>;">
	        	<div id="jm-maincontent-wrapper" class="clearfix">                
		            <div id="jm-maincontent">
		            	<div id="jm-maincontent-in">
			            	<jdoc:include type="message" />
			            	<jdoc:include type="component" />
			            </div>
		            </div>
		            <?php if($this->countModules('content-top')) : ?>
					<div id="jm-content-top">
						<?php echo DJModuleHelper::renderModules('content-top','jmmodule',1); ?>
					</div>
					<?php endif; ?>
				</div>
		        <?php if($this->countModules('content-bot1')) : ?>
				<div id="jm-content-bot1">
					<?php echo DJModuleHelper::renderModules('content-bot1','jmmodule',1); ?>
				</div>
				<?php endif; ?> 
		        <?php if($this->countModules('content-bot2')) : ?>
				<div id="jm-content-bot2">
					<?php echo DJModuleHelper::renderModules('content-bot2','jmmodule',2); ?>
				</div>
				<?php endif; ?>               					
			</div>
	        <?php 
	        } else if (stristr($item, 'right')) {                
	        ?>
	        <div id="jm-right" class="<?php echo $className; ?>" style="width: <?php echo $right_width; ?>;">
	        	<jdoc:include type="modules" name="rightload" style="jmmodule"/>
	        </div>
	        <?php 
	        }
	        $i++;
	        }
	        }
	        ?>
        </div>          
	</div>
	<div id="jm-bottom-wrap">
		<div id="jm-bottom-in" style="width: <?php echo $page_width; ?>;">
			<?php if($this->countModules('bottom')) : ?>
			<div id="jm-bottom-stripe">
				<div id="jm-bottom-mods">
					<?php echo DJModuleHelper::renderModules('bottom','jmmodule',4); ?>
				</div>
			</div>
			<?php endif; ?>
			<div id="jm-footer" class="clearfix">
				<?php if($this->countModules('copyrights')) : ?>
			    <div id="jm-copyrights">
			    	<jdoc:include type="modules" name="copyrights" style="raw"/>
			    </div>
			    <?php endif; ?>
				<div id="jm-style-power">
				    <?php if($stylearea) : ?>
			    	<div id="jm-stylearea">
			    		<a href="#" id="style_icon-1" class="style_switcher"><img src="<?php echo $jm_path;?>images/red.png" alt="Red" border="0"/></a>
						<a href="#" id="style_icon-2" class="style_switcher"><img src="<?php echo $jm_path;?>images/green.png" alt="Green" border="0"/></a>
						<a href="#" id="style_icon-3" class="style_switcher"><img src="<?php echo $jm_path;?>images/violet.png" alt="Violet" border="0"/></a>
					</div>
					<?php endif; ?>
			    	<div id="jm-poweredby">
			    		<a href="http://joomla-monster.com" onfocus="blur()" target="_blank" title="Joomla Templates">Joomla Templates</a> by Joomla-Monster.com
			    	</div>
				</div>
			</div>
		</div>
	</div> 
</div>
</body>
</html>