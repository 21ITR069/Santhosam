<?php
/**
* @subpackage  mx_joofree12 Template
*/

defined('_JEXEC') or die;

//define basic parameters
$base_url = $this->baseurl;

//load parameters from template admin panel
$search = $this->countModules('search');
$blogger_icon = $this->params->get('blogger_icon');
$digg_icon = $this->params->get('digg_icon');
$facebook_icon = $this->params->get('facebook_icon');
$flickr_icon = $this->params->get('flickr_icon');
$google_icon = $this->params->get('google_icon');
$linkedin_icon = $this->params->get('linkedin_icon');
$myspace_icon = $this->params->get('myspace_icon');
$pinterest_icon = $this->params->get('pinterest_icon');
$stumble_icon = $this->params->get('stumble_icon');
$youtube_icon = $this->params->get('youtube_icon');
$vimeo_icon = $this->params->get('vimeo_icon');
$delicious_icon = $this->params->get('delicious_icon');
$twitter_icon = $this->params->get('twitter_icon');
$rssfeed_icon = $this->params->get('rssfeed_icon');
$logo_type = $this->params->get('logo_type');
$logo_text = $this->params->get('logo_text');
$site_slogan = $this->params->get('site_slogan');
$logo_image = $this->params->get('logo_image');
$logo_image_width = $this->params->get('logo_image_width');
$logo_image_height = $this->params->get('logo_image_height');
$logo_image_margin = $this->params->get('logo_image_margin');
$main_menu = '<jdoc:include type="modules" name="mainmenu" style="" />';

//change id of logo heading
$logo_id='logo-image';

if($logo_type =='text') {
$logo_id = 'logo-text';
}
?>

<?php if($this->params->get('socialCode',1)) : ?>
<div id="social-bookmarks">
<ul class="social-bookmarks">
<?php if($this->params->get('blogger_icon')) : ?>
<li class="blogger"><a href="<?php echo $blogger_icon; ?>">Follow via blogger</a></li>
<?php endif; ?>
<?php if($this->params->get('digg_icon')) : ?>
<li class="digg"><a href="<?php echo $digg_icon; ?>">Follow via digg</a></li>
<?php endif; ?>
<?php if ($this->params->get('facebook_icon')) : ?>
<li class="facebook"><a href="<?php echo $facebook_icon; ?>">Follow via facebook</a></li>
<?php endif; ?>
<?php if($this->params->get('flickr_icon')) : ?>
<li class="flickr"><a href="<?php echo $flickr_icon; ?>">Follow via flickr</a></li>
<?php endif; ?>
<?php if($this->params->get('google_icon')) : ?>
<li class="google"><a href="<?php echo $google_icon; ?>">Follow via google</a></li>
<?php endif; ?>
<?php if($this->params->get('linkedin_icon')) : ?>
<li class="linkedin"><a href="<?php echo $linkedin_icon; ?>">Follow via linkedin</a></li>
<?php endif; ?>
<?php if($this->params->get('myspace_icon')) : ?>
<li class="myspace"><a href="<?php echo $myspace_icon; ?>">Follow via myspace</a></li>
<?php endif; ?>
<?php if($this->params->get('pinterest_icon')) : ?>
<li class="pinterest"><a href="<?php echo $pinterest_icon; ?>">Follow via pinterest</a></li>
<?php endif; ?>
<?php if($this->params->get('stumble_icon')) : ?>
<li class="stumbleupon"><a href="<?php echo $stumble_icon; ?>">Follow via stumbleupon</a></li>
<?php endif; ?>
<?php if($this->params->get('twitter_icon')) : ?>
<li class="twitter"><a href="<?php echo $twitter_icon; ?>">Follow via twitter</a></li>
<?php endif; ?>
<?php if($this->params->get('youtube_icon')) : ?>
<li class="youtube"><a href="<?php echo $youtube_icon; ?>">Follow via youtube</a></li>
<?php endif; ?>
<?php if($this->params->get('vimeo_icon')) : ?>
<li class="vimeo"><a href="<?php echo $vimeo_icon; ?>">Follow via vimeo</a></li>
<?php endif; ?>
<?php if($this->params->get('delicious_icon')) : ?>
<li class="delicious"><a href="<?php echo $delicious_icon; ?>">Follow via delicious</a></li>
<?php endif; ?>
<?php if($this->params->get('rssfeed_icon')) : ?>
<li class="rss"><a href="<?php echo $rssfeed_icon; ?>">Follow via rss</a></li>
<?php endif; ?>
</ul>
</div> 
<?php endif; ?>
<header id="header" class="header header--fixed">
<div id="tops" class="container">
<div class="logo">                      	
<h1 id="<?php echo $logo_id; ?>"><a href="<?php echo $base_url; ?>"><?php echo htmlspecialchars($logo_text); ?></a></h1>
<?php if($site_slogan !=''){ ?><span id="site-slogan"><?php echo htmlspecialchars($site_slogan); ?></span> <?php } ?>                        
</div>
<?php if($search){?>
<div class="search-form">
<jdoc:include type="modules" name="search"  />
</div>
<div class="clear"></div>
<?php } ?>	
</div>
<div class="header-content">
<nav id="navigation" class="container">
<?php echo $main_menu; ?>
<div class="clear"></div>
</nav>
</div>
<div class="clear"></div>
</header>