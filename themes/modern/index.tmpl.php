<?php
/************************************************************************/
/* ATutor                                                               */
/************************************************************************/
/* Copyright (c) 2002 - 2009                                            */
/* Inclusive Design Institute                                           */
/*                                                                      */
/* This program is free software. You can redistribute it and/or        */
/* modify it under the terms of the GNU General Public License          */
/* as published by the Free Software Foundation.                        */
/************************************************************************/

if (!defined('AT_INCLUDE_PATH')) { exit; }
global $_base_path;

if ($this->banner): ?><?php echo strip_returns($this->banner); ?><br /><?php endif;

if(count($this->home_links) > 0){
    echo '<div class="detail_switch" id="detail_switch"><a href ="javascript:void(0)"  title="'._AT('switch_icon_view').'">&nbsp;</a></div>';
}
?>

<div id="icon_view" class="at-icon-view" style="width: 98%; margin-top: -5px; float:left;">
    <span id="detailed_to_icon" title="<?php echo _AT('icon_on'); ?>" aria-live="polite"></span>
    <ul id="home-links" class="at-home-links list-unstyled d-flex flex-wrap gap-2 m-0 p-0">
    <?php if (is_array($this->home_links)): ?>
    <?php foreach ($this->home_links as $link): ?>
        <li class="at-home-icon-item"><a href="<?php echo $link['url']; ?>"><img src="<?php echo $link['img']; ?>" alt="" class="img-size-home"  /><?php echo $link['title']; ?></a></li>
    <?php endforeach; ?>
    <?php endif; ?>
    </ul>
</div>

<div id="details_view" class="fluid-horizontal-order at-details-view" style="width: 98%; margin-top: -5px; float: left; ">
<span id="icon_to_detailed" title="<?php echo _AT('detailed_on'); ?>" aria-live="polite"></span>

<div class="row g-3">
<?php
    // create table container divided into two columns for the placement of modules
	if(authenticate(AT_PRIV_ADMIN,AT_PRIV_RETURN) && is_array($this->home_links)){
	    // display enabled course tool
		foreach ($this->home_links as $link){
?>
		<div class="home_box col-12 col-md-6 col-xl-4" id="<?php echo str_replace('/', '-', substr($link['url'], strlen($_base_path))); ?>">
        <?php
            // display each module
            print_sublinks($link);
?>
		</div>
<?php
		}
	} else {
		if (is_array($this->home_links)) {
			foreach ($this->home_links as $link){?>
		        <div class="home_box col-12 col-md-6 col-xl-4">
                <?php print_sublinks($link); ?>
		        </div>
<?php		}
		}
	}
?>
	</div> <!-- end row g-3 -->
</div> <!-- end details_view -->
<br style="clear:both;" />&nbsp;

<?php
if ($this->announcements):
	global $system_courses;
?>

<?php if ($system_courses[$this->course_id]['rss']): ?>
<div style="float:right;">
<a title="<?php echo SITE_NAME; ?> - RSS 2.0" href="<?php echo $this->base_href; ?>get_rss.php?<?php echo $this->course_id; ?>-2"><img src="<?php echo $this->base_href;?>images/rss-icon.jpg" alt ="Announcements RSS Feed" style="height:2em;width:2em;"></a>
</div>
<?php endif;  ?>
	<br style="clear:both;" />
<h2 class="page-title at-page-title"><?php echo _AT('announcements'); ?></h2>
	<?php foreach ($this->announcements as $item): ?>
		<div class="news card mb-3 shadow-sm">
			<div class="card-body">
				<h3 class="card-title h5"><?php echo $item['title']; ?></h3>
				<p class="card-subtitle mb-2 text-muted small"><span class="date"><i class="bi bi-calendar3 me-1"></i><?php echo $item['date'] .' '. _AT('by').' ' . $item['author']; ?></span></p>
				<div class="card-text"><?php echo $item['body']; ?></div>
			</div>
		</div>
	<?php endforeach; ?>

	<?php if ($this->num_pages > 1): ?>
		<nav aria-label="<?php echo _AT('page'); ?>">
		<ul class="pagination pagination-sm justify-content-start">
		<?php for ($i=1; $i<=$this->num_pages; $i++): ?>
			<?php if ($i == $this->current_page): ?>
				<li class="page-item active" aria-current="page"><span class="page-link"><?php echo $i; ?></span></li>
			<?php else: ?>
				<li class="page-item"><a class="page-link" href="<?php echo $_SERVER['PHP_SELF']; ?>?p=<?php echo $i; ?>"><?php echo $i; ?></a></li>
			<?php endif; ?>
		<?php endfor; ?>
		</ul>
		</nav>
	<?php endif; ?>
<?php endif;

// Generate HTML for modules at "detail view"
function print_sublinks($link){
	global $_base_path;
?>
<!--  <div class="details_ol">-->
	<div class="details_or">
		<div class="outside_box card h-100 shadow-sm">
<?php if (authenticate(AT_PRIV_ADMIN,AT_PRIV_RETURN)) {?>
			<div class="buttonbox position-absolute top-0 end-0 p-1">
			<input type="image" onclick="javascript: remove_module('<?php echo htmlentities(substr($link['url'], strlen($_base_path))); ?>');" src="<?php echo AT_BASE_HREF; ?>images/x.gif" alt="<?php echo _AT('close'); ?>" class="img1616"/>
			</div>
<?php }?>
			<div class="card-body">
			<div class="home-title d-flex align-items-center mb-2">
			<img src="<?php echo $link['img']; ?>" alt="" style="vertical-align:middle;" class="img-size-home me-2"/>
			<a href="<?php echo $link['url']; ?>" class="stretched-link text-decoration-none fw-semibold"><?php echo $link['title']; ?></a>
			</div>
			<div class="inside_box">

<?php
	// if $link['sub_file'] is defined, print the text array returned from sub_file, otherwise, print the text defined in $link['text']
	if($link['sub_file']!=""){
		$array = require(AT_INCLUDE_PATH.'../'.$link['sub_file']);
		if(!is_array($array)){
?>
				<div class="details-text text-muted small">
				<?php echo _AT('none_found'); ?>
				</div>
<?php } else { ?>
				<div class="details-text list-unstyled m-0">
<?php 	foreach($array as $sublink){ ?>
					<div class="d-flex align-items-start mb-1">
					<img src="<?php echo $link['icon']; ?>" alt="" style="vertical-align:middle;" class="me-1"/>
					<?php if ($sublink <> '') echo '<span>'.$sublink.'</span>'; ?>
					</div>
<?php	} ?>
				</div>
<?php
		} // end of else
	} else { ?>
				<div class="details_text"><?php echo $link['text']; ?></div>
<?php } ?>
			</div>
			</div>
		</div>
	</div>

<!-- </div> -->
<br style="clear:both;" />

<?php } ?>