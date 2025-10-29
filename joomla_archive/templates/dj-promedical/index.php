<?php
/*--------------------------------------------------------------
# Copyright (C) joomla-monster.com
# License: http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 only
# Website: http://www.joomla-monster.com
# Support: info@joomla-monster.com
---------------------------------------------------------------*/

defined('_JEXEC') or die ('Restricted access');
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
</head>
<body>

<?php if ($this->countModules('dj-menu-top')) : ?>
<div id="jm-bg-right" <?php echo $top; ?>></div>
<?php endif; ?>
<div id="jm-page" <?php if(!$fontswitcher) { ?>style="font-size: <?php echo $fontsize; ?>px; line-height: 1.5em;"<?php } ?>>
	<div id="jm-top" class="clearfix">
		<?php if (($logo != null) || ($templateparams->get('sitetitle')) || ($sitedescription != null)): ?>
			<div id="jm-logo-sitedesc">				
				<?php if (($logo != null) || ($templateparams->get('sitetitle'))) : ?>
					<h1 id="jm-logo">
				        <a href="<?php echo $this->baseurl; ?>" onfocus="blur()" >
				        	<?php if ($logo != null ): ?>
				        		<img src="<?php echo $this->baseurl ?>/<?php echo htmlspecialchars($logo); ?>" alt="<?php echo htmlspecialchars($templateparams->get('sitetitle'));?>" border="0"/>
				        	<?php else: ?>
				        		<span><?php echo htmlspecialchars($templateparams->get('sitetitle'));?></span>
				        	<?php endif; ?>
				        </a>
				    </h1>
			    <?php endif; ?>
			    <?php if ($sitedescription != null): ?>
					<div id="jm-sitedesc">
						<?php echo htmlspecialchars($templateparams->get('sitedescription'));?>
					</div>
				<?php endif; ?>					    
		    </div>
	    <?php endif; ?>	
	    <div id="jm-top-right" <?php echo $toplogo; ?>>
	    	<?php if($fontswitcher) : ?>
	    		<div id="jm-fontswitcher-box">
					<div id="jm-fontswitcher">
						<a href="index.php" class="texttoggler" id="smallFont" rel="smallview" title="Smaller Font" ><img src="<?php echo $jm_path;?>images/smaller.png" alt="Smaller Font" border="0"/></a>
						<a href="index.php" class="texttoggler" id="normalFont" rel="normalview" title="Default Font"><img src="<?php echo $jm_path;?>images/default.png" alt="Default Font" border="0"/></a>
						<a href="index.php" class="texttoggler" id="largeFont" rel="largeview" title="Larger Font"><img src="<?php echo $jm_path;?>images/larger.png" alt="Larger Font" border="0"/></a>
						<script type="text/javascript">
						documenttextsizer.setup("texttoggler")
						</script>
					</div>
				</div>
			<?php endif; ?>
			<?php if ($this->countModules('top')) : ?>
				<div id="jm-topmod">
					<div id="jm-topmod-in">
						<jdoc:include type="modules" name="top" style="raw"/>
					</div>
				</div>
			<?php endif; ?>
			<?php if ($this->countModules('dj-menu-top')) : ?>
				<div id="jm-dj-topmenu" class="clearfix<?php echo $topheight; ?>">
					<jdoc:include type="modules" name="dj-menu-top" style="raw"/>
				</div>
			<?php endif; ?>	
	    </div>
	</div>
	<?php if (($this->countModules('header-mod')) || ($this->countModules('header'))) : ?>
		<div id="jm-header-box" class="clearfix<?php echo $header; echo $nomenu; ?>">
			<div id="jm-header-box-in" class="clearfix">
				<?php if ($this->countModules('header-mod')) : ?>
					<div id="jm-header-mod">
						<jdoc:include type="modules" name="header-mod" style="jmmodule"/>
					</div>
				<?php endif; ?>
				<?php if ($this->countModules('header')) : ?>
					<div id="jm-header">
						<jdoc:include type="modules" name="header" style="raw"/>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
	<div id="jm-container" class="<?php echo $currentScheme ?> clearfix<?php echo $noleft; echo $noright; ?>">                  		
            <?php
            if (!is_array($schemeOutput))
            {
            echo '<p align="center"><b>Wrong SCHEME OPTION. Please, set valid scheme name<b></p>';
            } else
            {
            $i = 1;
            foreach ($schemeOutput as $item)
            {
            if ($i == 1)
            {
            $className = 'first';
            }
            else if ($i == 2)
            {
            $className = 'second';
            }
            else if ($i == 3)
            {
            $className = 'third';
            }
            if (stristr($item, 'left'))
            {
            ?>
            <div id="jm-left" class="<?php echo $className; ?>">
            	<jdoc:include type="modules" name="position-7" style="jmmodule"/>
            </div>
            <?php
            }
            else if (stristr($item, 'content'))
            {
            ?>
            <div id="jm-content" class="<?php echo $className; ?>">
            	<?php if ($this->countModules('breadcrumbsload')) : ?>
                	<div id="jm-pathway">							
						<jdoc:include type="modules" name="breadcrumbsload" style="xhtml"/>																
					</div>
				<?php endif; ?>
				<div id="jm-content-inside">
					<?php if ($this->countModules('catalog')) : ?>											                	
	                	<div id="jm-content-top">
							<jdoc:include type="modules" name="catalog" style="jmmodule"/>
						</div>
					<?php endif; ?>				   				
	            	<div id="jm-maincontent" class="clearfix">	
	                	<jdoc:include type="message" />
	                	<jdoc:include type="component" />
	               	</div>
	               	<?php if ($this->countModules('content-bottom')) : ?>	
	                   	<div id="jm-content-bottom">
							<?php echo DJModuleHelper::renderModules('content-bottom','jmmodule',2); ?>
						</div>
					<?php endif; ?>
				</div>	     		   				                        
            </div>
            <?php } ?>
            <?php
            if (stristr($item, 'right'))
            {
            ?>
            <div id="jm-right" class="<?php echo $className; ?>">
            	<jdoc:include type="modules" name="rightload" style="jmmodule"/>
            </div>
            <?php
            }
            $i++;
            }
            }
            ?>         	    	  	                
		</div>
		<?php if ($this->countModules('bottom1')) : ?>	
	       	<div id="jm-bottom1">
				<?php echo DJModuleHelper::renderModules('bottom1','jmmodule',3); ?>
			</div>
		<?php endif; ?>
		<?php if ($this->countModules('bottom2')) : ?>
	       	<div id="jm-bottom2" class="clearfix">
				<?php echo DJModuleHelper::renderModules('bottom2','jmmodule',5); ?>
			</div>
		<?php endif; ?>		
		<div id="jm-footer" class="clearfix">
			<div id="jm-footer-l">
				<?php  if ($this->countModules('menu-bottom')) : ?>
					<div id="jm-bottom-menu" class="clearfix">
						<jdoc:include type="modules" name="menu-bottom" style="jmxhtmlmod"/>
					</div>
				<?php endif; ?>
				<?php  if ($this->countModules('copyrights')) : ?>	
					<div id="jm-copyrights">
						<jdoc:include type="modules" name="copyrights" style="raw"/>
					</div>
				<?php endif; ?>		
			</div>			
			<div id="jm-footer-r">
				<div id="jm-design">
					Joomla templates: <a href="http://joomla-monster.com" onfocus="this.blur();"  target="_blank" title="Joomla Templates">Joomla Templates</a> by Joomla-Monster.com
				</div>
				<?php if($stylearea) : ?>
					<div id="jm-stylearea">
						<a href="#" id="style_icon-1" class="style_switcher"><img src="<?php echo $jm_path;?>images/blue.png" alt="blue colour style" border="0"/></a>
						<a href="#" id="style_icon-2" class="style_switcher"><img src="<?php echo $jm_path;?>images/green.png" alt="green colour style" border="0"/></a>
						<a href="#" id="style_icon-3" class="style_switcher"><img src="<?php echo $jm_path;?>images/purple.png" alt="purple colour style" border="0"/></a>												
					</div>
				<?php endif; ?>
			</div>			
		</div>	    
</div>
</body>
</html>
